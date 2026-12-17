<?php

namespace App\Support;

use Illuminate\Support\Str;

// Presentation metadata only; translation keys and publication rules live in SiteLanguage.
final class TranslationEditor
{
    private const SECTIONS = [
        'hero_' => 'Pembuka halaman',
        'nav_' => 'Navigasi',
        'profile_' => 'Profil sanggar',
        'custom_order_' => 'Pesanan khusus',
        'partnership_' => 'Kemitraan',
        'values_' => 'Pengantar nilai sanggar',
        'visi_' => 'Nilai sanggar',
        'misi_' => 'Budaya & komunitas',
        'haki_' => 'Hak kekayaan intelektual',
        'batik_manes_' => 'Batik Manes · konten bersama',
        'manes_origin_' => 'Cerita asal motif',
        'manes_designs_' => 'Pengantar koleksi desain',
        'manes_' => 'Pengantar Batik Manes',
        'bintan_motifs_' => 'Pengantar motif Bintan',
        'batik_information_' => 'Pengantar Belajar Batik',
        'batik_process_' => 'Pengantar proses & teknik',
        'workshops_' => 'Pengantar paket workshop',
        'workshop_card_' => 'Pengantar workshop',
        'natural_dyes_' => 'Pewarna alami',
        'products_section_' => 'Pengantar produk',
        'events_section_' => 'Pengantar kegiatan',
        'batik_experience_' => 'Pengantar pengalaman membatik',
        'gallery_section_' => 'Pengantar galeri',
        'faq_section_' => 'Pengantar FAQ',
        'contact_' => 'Pengantar kontak',
        'feedback_section_' => 'Pengantar ulasan',
    ];

    public static function languageLabel(string $locale): string
    {
        return match ($locale) {
            'en' => 'Inggris',
            'zh' => 'Mandarin',
            default => config('site-languages.supported.'.$locale.'.label', $locale),
        };
    }

    public static function resolveGroup(mixed $group, array $groups): string
    {
        $group = is_string($group) ? match ($group) {
            'Workshop & pewarna' => 'Paket workshop',
            'Produk, kegiatan & galeri' => 'Produk',
            default => $group,
        } : '';

        return isset($groups[$group]) ? $group : array_key_first($groups);
    }

    public static function plain(string $text): string
    {
        return trim(html_entity_decode(strip_tags(preg_replace('~<br\s*/?>~i', "\n", $text)), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    public static function sections(array $fields, array $sources): array
    {
        $sections = [];
        foreach ($fields as $key => $source) {
            [$section, $label] = self::field($key, $sources);
            $sections[$section][$key] = ['source' => $source, 'label' => $label];
        }

        return $sections;
    }

    private static function field(string $key, array $sources): array
    {
        if (preg_match('/^process_(\d+)_(.+)$/', $key, $match)) {
            return [
                'Tahap '.$match[1].' · '.self::title($sources, 'process_'.$match[1].'_title', 'Workshop'),
                $match[2] === 'title' ? 'Nama tahap' : self::label($match[2]),
            ];
        }
        if (preg_match('/^motif_(\d+)_(.+)$/', $key, $match)) {
            return ['Desain · '.self::title($sources, 'motif_'.$match[1].'_name', $match[1]), self::label($match[2])];
        }
        if (preg_match('/^stamp_([^_]+)_(.+)$/', $key, $match)) {
            return ['Motif cap · '.self::title($sources, 'stamp_'.$match[1].'_title', $match[1]), self::label($match[2])];
        }
        if (preg_match('/^workshop_([^_]+)_(.+)$/', $key, $match) && isset(config('batik-workshops.packages')[$match[1]])) {
            return ['Paket · '.self::title($sources, 'workshop_'.$match[1].'_name', $match[1]), self::label($match[2])];
        }
        if (preg_match('/^dye_plant_([^_]+)_(.+)$/', $key, $match)) {
            return ['Tanaman · '.self::title($sources, 'dye_plant_'.$match[1].'_name', $match[1]), self::label($match[2])];
        }
        if (preg_match('/^(product|event|faq|gallery|experience)_(\d+)_(.+)$/', $key, $match)) {
            [$type, $titleField] = match ($match[1]) {
                'product' => ['Produk', 'name'],
                'event' => ['Kegiatan', 'title'],
                'faq' => ['FAQ', 'question'],
                'gallery' => ['Foto', 'title'],
                default => ['Pengalaman', 'name'],
            };

            return [$type.' · '.self::title($sources, $match[1].'_'.$match[2].'_'.$titleField, $match[2]), self::label($match[3])];
        }
        if (preg_match('/^feedback_(.+)_(title|summary)$/', $key, $match) && $match[1] !== 'section') {
            return ['Ulasan · '.self::title($sources, 'feedback_'.$match[1].'_title', 'Pengunjung'), $match[2] === 'title' ? 'Judul sorotan' : 'Ringkasan ulasan'];
        }
        foreach (self::SECTIONS as $prefix => $section) {
            if (str_starts_with($key, $prefix)) {
                return [$section, self::label(substr($key, strlen($prefix)))];
            }
        }

        return ['Konten lainnya', self::label($key)];
    }

    private static function title(array $sources, string $key, string $fallback): string
    {
        return Str::limit(self::plain($sources[$key] ?? $fallback), 90);
    }

    private static function label(string $field): string
    {
        $labels = [
            'image_alt' => 'Deskripsi gambar (aksesibilitas)',
            'section_title' => 'Judul bagian', 'section_subtitle' => 'Deskripsi bagian', 'section_intro' => 'Deskripsi bagian',
            'lead_text' => 'Deskripsi utama', 'cta_primary' => 'Tombol utama', 'cta_secondary' => 'Tombol kedua', 'cta_btn' => 'Tombol reservasi',
            'canting' => 'Penjelasan batik tulis', 'stamping' => 'Penjelasan batik cap',
            'workshop_note' => 'Catatan workshop', 'responsibility' => 'Pemanfaatan bahan & lingkungan', 'colours' => 'Karakter warna',
            'desc_2' => 'Deskripsi lanjutan', 'title' => 'Judul', 'intro' => 'Deskripsi utama', 'description' => 'Deskripsi utama', 'desc' => 'Deskripsi utama',
            'tagline' => 'Kalimat penutup', 'tag' => 'Label pengantar', 'subtitle' => 'Deskripsi bagian', 'badge' => 'Label singkat',
            'fabric' => 'Ukuran kain', 'audience' => 'Peserta yang dituju', 'category' => 'Kategori', 'location' => 'Lokasi',
            'philosophy' => 'Makna motif', 'summary' => 'Ringkasan', 'question' => 'Pertanyaan', 'answer' => 'Jawaban', 'name' => 'Nama',
            'part' => 'Bagian tanaman', 'story' => 'Cerita asal motif',
        ] + config('batik-guide.step_detail_fields');
        if (isset($labels[$field])) {
            return $labels[$field];
        }
        foreach ($labels as $suffix => $label) {
            if ($field === $suffix || str_ends_with($field, '_'.$suffix)) {
                return $label;
            }
        }

        return 'Teks tambahan';
    }
}
