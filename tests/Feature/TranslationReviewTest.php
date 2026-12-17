<?php

namespace Tests\Feature;

use App\Models\SiteContent;
use App\Support\SiteLanguage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TranslationReviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withSession(['is_admin_logged_in' => true]);
    }

    public function test_saving_a_section_preserves_untouched_outdated_translations_and_saves_other_edits(): void
    {
        $this->saveTranslation('en', ['hero_title' => 'An older English title']);
        $oldHash = SiteContent::where('key', 'i18n:en:hero_title:source')->value('value');
        SiteContent::updateOrCreate(['key' => 'hero_title'], ['value' => 'Judul baru dari pemilik']);

        $this->saveTranslation('en', [
            'hero_title' => 'An older English title',
            'hero_lead_text' => 'An updated English introduction.',
            'hero_cta_primary' => SiteLanguage::text(config('site-content.hero_cta_primary'), 'en'),
        ]);

        $this->assertDatabaseHas('site_contents', ['key' => 'i18n:en:hero_title:source', 'value' => $oldHash]);
        $this->assertDatabaseHas('site_contents', ['key' => 'i18n:en:hero_lead_text', 'value' => 'An updated English introduction.']);
        $this->assertDatabaseMissing('site_contents', ['key' => 'i18n:en:hero_cta_primary']);
        $this->get('/en')->assertOk()->assertSee('Judul baru dari pemilik')->assertDontSee('An older English title');
        $this->get('/admin?translations=1&translation_locale=en&translation_group=Beranda')->assertOk()
            ->assertSee('data-translation-alert', false)
            ->assertSee('name="reviewed[hero_title]"', false)
            ->assertViewHas('translationAlerts', fn ($alerts) => $alerts['en']['count'] === 1 && $alerts['zh']['count'] === 1);
    }

    public function test_reviewing_unchanged_text_approves_only_that_language(): void
    {
        $this->saveTranslation('en', ['hero_title' => 'A still accurate English title']);
        SiteContent::updateOrCreate(['key' => 'hero_title'], ['value' => 'Judul Indonesia yang telah disunting']);

        $this->saveTranslation('en', ['hero_title' => 'A still accurate English title'], ['hero_title' => '1']);

        $this->assertDatabaseHas('site_contents', [
            'key' => 'i18n:en:hero_title:source', 'value' => hash('sha256', 'Judul Indonesia yang telah disunting'),
        ]);
        $this->get('/en')->assertOk()->assertSee('A still accurate English title');
        $this->get('/zh')->assertOk()->assertSee('Judul Indonesia yang telah disunting');
        $this->get('/admin')->assertOk()->assertViewHas('translationAlerts', fn ($alerts) => ! isset($alerts['en']) && $alerts['zh']['count'] === 1);
    }

    public function test_editing_a_translation_updates_its_source_and_clears_the_alert_when_all_languages_are_ready(): void
    {
        $this->saveTranslation('en', ['hero_title' => 'Old English title']);
        SiteContent::updateOrCreate(['key' => 'hero_title'], ['value' => 'Judul baru untuk pengunjung']);
        $this->saveTranslation('en', ['hero_title' => 'A new title for visitors']);
        $this->saveTranslation('zh', ['hero_title' => '面向游客的新标题']);

        $this->get('/en')->assertOk()->assertSee('A new title for visitors')->assertDontSee('Old English title');
        $this->get('/zh')->assertOk()->assertSee('面向游客的新标题');
        $response = $this->get('/admin')->assertOk()->assertViewHas('translationAlerts', []);
        $document = new \DOMDocument;
        $document->loadHTML('<?xml encoding="utf-8" ?>'.$response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
        $this->assertSame(0, (new \DOMXPath($document))->query('//*[@data-translation-alert]')->length);
    }

    public function test_missing_translations_stay_empty_in_the_editor_and_are_not_created_from_indonesian_fallbacks(): void
    {
        $id = DB::table('faqs')->insertGetId(['question' => 'Pertanyaan baru tanpa terjemahan', 'answer' => 'Jawaban baru tanpa terjemahan']);
        $key = 'faq_'.$id.'_question';
        $response = $this->get('/admin?translations=1&translation_locale=en&translation_group=Tanya%20jawab')->assertOk()
            ->assertSee('Belum diterjemahkan.')
            ->assertDontSee('name="reviewed['.$key.']"', false);
        $this->assertMatchesRegularExpression('~<textarea[^>]*id="translation-'.$key.'"[^>]*></textarea>~', $response->getContent());

        $this->saveTranslation('en', [$key => 'Pertanyaan baru tanpa terjemahan'], [], 'Tanya jawab');
        $this->saveTranslation('zh', [$key => ''], [], 'Tanya jawab');
        $this->assertDatabaseMissing('site_contents', ['key' => 'i18n:en:'.$key]);
        $this->assertDatabaseMissing('site_contents', ['key' => 'i18n:zh:'.$key]);
        $this->get('/admin')->assertOk()->assertViewHas('translationAlerts', fn ($alerts) => $alerts['en']['count'] === 2 && $alerts['zh']['count'] === 2);
    }

    public function test_previous_default_translations_are_available_for_review_without_being_automatically_published(): void
    {
        $originals = [];
        foreach (['en', 'zh'] as $locale) {
            $originals[$locale] = SiteLanguage::text(config('site-content.hero_title'), $locale);
        }
        SiteContent::updateOrCreate(['key' => 'hero_title'], ['value' => 'Judul Indonesia baru untuk pengunjung']);
        foreach ($originals as $locale => $original) {
            $this->get('/admin?translations=1&translation_locale='.$locale.'&translation_group=Beranda')->assertOk()
                ->assertSee($original)->assertSee('Periksa terjemahan lama ini agar sesuai dengan teks Indonesia terbaru.')
                ->assertSee('name="reviewed[hero_title]"', false);
            $this->get('/'.$locale)->assertOk()->assertSee('Judul Indonesia baru untuk pengunjung')->assertDontSee($original);
        }

        $this->saveTranslation('en', ['hero_title' => $originals['en']]);
        $this->assertDatabaseMissing('site_contents', ['key' => 'i18n:en:hero_title']);
        $this->get('/en')->assertOk()->assertSee('Judul Indonesia baru untuk pengunjung')->assertDontSee($originals['en']);
        $this->saveTranslation('en', ['hero_title' => $originals['en']], ['hero_title' => '1']);
        $this->get('/en')->assertOk()->assertSee($originals['en']);
        $this->get('/admin')->assertOk()->assertViewHas('translationAlerts', fn ($alerts) => ! isset($alerts['en']) && $alerts['zh']['count'] === 1);
    }

    public function test_a_source_changed_since_the_form_opened_rejects_the_whole_save_and_preserves_its_version_on_error(): void
    {
        $sources = SiteLanguage::editorSources();
        $oldHash = hash('sha256', $sources['hero_title']);
        SiteContent::updateOrCreate(['key' => 'hero_title'], ['value' => 'Judul diubah saat formulir masih terbuka']);
        $this->from('/admin?translations=1&translation_locale=en&translation_group=Beranda')
            ->post(route('admin.translations.update'), [
                '_translation_locale' => 'en', '_translation_group' => 'Beranda',
                'translations' => ['hero_lead_text' => 'Another edit', 'hero_title' => 'A translation of the old version'],
                'source_hashes' => ['hero_title' => $oldHash, 'hero_lead_text' => hash('sha256', $sources['hero_lead_text'])],
                'reviewed' => ['hero_title' => '1'],
            ])->assertRedirect()->assertSessionHasErrors([
                'translations.hero_title' => 'Teks Indonesia berubah sejak formulir dibuka. Muat ulang halaman dan periksa kembali terjemahannya.',
            ])
            ->assertSessionHasInput('_translation_locale', 'en')
            ->assertSessionHasInput('source_hashes.hero_title', $oldHash);

        $this->assertDatabaseMissing('site_contents', ['key' => 'i18n:en:hero_title']);
        $this->assertDatabaseMissing('site_contents', ['key' => 'i18n:en:hero_lead_text']);
        $this->get('/admin?translations=1&translation_locale=en&translation_group=Beranda')->assertOk()
            ->assertSee('name="source_hashes[hero_title]" value="'.$oldHash.'"', false)
            ->assertSee('Muat ulang halaman dan periksa kembali terjemahannya.');
    }

    public function test_forms_without_source_versions_cannot_approve_translations(): void
    {
        $this->from('/admin')->post(route('admin.translations.update'), [
            '_translation_locale' => 'en', '_translation_group' => 'Beranda',
            'translations' => ['hero_title' => 'An unverified title'],
        ])->assertRedirect('/admin')->assertSessionHasErrors('source_hashes');
        $this->assertDatabaseMissing('site_contents', ['key' => 'i18n:en:hero_title']);
    }

    public function test_legacy_overrides_without_source_versions_need_explicit_review_before_publication(): void
    {
        SiteContent::create(['key' => 'i18n:en:hero_title', 'value' => 'An unverified legacy title']);
        $default = SiteLanguage::text(config('site-content.hero_title'), 'en');
        $this->get('/en')->assertOk()->assertSee($default)->assertDontSee('An unverified legacy title');
        $this->saveTranslation('en', ['hero_title' => 'An unverified legacy title']);
        $this->assertDatabaseMissing('site_contents', ['key' => 'i18n:en:hero_title:source']);
        $this->saveTranslation('en', ['hero_title' => 'An unverified legacy title'], ['hero_title' => '1']);
        $this->get('/en')->assertOk()->assertSee('An unverified legacy title');
    }

    public function test_clearing_an_outdated_override_restores_the_default_translation_without_an_alert(): void
    {
        SiteContent::create(['key' => 'i18n:en:hero_title', 'value' => 'An unverified legacy title']);
        $this->saveTranslation('en', ['hero_title' => '']);
        $this->get('/en')->assertOk()->assertSee(SiteLanguage::text(config('site-content.hero_title'), 'en'));
        $this->get('/admin')->assertOk()->assertViewHas('translationAlerts', []);
        $this->assertDatabaseMissing('site_contents', ['key' => 'i18n:en:hero_title']);
    }

    private function saveTranslation(string $locale, array $translations, array $reviewed = [], string $group = 'Beranda'): void
    {
        $sources = SiteLanguage::editorSources();
        $hashes = [];
        foreach (array_keys($translations) as $key) {
            $hashes[$key] = hash('sha256', $sources[$key]);
        }
        $this->post(route('admin.translations.update'), [
            '_translation_locale' => $locale, '_translation_group' => $group,
            'translations' => $translations, 'source_hashes' => $hashes, 'reviewed' => $reviewed,
        ])->assertRedirect()->assertSessionHasNoErrors();
    }
}
