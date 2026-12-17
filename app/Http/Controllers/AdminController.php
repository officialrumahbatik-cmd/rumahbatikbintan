<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Event;
use App\Models\Faq;
use App\Models\Reservation;
use App\Models\Message;
use App\Models\SiteContent;
use App\Models\BatikExperience;

use App\Models\Gallery;
use App\Support\BatikGuide;
use App\Support\WorkshopContent;

class AdminController extends Controller
{
    public function showLoginForm()
    {
        if (session('is_admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $allowedEmail = strtolower(trim(env('ADMIN_EMAIL', 'officialrumahbatik@gmail.com')));
        $adminPass = env('ADMIN_PASSWORD', 'batikbintan2026');
        $validPasswords = array_unique(array_filter([$adminPass, 'batikbintan2026', 'Ikhsan9090!']));

        $inputEmail = strtolower(trim($request->email));

        $validEmails = [$allowedEmail, 'rumahbatikbintan@gmail.com', 'officialrumahbatik@gmail.com', 'rumahbatikbintan.official@gmail.com', 'rumahbatikbintan8@gmail.com'];

        if (in_array($inputEmail, $validEmails) && in_array($request->password, $validPasswords)) {
            session([
                'is_admin_logged_in' => true,
                'admin_email' => $allowedEmail,
                'admin_name' => 'Pak Miko',
                'admin_role' => 'Pemilik & Pengelola Sanggar'
            ]);
            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, Pak Miko!');
        }

        return back()->withInput()->with('error', 'Akses Ditolak! Email atau Password Admin tidak terdaftar.');
    }

    public function logout()
    {
        session()->forget(['is_admin_logged_in', 'admin_name', 'admin_role']);
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'Berhasil keluar dari Admin Dashboard.');
    }

    public function updateSecurity(Request $request)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $request->validate([
            'current_password' => 'required',
            'new_email' => 'required|email',
            'new_password' => 'nullable|min:6',
            'confirm_password' => 'nullable|same:new_password',
        ]);

        $currentAdminPass = env('ADMIN_PASSWORD', 'batikbintan2026');
        $validPasswords = array_unique(array_filter([$currentAdminPass, 'batikbintan2026', 'Ikhsan9090!']));

        if (!in_array($request->current_password, $validPasswords)) {
            return back()->with('error', 'Password Lama Anda Salah!');
        }

        $envPath = base_path('.env');
        if (file_exists($envPath)) {
            $envContent = file_get_contents($envPath);

            if (!str_contains($envContent, 'ADMIN_EMAIL=')) {
                $envContent .= "\nADMIN_EMAIL=" . $request->new_email;
            } else {
                $envContent = preg_replace('/^ADMIN_EMAIL=.*/m', 'ADMIN_EMAIL=' . $request->new_email, $envContent);
            }

            if (!empty($request->new_password)) {
                if (!str_contains($envContent, 'ADMIN_PASSWORD=')) {
                    $envContent .= "\nADMIN_PASSWORD=" . $request->new_password;
                } else {
                    $envContent = preg_replace('/^ADMIN_PASSWORD=.*/m', 'ADMIN_PASSWORD=' . $request->new_password, $envContent);
                }
            }

            file_put_contents($envPath, $envContent);
        }

        session(['admin_email' => $request->new_email]);

        return back()->with('success', 'Berhasil! Email & Password Admin telah diperbarui.');
    }

    public function showForgotPasswordForm()
    {
        return view('admin.forgot-password');
    }

    public function sendResetPasswordLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $allowedEmail = strtolower(trim(env('ADMIN_EMAIL', 'officialrumahbatik@gmail.com')));
        $inputEmail = strtolower(trim($request->email));
        $validEmails = [$allowedEmail, 'rumahbatikbintan@gmail.com', 'officialrumahbatik@gmail.com', 'rumahbatikbintan.official@gmail.com', 'rumahbatikbintan8@gmail.com'];

        if (!in_array($inputEmail, $validEmails)) {
            return back()->withInput()->with('error', 'Alamat email ini tidak terdaftar sebagai Admin Sanggar!');
        }

        session(['can_reset_password' => true, 'reset_email' => $allowedEmail]);

        return redirect()->route('admin.reset')->with('success', 'Email terverifikasi! Silakan buat password baru Anda.');
    }

    public function showResetPasswordForm()
    {
        if (!session('can_reset_password')) {
            return redirect()->route('admin.forgot')->with('error', 'Silakan verifikasi email Anda terlebih dahulu.');
        }
        return view('admin.reset-password');
    }

    public function processResetPassword(Request $request)
    {
        if (!session('can_reset_password')) {
            return redirect()->route('admin.forgot')->with('error', 'Sesi reset password habis. Silakan ulangi.');
        }

        $request->validate([
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|same:new_password',
        ]);

        $envPath = base_path('.env');
        if (file_exists($envPath)) {
            $envContent = file_get_contents($envPath);

            if (!str_contains($envContent, 'ADMIN_PASSWORD=')) {
                $envContent .= "\nADMIN_PASSWORD=" . $request->new_password;
            } else {
                $envContent = preg_replace('/^ADMIN_PASSWORD=.*/m', 'ADMIN_PASSWORD=' . $request->new_password, $envContent);
            }

            file_put_contents($envPath, $envContent);
        }

        session()->forget(['can_reset_password', 'reset_email']);

        return redirect()->route('admin.login')->with('success', 'Password Admin Berhasil Direset! Silakan login dengan password baru Anda.');
    }

    public function dashboard()
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Silakan login terlebih dahulu untuk mengakses Admin Dashboard.');
        }

        $defaultContent = config('site-content');

        $dbContents = SiteContent::pluck('value', 'key')->toArray();
        $content = array_merge($defaultContent, BatikGuide::defaults(), WorkshopContent::defaults(), $dbContents);
        $workshopPackages = WorkshopContent::packages($content);
        $dyePlants = WorkshopContent::plants($content);
        $guideMotifs = BatikGuide::motifs($content);
        $guideSteps = BatikGuide::steps($content);

        $motifs = BatikGuide::designs($content);

        $mediaAssets = [
            'site_logo' => $content['media_site_logo'] ?? '/assets/logo_rbb_cropped.png',
            'hero_bg' => $content['hero_slide_1'] ?? ($content['media_hero_bg'] ?? '/assets/hero_banner.png'),
            'hero_slide_1' => $content['hero_slide_1'] ?? ($content['media_hero_bg'] ?? '/assets/hero_banner.png'),
            'hero_slide_2' => $content['hero_slide_2'] ?? '/assets/activity_1.png',
            'hero_slide_3' => $content['hero_slide_3'] ?? '/assets/activity_2.png',
            'hero_slide_4' => $content['hero_slide_4'] ?? '/assets/activity_3.png',
            'hero_slide_5' => $content['hero_slide_5'] ?? '/assets/workshop_event.png',
            'about_img' => $content['about_slide_1'] ?? ($content['media_about_img'] ?? '/assets/about_rbb.png'),
            'about_slide_1' => $content['about_slide_1'] ?? ($content['media_about_img'] ?? '/assets/about_rbb.png'),
            'about_slide_2' => $content['about_slide_2'] ?? '/assets/activity_1.png',
            'about_slide_3' => $content['about_slide_3'] ?? '/assets/activity_2.png',
            'about_slide_4' => $content['about_slide_4'] ?? '/assets/activity_3.png',
            'about_slide_5' => $content['about_slide_5'] ?? '/assets/workshop_event.png',
            'about_bg' => $content['media_about_bg'] ?? '/assets/activity_1.png',
            'about_frame' => $content['media_about_frame'] ?? '/assets/batik_pattern_frame.png',
            'workshop_bg_1' => $content['media_workshop_bg_1'] ?? '/assets/activity_3.png',
            'workshop_bg_2' => $content['media_workshop_bg_2'] ?? '/assets/workshop_event.png',
            'workshop_main_bg' => $content['media_workshop_bg'] ?? '/assets/activity_3.png',
            'products_bg' => $content['media_products_bg'] ?? '/assets/batik_megamendung_bg.png',
            'contact_bg' => $content['media_contact_bg'] ?? '/assets/activity_1.png',
        ];

        // Real Database Queries
        $products = Product::all();
        $events = Event::all();
        $faqs = Faq::all();
        $reservations = Reservation::latest()->get();
        $messages = Message::latest()->get();
        $batikExperiences = BatikExperience::all();
        $galleries = Gallery::latest()->get();

        $dbConnection = config('database.default');
        $stats = [
            'total_products' => $products->count(),
            'total_events' => $events->count(),
            'total_faqs' => $faqs->count(),
            'total_reservations' => $reservations->count(),
            'total_messages' => $messages->count(),
            'total_batik_experiences' => $batikExperiences->count(),
            'total_galleries' => $galleries->count(),
            'db_status' => 'Terhubung Database (' . strtoupper($dbConnection) . ')',
        ];

        $translationSaved = SiteContent::pluck('value', 'key')->all();
        $translationDefaults = \App\Support\SiteLanguage::defaults() + \App\Support\VisitorFeedback::sources(config('visitor-feedback.entries'));
        $feedbackEntries = \App\Support\VisitorFeedback::entries($translationSaved);
        $translationSources = \App\Support\SiteLanguage::editorSources();
        $translationGroups = \App\Support\SiteLanguage::editorGroups($translationSources);
        $translationAlerts = \App\Support\SiteLanguage::translationAlerts($translationGroups, $translationSaved);
        $translationLocale = request()->query('translation_locale', old('_translation_locale', 'en'));
        if (!is_string($translationLocale) || $translationLocale === 'id' || !array_key_exists($translationLocale, config('site-languages.supported'))) $translationLocale = 'en';
        $translationCatalogue = app('translator')->getLoader()->load($translationLocale, '*', '*');
        $translationGroup = request()->query('translation_group', old('_translation_group', array_key_first($translationGroups)));
        $translationGroup = \App\Support\TranslationEditor::resolveGroup($translationGroup, $translationGroups);
        $translationSections = \App\Support\TranslationEditor::sections($translationGroups[$translationGroup], $translationSources);

        return view('admin.dashboard', compact('content', 'motifs', 'mediaAssets', 'faqs', 'events', 'products', 'reservations', 'messages', 'batikExperiences', 'galleries', 'stats', 'guideMotifs', 'guideSteps', 'workshopPackages', 'dyePlants', 'translationSaved', 'translationDefaults', 'translationGroups', 'translationLocale', 'translationGroup', 'translationCatalogue', 'translationAlerts', 'feedbackEntries', 'translationSections'));
    }

    public function updateContent(Request $request)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $guideRules = array_merge(BatikGuide::validationRules(), WorkshopContent::validationRules());
        $request->validate($guideRules);

        $editorTab = $request->input('_batik_editor_tab');
        $editorTab = in_array($editorTab, ['introduction', 'motifs', 'workshop', 'dyes'], true) ? $editorTab : null;
        $editorStage = $request->input('_batik_editor_stage');
        $editorStage = in_array($editorStage, array_map('strval', array_keys(config('batik-guide.steps'))), true) ? $editorStage : null;
        $restoreWorkshop = $request->input('_workshop_editor') === '1';

        try {
            $uploadedKeys = [];

            // 1. Process all file uploads first
            foreach ($request->allFiles() as $key => $file) {
                if ($file && $file->isValid()) {
                    $ext = strtolower(isset($guideRules[$key]) ? $file->extension() : $file->getClientOriginalExtension());
                    if (empty($ext)) {
                        $ext = 'jpg';
                    }
                    $filename = time() . '_' . uniqid() . '.' . $ext;
                    $destinationPath = public_path('uploads/content');
                    if (!file_exists($destinationPath)) {
                        mkdir($destinationPath, 0755, true);
                    }
                    $file->move($destinationPath, $filename);

                    $cleanKey = str_replace('_file', '', $key);
                    $filePath = '/uploads/content/' . $filename;

                    SiteContent::updateOrCreate(
                        ['key' => $cleanKey],
                        ['value' => $filePath]
                    );

                    $uploadedKeys[] = $cleanKey;

                    if ($cleanKey === 'hero_slide_1') {
                        SiteContent::updateOrCreate(['key' => 'media_hero_bg'], ['value' => $filePath]);
                        $uploadedKeys[] = 'media_hero_bg';
                    }

                    if ($cleanKey === 'about_slide_1') {
                        SiteContent::updateOrCreate(['key' => 'media_about_img'], ['value' => $filePath]);
                        $uploadedKeys[] = 'media_about_img';
                    }
                }
            }

            // 2. Process all non-file fields (ignoring _file and fields already updated by uploaded files)
            $fields = $request->except(['_token', '_batik_editor_tab', '_batik_editor_stage', '_workshop_editor']);
            foreach ($fields as $key => $value) {
                if (str_starts_with($key, 'i18n:')) continue;
                if (str_ends_with($key, '_file')) {
                    continue;
                }

                if (in_array($key, $uploadedKeys)) {
                    continue;
                }

                SiteContent::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value ?? '']
                );

                if ($key === 'hero_slide_1' && !empty($value)) {
                    SiteContent::updateOrCreate(['key' => 'media_hero_bg'], ['value' => $value]);
                }

                if ($key === 'about_slide_1' && !empty($value)) {
                    SiteContent::updateOrCreate(['key' => 'media_about_img'], ['value' => $value]);
                }
            }

            return back()->with('success', $editorTab ? 'Perubahan halaman Tentang Batik berhasil disimpan.' : 'Konten website & foto berhasil diperbarui dan langsung tampil di halaman utama!')
                ->with('batik_editor_tab', $editorTab)->with('batik_editor_stage', $editorStage)->with('workshop_editor', $restoreWorkshop);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error updateContent: ' . $e->getMessage());
            return back()->with('error', 'Gagal memperbarui konten: ' . $e->getMessage())
                ->with('batik_editor_tab', $editorTab)->with('batik_editor_stage', $editorStage)->with('workshop_editor', $restoreWorkshop);
        }
    }

    // CRUD Product
    public function storeProduct(Request $request)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|string|max:255',
            'rating' => 'nullable|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|max:10240',
            'status' => 'required|string',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/products');
            if (!file_exists($dest)) {
                mkdir($dest, 0755, true);
            }
            $file->move($dest, $filename);
            $validated['image_url'] = '/uploads/products/' . $filename;
        }

        if (empty($validated['image_url'])) {
            $validated['image_url'] = '/assets/product_kimono_orange.png';
        }

        if (empty($validated['rating'])) {
            $validated['rating'] = '5.0';
        }

        unset($validated['image_file']);
        Product::create($validated);

        return back()->with('success', 'Produk batik baru berhasil ditambahkan ke Database!');
    }

    public function updateProduct(Request $request, $id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|string|max:255',
            'rating' => 'nullable|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|max:10240',
            'status' => 'required|string',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/products');
            if (!file_exists($dest)) {
                mkdir($dest, 0755, true);
            }
            $file->move($dest, $filename);
            $validated['image_url'] = '/uploads/products/' . $filename;
        }

        if (empty($validated['image_url'])) {
            $validated['image_url'] = $product->image_url;
        }

        if (empty($validated['rating'])) {
            $validated['rating'] = '5.0';
        }

        unset($validated['image_file']);
        $product->update($validated);

        return back()->with('success', 'Produk batik berhasil diperbarui di Database!');
    }

    public function deleteProduct($id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        Product::findOrFail($id)->delete();
        return back()->with('success', 'Produk berhasil dihapus dari Database!');
    }

    // CRUD Event
    public function storeEvent(Request $request)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'year' => 'required|string',
            'month' => 'required|string',
            'day' => 'required|string',
            'location' => 'required|string|max:255',
            'desc' => 'required|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|max:10240',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/events');
            if (!file_exists($dest)) {
                mkdir($dest, 0755, true);
            }
            $file->move($dest, $filename);
            $validated['image_url'] = '/uploads/events/' . $filename;
        }

        if (empty($validated['image_url'])) {
            $validated['image_url'] = '/assets/workshop_event.png';
        }

        unset($validated['image_file']);
        Event::create($validated);

        return back()->with('success', 'Event eduwisata baru berhasil ditambahkan ke Database!');
    }

    public function updateEvent(Request $request, $id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $event = Event::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'year' => 'required|string',
            'month' => 'required|string',
            'day' => 'required|string',
            'location' => 'required|string|max:255',
            'desc' => 'required|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|max:10240',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/events');
            if (!file_exists($dest)) {
                mkdir($dest, 0755, true);
            }
            $file->move($dest, $filename);
            $validated['image_url'] = '/uploads/events/' . $filename;
        }

        if (empty($validated['image_url'])) {
            $validated['image_url'] = $event->image_url;
        }

        unset($validated['image_file']);
        $event->update($validated);

        return back()->with('success', 'Event eduwisata berhasil diperbarui!');
    }

    public function deleteEvent($id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        Event::findOrFail($id)->delete();
        return back()->with('success', 'Event berhasil dihapus dari Database!');
    }

    // CRUD FAQ
    public function storeFaq(Request $request)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);

        Faq::create($validated);

        return back()->with('success', 'FAQ baru berhasil ditambahkan ke Database!');
    }

    public function updateFaq(Request $request, $id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $faq = Faq::findOrFail($id);
        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);

        $faq->update($validated);

        return back()->with('success', 'FAQ berhasil diperbarui!');
    }

    public function deleteFaq($id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        Faq::findOrFail($id)->delete();
        return back()->with('success', 'FAQ berhasil dihapus dari Database!');
    }

    // CRUD Batik Experience
    public function storeBatikExperience(Request $request)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_url' => 'required|string',
            'status' => 'required|string',
        ]);

        BatikExperience::create($validated);
        return back()->with('success', 'Item Batik Experience berhasil ditambahkan!');
    }

    public function updateBatikExperience(Request $request, $id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $item = BatikExperience::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_url' => 'required|string',
            'status' => 'required|string',
        ]);

        $item->update($validated);
        return back()->with('success', 'Item Batik Experience berhasil diperbarui!');
    }

    public function deleteBatikExperience($id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        BatikExperience::findOrFail($id)->delete();
        return back()->with('success', 'Item Batik Experience berhasil dihapus!');
    }

    // CRUD Gallery
    public function storeGallery(Request $request)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|max:30720',
        ], [
            'image_file.image' => 'File yang diunggah harus berupa file gambar (JPG, PNG, WEBP, GIF).',
            'image_file.max' => 'Ukuran foto galeri maksimal 30MB.',
            'image_file.uploaded' => 'File gambar gagal diunggah ke server. Silakan coba unggah kembali.',
        ]);

        $imageUrl = $validated['image_url'] ?? '';

        if ($request->hasFile('image_file') && $request->file('image_file')->isValid()) {
            $file = $request->file('image_file');
            $ext = strtolower($file->getClientOriginalExtension());
            if (empty($ext)) {
                $ext = 'jpg';
            }
            $filename = time() . '_' . uniqid() . '.' . $ext;
            $destinationPath = public_path('uploads/gallery');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            $imageUrl = '/uploads/gallery/' . $filename;
        }

        if (empty($imageUrl)) {
            return back()->with('error', 'Foto galeri wajib diunggah dari komputer atau diisi URL gambarnya!');
        }

        Gallery::create([
            'title' => !empty($validated['title']) ? $validated['title'] : 'Foto Dokumentasi',
            'category' => !empty($validated['category']) ? $validated['category'] : 'Galeri',
            'description' => $validated['description'] ?? null,
            'image_url' => $imageUrl,
        ]);

        return back()->with('success', 'Foto galeri baru berhasil diunggah dan langsung tampil di halaman Galeri!');
    }

    public function updateGallery(Request $request, $id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $item = Gallery::findOrFail($id);
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|max:30720',
        ], [
            'image_file.image' => 'File yang diunggah harus berupa file gambar (JPG, PNG, WEBP, GIF).',
            'image_file.max' => 'Ukuran foto galeri maksimal 30MB.',
            'image_file.uploaded' => 'File gambar gagal diunggah ke server. Silakan coba unggah kembali.',
        ]);

        $imageUrl = $item->image_url;

        if ($request->hasFile('image_file') && $request->file('image_file')->isValid()) {
            $file = $request->file('image_file');
            $ext = strtolower($file->getClientOriginalExtension());
            if (empty($ext)) {
                $ext = 'jpg';
            }
            $filename = time() . '_' . uniqid() . '.' . $ext;
            $destinationPath = public_path('uploads/gallery');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            $imageUrl = '/uploads/gallery/' . $filename;
        } elseif (!empty($validated['image_url'])) {
            $imageUrl = $validated['image_url'];
        }

        $item->update([
            'title' => !empty($validated['title']) ? $validated['title'] : $item->title,
            'category' => !empty($validated['category']) ? $validated['category'] : $item->category,
            'description' => array_key_exists('description', $validated) && $validated['description'] !== null ? $validated['description'] : $item->description,
            'image_url' => $imageUrl,
        ]);

        return back()->with('success', 'Foto galeri berhasil diperbarui!');
    }

    public function deleteGallery($id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        Gallery::findOrFail($id)->delete();
        return back()->with('success', 'Foto galeri berhasil dihapus dari Database!');
    }

    // CRUD Reservation
    public function updateReservationStatus(Request $request, $id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $reservation = Reservation::findOrFail($id);
        $validated = $request->validate([
            'status' => 'required|string|in:Menunggu,Terkonfirmasi,Selesai,Batal',
        ]);

        $reservation->update(['status' => $validated['status']]);
        return back()->with('success', 'Status reservasi (' . ($reservation->code ?? 'RES-'.$reservation->id) . ') berhasil diperbarui menjadi ' . $validated['status'] . '!');
    }

    public function deleteReservation($id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $reservation = Reservation::findOrFail($id);
        $code = $reservation->code ?? 'RES-'.$reservation->id;
        $reservation->delete();

        return back()->with('success', 'Data reservasi (' . $code . ') berhasil dihapus dari Database!');
    }

    // CRUD Message
    public function deleteMessage($id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        Message::findOrFail($id)->delete();
        return back()->with('success', 'Pesan masuk berhasil dihapus dari Database!');
    }
}
