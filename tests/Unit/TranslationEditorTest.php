<?php

namespace Tests\Unit;

use App\Support\SiteLanguage;
use App\Support\TranslationEditor;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use PHPUnit\Framework\TestCase;

class TranslationEditorTest extends TestCase
{
    private Container $previousContainer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->previousContainer = Container::getInstance();
        $container = new Container;
        $root = dirname(__DIR__, 2);
        $container->instance('config', new Repository([
            'batik-guide' => require $root.'/config/batik-guide.php',
            'batik-workshops' => require $root.'/config/batik-workshops.php',
            'site-languages' => require $root.'/config/site-languages.php',
        ]));
        Container::setInstance($container);
    }

    protected function tearDown(): void
    {
        Container::setInstance($this->previousContainer);
        parent::tearDown();
    }

    public function test_content_groups_separate_website_sections_without_duplicating_or_changing_sources(): void
    {
        $sources = [
            'hero_title' => 'Judul pembuka', 'profile_desc' => 'Profil sanggar',
            'products_section_title' => 'Judul produk', 'product_2_name' => 'Kemeja bunga',
            'events_section_title' => 'Judul kegiatan', 'event_3_title' => 'Pameran lokal',
            'gallery_4_description' => 'Foto kegiatan', 'natural_dyes_intro' => 'Tentang pewarna',
            'workshop_private_description' => 'Tentang sesi privat', 'process_3_materials' => 'Daftar alat',
            'motif_1_philosophy' => 'Makna motif bersama', 'feedback_stable-id_summary' => 'Ringkasan ulasan',
            'media_hero_bg' => '/assets/banner.png', 'workshop_private_price' => '100K',
        ];
        $groups = SiteLanguage::editorGroups($sources);
        $this->assertArrayHasKey('products_section_title', $groups['Produk']);
        $this->assertArrayHasKey('product_2_name', $groups['Produk']);
        $this->assertArrayHasKey('events_section_title', $groups['Kegiatan']);
        $this->assertArrayHasKey('event_3_title', $groups['Kegiatan']);
        $this->assertArrayHasKey('natural_dyes_intro', $groups['Pewarna alami']);
        $this->assertArrayHasKey('workshop_private_description', $groups['Paket workshop']);
        $this->assertArrayHasKey('process_3_materials', $groups['Tahap workshop']);
        $this->assertArrayHasKey('motif_1_philosophy', $groups['Belajar Batik & motif']);
        $flattened = array_merge(...array_values($groups));
        $this->assertCount(12, $flattened);
        $this->assertSame(12, array_sum(array_map('count', $groups)));
        $this->assertSame($sources['motif_1_philosophy'], $flattened['motif_1_philosophy']);
        $this->assertArrayNotHasKey('media_hero_bg', $flattened);
        $this->assertArrayNotHasKey('workshop_private_price', $flattened);
    }

    public function test_field_labels_and_context_use_the_latest_indonesian_titles_with_stable_keys(): void
    {
        $sources = [
            'process_3_title' => 'Menorehkan lilin bersama perajin', 'process_3_materials' => "Kain\nCanting",
            'process_3_canting_instructions' => 'Petunjuk canting',
            'motif_1_name' => 'Motif pilihan pemilik', 'motif_1_philosophy' => 'Cerita motif',
            'workshop_private_name' => 'Sesi privat', 'workshop_private_duration' => 'Empat jam',
            'feedback_stable-id_title' => 'Belajar bersama', 'feedback_stable-id_summary' => 'Ulasan singkat',
        ];
        $fields = array_intersect_key($sources, array_flip(['process_3_materials', 'process_3_canting_instructions', 'motif_1_philosophy', 'workshop_private_duration', 'feedback_stable-id_summary']));
        $sections = TranslationEditor::sections($fields, $sources);
        $stage = $sections['Tahap 3 · Menorehkan lilin bersama perajin'];
        $this->assertSame('Alat & bahan', $stage['process_3_materials']['label']);
        $this->assertSame('Batik tulis · Menggunakan canting', $stage['process_3_canting_instructions']['label']);
        $this->assertSame("Kain\nCanting", $stage['process_3_materials']['source']);
        $this->assertArrayHasKey('motif_1_philosophy', $sections['Desain · Motif pilihan pemilik']);
        $this->assertSame('Makna motif', $sections['Desain · Motif pilihan pemilik']['motif_1_philosophy']['label']);
        $this->assertArrayHasKey('workshop_private_duration', $sections['Paket · Sesi privat']);
        $this->assertArrayHasKey('feedback_stable-id_summary', $sections['Ulasan · Belajar bersama']);
    }

    public function test_source_display_preserves_line_breaks_and_decodes_entities_without_rendering_markup(): void
    {
        $this->assertSame("Alat & bahan\nCanting", TranslationEditor::plain('<strong>Alat &amp; bahan</strong><br>Canting'));
    }

    public function test_old_section_bookmarks_resolve_to_a_relevant_section_and_languages_are_extensible(): void
    {
        $groups = ['Beranda' => [], 'Paket workshop' => [], 'Produk' => []];
        $this->assertSame('Paket workshop', TranslationEditor::resolveGroup('Workshop & pewarna', $groups));
        $this->assertSame('Produk', TranslationEditor::resolveGroup('Produk, kegiatan & galeri', $groups));
        $this->assertSame('Beranda', TranslationEditor::resolveGroup(['invalid'], $groups));
        $this->assertSame('Inggris', TranslationEditor::languageLabel('en'));
        $this->assertSame('Mandarin', TranslationEditor::languageLabel('zh'));
        config(['site-languages.supported.fr.label' => 'Français']);
        $this->assertSame('Français', TranslationEditor::languageLabel('fr'));
    }
}
