<?php

namespace Tests\Feature;

use App\Models\SiteContent;
use App\Support\SiteLanguage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SiteLanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_three_languages_render_the_same_public_templates_with_localized_navigation_and_metadata(): void
    {
        foreach (['id' => ['', 'id', 'Beranda'], 'en' => ['/en', 'en', 'Home'], 'zh' => ['/zh', 'zh-Hans', '首页']] as [$prefix, $html, $home]) {
            foreach (['' => 'welcome', '/learn-batik' => 'batik-information', '/design-batik' => 'batik-design'] as $path => $view) {
                $response = $this->get(($prefix.$path) ?: '/')->assertOk()->assertViewIs($view)
                    ->assertHeader('Content-Language', $html)
                    ->assertSee('lang="'.$html.'"', false)->assertSee($home)
                    ->assertSee('hreflang="zh-Hans"', false)
                    ->assertSee('href="'.url(($prefix.$path) ?: '/').'"', false)
                    ->assertDontSee('<html lang="id" class="notranslate"', false)
                    ->assertDontSee('name="google" content="notranslate"', false);
                $response->assertSee('site-language.js')->assertSee('Dugong');
            }
        }
        $this->get('/fr/learn-batik')->assertNotFound();
        $this->get('/')->assertSee('lang="id"', false)->assertSee('Beranda');
    }

    public function test_switching_languages_preserves_guide_and_motif_requests_and_protected_names(): void
    {
        $this->get('/en/learn-batik?guide=1')->assertOk()->assertViewHas('guidedMode', true)
            ->assertSee('href="'.url('/zh/learn-batik').'?guide=1"', false)
            ->assertSee('How Batik Is Made')->assertSee('Apply Batik Wax');
        $response = $this->get('/zh/learn-batik?guide=1')->assertOk()
            ->assertSee('蜡染是如何制作的')->assertSee('涂上蜡染用蜡');
        $this->assertSame(array_column(config('batik-guide.designs'), 'name'), array_column($response->viewData('designs'), 'name'));
        $this->assertSame('Dugong', $response->viewData('stampMotifs')[1]['title']);
        $this->get('/zh/design-batik?motif=dugong')->assertOk()
            ->assertSee('href="'.url('/en/design-batik').'?motif=dugong"', false)
            ->assertSee('蜡染设计画布')->assertSee('/assets/batik-canvas/motif-dugong.svg');
    }

    public function test_published_design_content_is_shared_and_translated_on_both_pages(): void
    {
        $names = [
            'Batik Manes Lestari', 'Batik Manes Anculai', 'Batik Manes Surya Kencana',
            'Batik Manes Kembang Sari', 'Batik Manes Sulur Kembar',
        ];
        foreach (['id' => '', 'en' => '/en', 'zh' => '/zh'] as $locale => $prefix) {
            $catalogue = $locale === 'id' ? [] : json_decode(file_get_contents(lang_path($locale.'.json')), true, flags: JSON_THROW_ON_ERROR);
            foreach ([($prefix ?: '/') => 'motifs', $prefix.'/learn-batik' => 'designs'] as $url => $variable) {
                $response = $this->get($url)->assertOk();
                $designs = $response->viewData($variable);
                $this->assertSame($names, array_column($designs, 'name'));
                foreach (config('batik-guide.designs') as $index => $design) {
                    $response->assertSee($design['name'])->assertSee('src="'.$design['image'].'"', false);
                    $this->assertFileExists(public_path($design['image']));
                    $expected = $locale === 'id' ? $design['philosophy'] : $catalogue[$design['philosophy']];
                    $this->assertSame($expected, $designs[$index]['philosophy']);
                    $response->assertSee($expected);
                    if ($locale !== 'id') {
                        $response->assertDontSee($design['philosophy']);
                    }
                }
                $response->assertSee('class="motif-item-title" translate="no"', false);
            }
        }
    }

    public function test_readding_a_design_name_to_protected_terms_preserves_its_original_name(): void
    {
        $name = 'Daun Sireh & Tampuk Manggis';
        config(['batik-guide.designs.0.name' => $name]);
        config(['site-languages.protected_terms' => [...config('site-languages.protected_terms'), $name]]);
        $response = $this->get('/en/learn-batik')->assertOk()->assertSee($name);
        $this->assertSame($name, $response->viewData('designs')[0]['name']);
        $response->assertSee('class="motif-item-title" translate="no"', false);
    }

    public function test_admin_can_save_one_translation_without_changing_indonesian_shared_assets_or_other_languages(): void
    {
        $this->withSession(['is_admin_logged_in' => true])->post(route('admin.translations.update'), [
            '_translation_locale' => 'en', '_translation_group' => 'Beranda',
            'translations' => ['hero_title' => 'Create a Bintan Memory'],
            'source_hashes' => $this->sourceHashes('hero_title'),
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('site_contents', ['key' => 'i18n:en:hero_title', 'value' => 'Create a Bintan Memory']);
        $this->assertDatabaseMissing('site_contents', ['key' => 'hero_title']);
        $this->get('/en')->assertOk()->assertSee('Create a Bintan Memory');
        $this->get('/')->assertOk()->assertSee(config('site-content.hero_title'));
        $this->get('/zh')->assertOk()->assertSee('通过蜡染艺术探索民丹岛')->assertDontSee('Create a Bintan Memory');
        $this->get('/admin?translations=1&translation_locale=en')->assertOk()
            ->assertSee('Bahasa website')->assertSee('Create a Bintan Memory')
            ->assertDontSee('name="translations[media_hero_bg]"', false)
            ->assertDontSee('name="translations[workshop_experience_price]"', false);
    }

    public function test_admin_language_selection_loads_the_selected_languages_saved_content_and_defaults(): void
    {
        SiteContent::create(['key' => 'i18n:en:hero_title', 'value' => 'Saved English headline']);
        SiteContent::create(['key' => 'i18n:zh:hero_title', 'value' => '保存的中文标题']);

        foreach (['en' => ['Saved English headline', '保存的中文标题'], 'zh' => ['保存的中文标题', 'Saved English headline']] as $locale => [$headline, $otherHeadline]) {
            $response = $this->withSession(['is_admin_logged_in' => true])->get(route('admin.dashboard', [
                'translations' => 1, 'translation_locale' => $locale, 'translation_group' => 'Beranda',
            ]))->assertOk()->assertViewHas('translationLocale', $locale)->assertViewHas('translationGroup', 'Beranda')
                ->assertSee('data-translation-selectors', false)
                ->assertSee('name="_translation_locale" value="'.$locale.'"', false)
                ->assertSee($headline)->assertDontSee($otherHeadline);
            $this->assertStringContainsString(
                e(SiteLanguage::text(config('site-content.hero_lead_text'), $locale)),
                $response->getContent(),
            );
        }
    }

    public function test_explicit_language_and_group_selection_overrides_old_input_without_leaking_another_editors_draft(): void
    {
        $oldInput = [
            '_translation_locale' => 'en', '_translation_group' => 'Beranda',
            'translations' => ['hero_title' => 'Unsaved English draft'],
        ];
        $this->withSession(['is_admin_logged_in' => true, '_old_input' => $oldInput])
            ->get('/admin?translations=1&translation_locale=zh&translation_group=Beranda')
            ->assertOk()->assertViewHas('translationLocale', 'zh')
            ->assertSee('通过蜡染艺术探索民丹岛')->assertDontSee('Unsaved English draft');

        $this->withSession(['_old_input' => array_replace($oldInput, ['_translation_group' => 'Tanya jawab'])])
            ->get('/admin?translations=1&translation_locale=en&translation_group=Beranda')
            ->assertOk()->assertViewHas('translationGroup', 'Beranda')->assertDontSee('Unsaved English draft');

        $this->withSession(['_old_input' => $oldInput])->get('/admin?translations=1')
            ->assertOk()->assertViewHas('translationLocale', 'en')->assertViewHas('translationGroup', 'Beranda')
            ->assertSee('Unsaved English draft');
    }

    public function test_translated_section_labels_do_not_change_the_value_submitted_by_the_admin_selector(): void
    {
        $response = $this->withSession(['is_admin_logged_in' => true])
            ->get('/admin?translations=1&translation_locale=zh&translation_group=Beranda')->assertOk();
        $document = new \DOMDocument;
        $document->loadHTML('<?xml encoding="utf-8" ?>'.$response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
        $options = (new \DOMXPath($document))->query('//select[@id="translationGroup"]/option');
        $groups = array_keys($response->viewData('translationGroups'));
        $this->assertCount(count($groups), $options);

        foreach ($options as $index => $option) {
            $this->assertTrue($option->hasAttribute('value'), 'Section values must not depend on their translatable labels.');
            $this->assertSame($groups[$index], $option->getAttribute('value'));
            $option->nodeValue = 'Translated section '.$index;
            $submittedValue = $option->getAttribute('value');
            $this->get(route('admin.dashboard', [
                'translations' => 1, 'translation_locale' => 'zh', 'translation_group' => $submittedValue,
            ]))->assertOk()->assertViewHas('translationGroup', $groups[$index])
                ->assertViewHas('translationLocale', 'zh')->assertSee('data-open="true"', false);
        }
    }

    public function test_missing_and_outdated_translations_fall_back_to_the_current_source(): void
    {
        $this->withSession(['is_admin_logged_in' => true])->post(route('admin.translations.update'), [
            '_translation_locale' => 'en', '_translation_group' => 'Beranda',
            'translations' => ['hero_title' => 'Old English title'],
            'source_hashes' => $this->sourceHashes('hero_title'),
        ])->assertRedirect();
        SiteContent::updateOrCreate(['key' => 'hero_title'], ['value' => 'Judul Indonesia terbaru']);
        $this->get('/en')->assertOk()->assertSee('Judul Indonesia terbaru')->assertDontSee('Old English title');
        $this->get('/admin?translations=1&translation_locale=en')->assertOk()->assertSee('Periksa terjemahan lama ini agar sesuai dengan teks Indonesia terbaru.');
        $this->post(route('admin.translations.update'), [
            '_translation_locale' => 'en', '_translation_group' => 'Beranda', 'translations' => ['hero_title' => ''],
            'source_hashes' => $this->sourceHashes('hero_title'),
        ])->assertRedirect();
        $this->assertDatabaseMissing('site_contents', ['key' => 'i18n:en:hero_title']);
    }

    public function test_translated_design_stories_are_reused_on_home_and_learn_pages_and_record_translations_keep_their_source(): void
    {
        SiteContent::create(['key' => 'motif_1_name', 'value' => 'Judul desain khusus']);
        $this->withSession(['is_admin_logged_in' => true])->post(route('admin.translations.update'), [
            '_translation_locale' => 'en', '_translation_group' => 'Belajar Batik & motif',
            'translations' => ['motif_1_name' => 'An English design title', 'motif_1_philosophy' => 'A shared English design story.'],
            'source_hashes' => $this->sourceHashes('motif_1_name', 'motif_1_philosophy'),
        ])->assertRedirect()->assertSessionHasNoErrors();
        foreach (['/en', '/en/learn-batik'] as $url) {
            $this->get($url)->assertOk()->assertSee('An English design title')->assertSee('A shared English design story.');
        }
        $this->get('/learn-batik')->assertOk()->assertDontSee('An English design title')->assertDontSee('A shared English design story.');

        $id = DB::table('faqs')->insertGetId([
            'question' => 'Pertanyaan baru', 'answer' => 'Jawaban baru',
        ]);
        $this->post(route('admin.translations.update'), [
            '_translation_locale' => 'zh', '_translation_group' => 'Tanya jawab',
            'translations' => ['faq_'.$id.'_question' => '新的问题', 'faq_'.$id.'_answer' => '新的回答'],
            'source_hashes' => $this->sourceHashes('faq_'.$id.'_question', 'faq_'.$id.'_answer'),
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->get('/zh')->assertOk()->assertSee('新的问题')->assertSee('新的回答');
        $this->get('/')->assertOk()->assertSee('Pertanyaan baru')->assertSee('Jawaban baru');
    }

    public function test_translation_updates_require_authentication_and_reject_unknown_languages_and_shared_fields(): void
    {
        $data = ['_translation_locale' => 'en', '_translation_group' => 'Beranda', 'translations' => ['hero_title' => 'New title'], 'source_hashes' => $this->sourceHashes('hero_title')];
        $this->post(route('admin.translations.update'), $data)->assertRedirect(route('admin.login'));
        $this->withSession(['is_admin_logged_in' => true])->from('/admin')->post(route('admin.translations.update'), array_replace($data, ['_translation_locale' => 'fr']))
            ->assertRedirect('/admin')->assertSessionHasErrors('_translation_locale');
        $this->from('/admin')->post(route('admin.translations.update'), array_replace($data, ['translations' => ['media_hero_bg' => '/assets/changed.jpg']]))
            ->assertRedirect('/admin')->assertSessionHasErrors('translations');
        $this->assertDatabaseCount('site_contents', 0);
    }

    private function sourceHashes(string ...$keys): array
    {
        $sources = SiteLanguage::editorSources();

        return array_combine($keys, array_map(fn ($key) => hash('sha256', $sources[$key]), $keys));
    }

    public function test_package_validation_messages_use_the_visitors_language(): void
    {
        foreach (['en' => 'Please select a workshop package.', 'zh-Hans' => '请选择体验课程。'] as $locale => $message) {
            $this->withHeader('X-Site-Locale', $locale)->postJson('/api/reservation', [
                'name' => 'Workshop Visitor', 'phone' => '081234567890',
                'date' => now('Asia/Jakarta')->addDay()->toDateString(), 'participants' => 2,
            ])->assertUnprocessable()->assertJsonPath('errors.package.0', $message);
        }
    }

    public function test_english_and_chinese_catalogues_cover_public_content_defaults_and_javascript_messages(): void
    {
        $sources = array_values(array_filter(SiteLanguage::defaults(), fn ($value, $key) => SiteLanguage::isText($key, $value) && $value !== '', ARRAY_FILTER_USE_BOTH));
        foreach (['en', 'zh'] as $locale) {
            $catalogue = json_decode(file_get_contents(lang_path($locale.'.json')), true, flags: JSON_THROW_ON_ERROR);
            foreach (array_merge($sources, config('site-javascript')) as $source) {
                $this->assertArrayHasKey($source, $catalogue, "Missing $locale translation: $source");
            }
            foreach ($catalogue as $source => $translation) {
                foreach (config('site-languages.protected_terms') as $term) {
                    $pattern = '~(?<![a-z])'.preg_quote($term, '~').'(?![a-z])~iu';
                    if (preg_match($pattern, $source)) {
                        $this->assertSame(1, preg_match($pattern, $translation), "$locale translation must preserve $term: $source");
                    }
                }
            }
        }
    }
}
