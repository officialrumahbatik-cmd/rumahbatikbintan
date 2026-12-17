@php
    $restoreTranslationInput = old('_translation_locale') === $translationLocale && old('_translation_group') === $translationGroup;
    $translationDrafts = [];
    foreach ($translationGroups[$translationGroup] as $key => $source) {
        $translationDrafts[$key] = \App\Support\SiteLanguage::translationDraft($key, $source, $translationLocale, $translationSaved, $translationCatalogue, $translationDefaults);
    }
    $translationReviewCount = count(array_filter($translationDrafts, fn ($draft) => $draft['status'] !== 'current'));
    $translationLanguageLabel = \App\Support\TranslationEditor::languageLabel($translationLocale);
    $translationOverallCount = array_sum(array_column($translationAlerts, 'count'));
@endphp
<section id="tab-sec-translations" class="dashboard-tab-content" data-translation-editor data-locale="{{ $translationLocale }}" data-group="{{ $translationGroup }}" data-open="{{ request('translations') || old('_translation_locale') ? 'true' : 'false' }}">
    <div class="card-custom translation-editor-card">
        <div class="card-header-custom">
            <div><h5>Bahasa website</h5><p>Pilih bagian, bandingkan dengan teks Indonesia, lalu simpan terjemahan.</p></div>
        </div>
        <div class="card-body-custom translation-form">
            <p class="translation-summary" data-translation-overall-count="{{ $translationOverallCount }}">
                <strong>{{ $translationOverallCount }} terjemahan perlu tindakan</strong> di seluruh website.
                <small>Jumlah mencakup semua bahasa. Satu teks dalam dua bahasa dihitung sebagai dua terjemahan.</small>
            </p>
            <form action="{{ route('admin.dashboard') }}" method="GET" class="translation-selectors" data-translation-selectors>
                <input type="hidden" name="translations" value="1">
                <fieldset class="translation-languages">
                    <legend>Bahasa terjemahan</legend>
                    @foreach(config('site-languages.supported') as $locale => $language)
                    @if($locale !== 'id')
                    <label class="translation-language">
                        <input type="radio" name="translation_locale" value="{{ $locale }}" @checked($translationLocale === $locale)>
                        <span>
                            {{ \App\Support\TranslationEditor::languageLabel($locale) }}
                            <small data-translation-total="{{ $locale }}">Seluruh website: {{ $translationAlerts[$locale]['count'] ?? 0 }}</small>
                            <small data-translation-local="{{ $locale }}">Bagian ini: {{ $translationAlerts[$locale]['groups'][$translationGroup] ?? 0 }}</small>
                        </span>
                    </label>
                    @endif
                    @endforeach
                </fieldset>
                <div class="translation-group-picker">
                    <label for="translationGroup" class="form-label-custom">Bagian konten</label>
                    <select id="translationGroup" name="translation_group" class="form-select">
                        @foreach($translationGroups as $group => $fields)
                        <option value="{{ $group }}" @selected($translationGroup === $group)>
                            {{ $group }} ({{ count($fields) }} teks)
                            @if(isset($translationAlerts[$translationLocale]['groups'][$group]))
                            — {{ $translationAlerts[$translationLocale]['groups'][$group] }} perlu tindakan
                            @endif
                        </option>
                        @endforeach
                    </select>
                </div>
                <button class="btn-accent" type="submit" data-translation-load>Tampilkan</button>
            </form>
            <p class="translation-count-hint">Angka pada tab menunjukkan terjemahan yang belum tersedia atau perlu diperiksa. Bagian ini: <strong>{{ $translationGroup }}</strong>.</p>

            <nav class="translation-actions" aria-label="Bagian yang perlu tindakan" data-translation-actions>
                <h6>Bagian yang perlu tindakan · {{ $translationLanguageLabel }}</h6>
                @if(!empty($translationAlerts[$translationLocale]['groups']))
                <ul>
                    @foreach($translationAlerts[$translationLocale]['groups'] as $group => $count)
                    <li>
                        <a href="{{ route('admin.dashboard', ['translations' => 1, 'translation_locale' => $translationLocale, 'translation_group' => $group]) }}" @if($translationGroup === $group) aria-current="page" @endif>
                            <span>{{ $group }}</span><span class="translation-action-count">{{ $count }} perlu tindakan</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
                @else
                <p>Tidak ada terjemahan yang perlu tindakan dalam bahasa ini.</p>
                @endif
            </nav>

            <details class="translation-help">
                <summary>Bantuan penerjemahan</summary>
                <ul>
                    <li>Edit teks Indonesia melalui menu konten biasa. Foto, harga, kontak, dan nama motif digunakan bersama. Teks yang dipakai di beberapa halaman cukup diterjemahkan sekali.</li>
                    <li>Teks yang belum diterjemahkan atau belum diperiksa akan memakai teks Indonesia atau terjemahan bawaan yang masih sesuai.</li>
                    <li>Untuk teks lama, perbarui terjemahannya atau centang konfirmasi jika isinya masih sesuai. Menyimpan teks lain tidak menyetujui teks lama secara otomatis.</li>
                    <li>Kosongkan kolom untuk kembali ke terjemahan bawaan. Pertahankan baris baru pada daftar.</li>
                </ul>
            </details>

            <div class="translation-tools" data-translation-tools hidden>
                <div class="translation-search">
                    <label for="translationSearch" class="form-label-custom">Cari dalam bagian ini</label>
                    <input id="translationSearch" type="search" class="form-control" placeholder="Cari teks Indonesia atau terjemahan…" data-translation-search>
                </div>
                <fieldset class="translation-filters">
                    <legend>Tampilkan</legend>
                    <label><input type="radio" name="translation_filter" value="review" data-translation-filter @checked($translationReviewCount > 0)> Perlu tindakan ({{ $translationReviewCount }})</label>
                    <label><input type="radio" name="translation_filter" value="all" data-translation-filter @checked($translationReviewCount === 0)> Semua ({{ count($translationDrafts) }})</label>
                </fieldset>
                <p class="translation-result-count" data-translation-results aria-live="polite"></p>
            </div>

            <form action="{{ route('admin.translations.update') }}" method="POST" data-translation-form>
                @csrf
                <input type="hidden" name="_translation_locale" value="{{ $translationLocale }}">
                <input type="hidden" name="_translation_group" value="{{ $translationGroup }}">
                @foreach($translationSections as $section => $fields)
                @php
                    $sectionReviewCount = count(array_filter(array_intersect_key($translationDrafts, $fields), fn ($draft) => $draft['status'] !== 'current'));
                @endphp
                <section class="translation-section" data-translation-section aria-labelledby="translation-section-{{ $loop->index }}">
                    <h3 id="translation-section-{{ $loop->index }}">{{ $section }}<span class="translation-section-count" data-translation-section-count="{{ $sectionReviewCount }}">{{ $sectionReviewCount }} perlu tindakan</span></h3>
                    @foreach($fields as $key => $field)
                    @php
                        $source = $field['source'];
                        $plainSource = \App\Support\TranslationEditor::plain($source);
                        $draft = $translationDrafts[$key];
                        $translationStatus = $draft['status'];
                        $translationValue = $restoreTranslationInput ? old('translations.'.$key, $draft['value']) : $draft['value'];
                        $sourceHash = $restoreTranslationInput ? old('source_hashes.'.$key, hash('sha256', $source)) : hash('sha256', $source);
                        $sourceChanged = $sourceHash !== hash('sha256', $source);
                        $fieldHasError = $sourceChanged || $errors->has('translations.'.$key) || $errors->has('reviewed.'.$key) || $errors->has('source_hashes.'.$key);
                        $statusLabel = match ($translationStatus) { 'outdated' => 'Perlu diperiksa', 'missing' => 'Belum diterjemahkan', default => 'Siap' };
                    @endphp
                    <div class="translation-field" data-translation-field data-status="{{ $translationStatus }}" data-invalid="{{ $fieldHasError ? 'true' : 'false' }}" data-search="{{ $section.' '.$field['label'].' '.$plainSource }}">
                        <input type="hidden" name="source_hashes[{{ $key }}]" value="{{ $sourceHash }}">
                        <div class="translation-field-heading">
                            <label for="translation-{{ $key }}">{{ $field['label'] }}</label>
                            <span class="translation-status translation-status-{{ $translationStatus }}">{{ $statusLabel }}</span>
                            <span class="translation-dirty" data-translation-dirty hidden>Belum disimpan</span>
                        </div>
                        <div class="translation-columns">
                            <div class="translation-source" lang="id">
                                <span class="translation-column-label">Teks Indonesia</span>
                                @if(mb_strlen($plainSource) > 500)
                                <p>{{ \Illuminate\Support\Str::limit($plainSource, 280) }}</p>
                                <details><summary>Baca teks lengkap</summary><p>{{ $plainSource }}</p></details>
                                @else
                                <p>{{ $plainSource }}</p>
                                @endif
                            </div>
                            <div class="translation-target">
                                <label class="translation-column-label" for="translation-{{ $key }}">Terjemahan {{ $translationLanguageLabel }}</label>
                                @if($translationStatus !== 'current')
                                <p class="translation-inline-note translation-inline-note-{{ $translationStatus }}" id="translation-status-{{ $key }}" role="note">{{ $translationStatus === 'outdated' ? 'Periksa terjemahan lama ini agar sesuai dengan teks Indonesia terbaru.' : 'Belum diterjemahkan. Isi terjemahan agar pengunjung dapat membacanya dalam bahasa ini.' }}</p>
                                @endif
                                <textarea id="translation-{{ $key }}" name="translations[{{ $key }}]" data-original-value="{{ $draft['value'] }}" class="form-control" lang="{{ config('site-languages.supported.'.$translationLocale.'.html') }}" rows="4" maxlength="10000" @if($translationStatus !== 'current') aria-describedby="translation-status-{{ $key }}" @endif @if($fieldHasError) aria-invalid="true" @endif>{{ $translationValue }}</textarea>
                                @if($translationStatus === 'outdated')
                                <label class="translation-review" for="reviewed-{{ $key }}">
                                    <input type="checkbox" id="reviewed-{{ $key }}" name="reviewed[{{ $key }}]" value="1" @checked($restoreTranslationInput && old('reviewed.'.$key))>
                                    <span>Sudah diperiksa; terjemahan lama masih sesuai.</span>
                                </label>
                                @endif
                                @if($sourceChanged)
                                <p class="text-danger small mt-2">Teks Indonesia berubah sejak formulir dibuka. Muat ulang halaman dan periksa kembali terjemahannya.</p>
                                @else
                                @error('translations.'.$key)<p class="text-danger small mt-2">{{ $message }}</p>@enderror
                                @error('source_hashes.'.$key)<p class="text-danger small mt-2">{{ $message }}</p>@enderror
                                @endif
                                @error('reviewed.'.$key)<p class="text-danger small mt-2">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                    @endforeach
                </section>
                @endforeach
                <p class="translation-empty" data-translation-empty hidden>Tidak ada teks yang sesuai dengan pencarian atau filter ini.</p>
                <div class="translation-savebar">
                    <div><strong data-translation-save-status aria-live="polite">Terjemahan bagian ini</strong><small>{{ $translationGroup }} · {{ $translationLanguageLabel }}</small></div>
                    <button class="btn-primary-action" type="submit" data-translation-save>Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>
</section>
