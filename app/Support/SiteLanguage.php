<?php

namespace App\Support;

use App\Models\BatikExperience;
use App\Models\Event;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\SiteContent;
use Illuminate\Support\Collection;

class SiteLanguage
{
    public static function defaults(): array
    {
        $defaults = array_merge(config('site-content'), BatikGuide::defaults(), WorkshopContent::defaults());
        foreach (config('batik-guide.designs') as $design) {
            foreach (['name', 'philosophy', 'image'] as $field) {
                $defaults["motif_{$design['id']}_$field"] = $design[$field];
            }
        }

        return $defaults;
    }

    public static function text(string $source, ?string $locale = null): string
    {
        if (self::isProtectedTerm($source)) {
            return $source;
        }

        return __($source, [], $locale ?? app()->getLocale());
    }

    public static function isProtectedTerm(string $text): bool
    {
        $text = mb_strtolower(trim($text));
        foreach (config('site-languages.protected_terms') as $term) {
            if ($text === mb_strtolower(trim($term))) {
                return true;
            }
        }

        return false;
    }

    public static function isText(string $key, mixed $value): bool
    {
        return is_string($value) && $key !== VisitorFeedback::STORAGE_KEY && ! str_starts_with($key, 'i18n:')
            && ! self::isProtectedTerm($value)
            && ! preg_match('/(?:^media_|_file$|_image$|_url$|_price$|_number$|_email$|^address$|^profile_founder$|^hero_location_tag$|_slide_\d+$)/', $key);
    }

    public static function content(array $source, ?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $result = array_filter($source, fn ($key) => ! str_starts_with($key, 'i18n:'), ARRAY_FILTER_USE_KEY);
        if ($locale === 'id') {
            return $result;
        }
        foreach ($result as $key => $value) {
            if (self::isText($key, $value)) {
                $override = "i18n:$locale:$key";
                $fresh = self::translationStatus($key, $value, $locale, $source) === 'current';
                $result[$key] = $value === '' ? '' : ($fresh && isset($source[$override]) ? $source[$override] : self::text($value, $locale));
            }
        }

        return $result;
    }

    public static function translationStatus(string $key, string $source, string $locale, array $saved, array $catalogue = []): string
    {
        $savedKey = "i18n:$locale:$key";
        if (isset($saved[$savedKey])) {
            $sourceHash = $saved[$savedKey.':source'] ?? null;

            return $sourceHash !== null && hash_equals($sourceHash, hash('sha256', $source)) ? 'current' : 'outdated';
        }

        return isset($catalogue[$source]) && trim($catalogue[$source]) !== '' ? 'current' : 'missing';
    }

    public static function translationAlerts(array $groups, array $saved): array
    {
        $alerts = [];
        foreach (config('site-languages.supported') as $locale => $language) {
            if ($locale === 'id') {
                continue;
            }
            $catalogue = app('translator')->getLoader()->load($locale, '*', '*');
            foreach ($groups as $group => $fields) {
                foreach ($fields as $key => $source) {
                    if (self::translationStatus($key, $source, $locale, $saved, $catalogue) !== 'current') {
                        $alerts[$locale] ??= ['label' => $language['label'], 'count' => 0, 'group' => $group];
                        $alerts[$locale]['count']++;
                        $alerts[$locale]['groups'][$group] = ($alerts[$locale]['groups'][$group] ?? 0) + 1;
                    }
                }
            }
        }

        return $alerts;
    }

    public static function translationDraft(string $key, string $source, string $locale, array $saved, array $catalogue, array $defaults): array
    {
        $status = self::translationStatus($key, $source, $locale, $saved, $catalogue);
        $value = $saved["i18n:$locale:$key"] ?? ($catalogue[$source] ?? '');
        $original = $defaults[$key] ?? null;
        // Recover a known default for review only; public pages still require the current source.
        if ($status === 'missing' && is_string($original) && isset($catalogue[$original]) && trim($catalogue[$original]) !== '') {
            $status = 'outdated';
            $value = $catalogue[$original];
        }

        return ['status' => $status, 'value' => $value];
    }

    public static function records(Collection $records, string $type, array $fields, array $saved): Collection
    {
        return $records->map(function ($record) use ($type, $fields, $saved) {
            $record = clone $record;
            foreach ($fields as $field) {
                $value = (string) ($record->$field ?? '');
                $key = $type.'_'.$record->id.'_'.$field;
                $record->$field = self::content([$key => $value] + $saved)[$key];
            }

            return $record;
        });
    }

    public static function route(string $name, array $parameters = []): string
    {
        $public = ['public.home', 'public.batik-information', 'public.batik-design'];
        if (app()->getLocale() !== 'id' && in_array($name, $public, true)) {
            return route('localized.'.$name, ['locale' => app()->getLocale()] + $parameters);
        }
        $url = route($name, $parameters);

        return $name === 'public.home' ? rtrim($url, '/').'/' : $url;
    }

    public static function switchUrl(string $locale, bool $query = true): string
    {
        $path = '/'.ltrim(request()->path(), '/');
        $prefix = (string) request()->route('locale');
        if ($prefix !== '') {
            $path = substr($path, strlen($prefix) + 1) ?: '/';
        }
        $path = ($locale === 'id' ? '' : '/'.$locale).($path === '/' ? '' : $path);
        $url = url($path ?: '/');
        $parameters = request()->query();

        return $query && $parameters ? $url.'?'.http_build_query($parameters) : $url;
    }

    public static function editorGroups(array $sources): array
    {
        $groups = [];
        foreach ($sources as $key => $source) {
            if (! self::isText($key, $source) || trim($source) === '') {
                continue;
            }
            $group = match (true) {
                str_starts_with($key, 'feedback_') => 'Ulasan pengunjung',
                str_starts_with($key, 'process_') => 'Tahap workshop',
                str_starts_with($key, 'natural_'), str_starts_with($key, 'dye_') => 'Pewarna alami',
                str_starts_with($key, 'workshop') => 'Paket workshop',
                str_starts_with($key, 'profile_') => 'Profil sanggar',
                str_starts_with($key, 'partnership_'), str_starts_with($key, 'values_'), str_starts_with($key, 'visi_'), str_starts_with($key, 'misi_'), str_starts_with($key, 'haki_') => 'Kemitraan & nilai sanggar',
                str_starts_with($key, 'product'), str_starts_with($key, 'custom_order_') => 'Produk',
                str_starts_with($key, 'event'), str_starts_with($key, 'experience_'), str_starts_with($key, 'batik_experience_') => 'Kegiatan',
                str_starts_with($key, 'gallery_') => 'Galeri',
                str_starts_with($key, 'stamp_'), str_starts_with($key, 'manes_'), str_starts_with($key, 'motif_'), str_starts_with($key, 'batik_'), str_starts_with($key, 'bintan_') => 'Belajar Batik & motif',
                str_starts_with($key, 'faq_') => 'Tanya jawab',
                str_starts_with($key, 'contact_') => 'Kontak',
                str_starts_with($key, 'nav_') => 'Navigasi',
                default => 'Beranda',
            };
            $groups[$group][$key] = $source;
        }

        return $groups;
    }

    public static function editorSources(): array
    {
        $sources = array_merge(self::defaults(), SiteContent::pluck('value', 'key')->all());
        $sources = array_merge($sources, VisitorFeedback::sources(VisitorFeedback::entries($sources)));
        $models = [
            'product' => [Product::class, ['name', 'category']],
            'event' => [Event::class, ['title', 'desc', 'location']],
            'faq' => [Faq::class, ['question', 'answer']],
            'gallery' => [Gallery::class, ['title', 'description', 'category']],
            'experience' => [BatikExperience::class, ['name', 'description']],
        ];
        foreach ($models as $type => [$model, $fields]) {
            $records = $model::all();
            if ($type === 'faq' && $records->isEmpty()) {
                $records = collect(config('site-faqs'))->map(fn ($item) => (object) $item);
            }
            foreach ($records as $record) {
                foreach ($fields as $field) {
                    $sources[$type.'_'.$record->id.'_'.$field] = (string) ($record->$field ?? '');
                }
            }
        }

        return $sources;
    }
}
