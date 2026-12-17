<?php

namespace Tests\Feature;

use App\Models\SiteContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationEditorTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_exposes_language_tabs_source_columns_search_and_review_controls(): void
    {
        SiteContent::create(['key' => 'hero_title', 'value' => 'Judul baru dari pemilik']);
        $response = $this->withSession(['is_admin_logged_in' => true])->get('/admin?translations=1')->assertOk()
            ->assertSee('css/admin-site-translations.css', false)
            ->assertSee('type="radio" name="translation_locale" value="en" checked', false)
            ->assertSee('type="radio" name="translation_locale" value="zh"', false)
            ->assertSee('Teks Indonesia')->assertSee('Terjemahan Inggris')
            ->assertSee('data-translation-search', false)->assertSee('data-translation-filter', false)
            ->assertSee('data-translation-save-status', false)->assertSee('Simpan perubahan')
            ->assertSee('Perlu diperiksa')->assertSee('name="reviewed[hero_title]"', false)
            ->assertSee('Periksa terjemahan lama ini agar sesuai dengan teks Indonesia terbaru.')
            ->assertDontSee('The previous translation is displayed for review.');
        $document = new \DOMDocument;
        $document->loadHTML('<?xml encoding="utf-8" ?>'.$response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
        $xpath = new \DOMXPath($document);
        $this->assertSame(1, $response->viewData('translationAlerts')['en']['groups']['Beranda']);
        $this->assertStringContainsString('1 perlu tindakan', $xpath->query('//select[@id="translationGroup"]/option[@value="Beranda"]')->item(0)->textContent);
        $this->assertSame(1, $xpath->query('//textarea[@id="translation-hero_title"]')->length);
        $this->assertSame(1, $xpath->query('//*[@data-translation-field]//*[contains(@class,"translation-source")]/p[contains(.,"Judul baru dari pemilik")]')->length);
        $this->assertSame(1, $xpath->query('//input[@name="source_hashes[hero_title]" and @value="'.hash('sha256', 'Judul baru dari pemilik').'"]')->length);
    }

    public function test_stage_headings_follow_saved_titles_and_keep_practical_field_labels(): void
    {
        SiteContent::create(['key' => 'process_3_title', 'value' => 'Latihan menorehkan lilin']);
        $this->withSession(['is_admin_logged_in' => true])->get('/admin?translations=1&translation_locale=zh&translation_group=Tahap%20workshop')->assertOk()
            ->assertSee('Tahap 3 · Latihan menorehkan lilin')
            ->assertSee('Batik tulis · Menggunakan canting')->assertSee('Alat &amp; bahan', false)
            ->assertSee('Terjemahan Mandarin')->assertSee('name="translations[process_3_canting_instructions]"', false);
    }

    public function test_old_group_links_open_a_relevant_section_without_changing_the_selected_language(): void
    {
        foreach (['Workshop & pewarna' => 'Paket workshop', 'Produk, kegiatan & galeri' => 'Produk'] as $old => $group) {
            $this->withSession(['is_admin_logged_in' => true])->get(route('admin.dashboard', [
                'translations' => 1, 'translation_locale' => 'zh', 'translation_group' => $old,
            ]))->assertOk()->assertViewHas('translationGroup', $group)->assertViewHas('translationLocale', 'zh');
        }
    }

    public function test_language_tabs_show_overall_and_selected_section_action_counts_including_zero(): void
    {
        SiteContent::create(['key' => 'hero_title', 'value' => 'Judul baru dari pemilik']);
        SiteContent::create(['key' => 'process_3_title', 'value' => 'Tahap baru dari pemilik']);
        SiteContent::create(['key' => 'i18n:en:process_3_title', 'value' => 'Updated workshop stage']);
        SiteContent::create(['key' => 'i18n:en:process_3_title:source', 'value' => hash('sha256', 'Tahap baru dari pemilik')]);

        foreach (['Beranda' => ['en' => 1, 'zh' => 1], 'Tahap workshop' => ['en' => 0, 'zh' => 1]] as $group => $localCounts) {
            foreach (['en', 'zh'] as $selectedLocale) {
                $response = $this->withSession(['is_admin_logged_in' => true])->get(route('admin.dashboard', [
                    'translations' => 1, 'translation_group' => $group, 'translation_locale' => $selectedLocale,
                ]))->assertOk();
                $document = new \DOMDocument;
                $document->loadHTML('<?xml encoding="utf-8" ?>'.$response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
                $xpath = new \DOMXPath($document);
                $this->assertSame(1, $xpath->query('//*[@data-translation-overall-count="3"]')->length);
                foreach (['en' => 1, 'zh' => 2] as $locale => $total) {
                    $this->assertSame('Seluruh website: '.$total, trim($xpath->query('//*[@data-translation-total="'.$locale.'"]')->item(0)->textContent));
                    $this->assertSame('Bagian ini: '.$localCounts[$locale], trim($xpath->query('//*[@data-translation-local="'.$locale.'"]')->item(0)->textContent));
                }
                $this->assertSame($localCounts[$selectedLocale], (int) $xpath->evaluate('sum(//*[@data-translation-section-count]/@data-translation-section-count)'));
                $actionLinks = $xpath->query('//*[@data-translation-actions]//a');
                $pendingGroups = $response->viewData('translationAlerts')[$selectedLocale]['groups'];
                $this->assertCount(count($pendingGroups), $actionLinks);
                foreach ($actionLinks as $link) {
                    parse_str(parse_url($link->getAttribute('href'), PHP_URL_QUERY), $parameters);
                    $this->assertSame($selectedLocale, $parameters['translation_locale']);
                    $this->assertSame('1', $parameters['translations']);
                    $this->assertStringContainsString($pendingGroups[$parameters['translation_group']].' perlu tindakan', $link->textContent);
                    $this->assertSame($parameters['translation_group'] === $group ? 'page' : '', $link->getAttribute('aria-current'));
                }
            }
        }

        SiteContent::query()->delete();
        $this->get('/admin?translations=1')->assertOk()
            ->assertSee('data-translation-overall-count="0"', false)
            ->assertSee('Seluruh website: 0')->assertSee('Bagian ini: 0')
            ->assertSee('Tidak ada terjemahan yang perlu tindakan dalam bahasa ini.');
    }
}
