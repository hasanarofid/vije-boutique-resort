<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Stichoza\GoogleTranslate\GoogleTranslate;

class LanguageController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Languages/Index', [
            'languages' => Language::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:10|alpha_dash|unique:languages,code',
            'name' => 'required|string|max:100',
            'native_name' => 'required|string|max:100',
        ]);

        $code = strtolower($validated['code']);
        $maxOrder = (int) Language::max('sort_order');

        Language::create([
            'code' => $code,
            'name' => $validated['name'],
            'native_name' => $validated['native_name'],
            'is_active' => true,
            'is_default' => false,
            'sort_order' => $maxOrder + 1,
        ]);

        $this->generateJsonTranslation($code);

        return back()->with('success', "Bahasa {$validated['name']} ({$code}) berhasil ditambahkan.");
    }

    public function toggle(Language $language): RedirectResponse
    {
        if ($language->is_default && $language->is_active) {
            return back()->with('error', 'Bahasa default tidak bisa dinonaktifkan.');
        }

        $language->update(['is_active' => !$language->is_active]);

        return back()->with('success', "Status bahasa {$language->name} diperbarui.");
    }

    public function setDefault(Language $language): RedirectResponse
    {
        Language::query()->update(['is_default' => false]);
        $language->update([
            'is_default' => true,
            'is_active' => true,
        ]);

        return back()->with('success', "{$language->name} ditetapkan sebagai bahasa default.");
    }

    public function destroy(Language $language): RedirectResponse
    {
        if ($language->is_default) {
            return back()->with('error', 'Bahasa default tidak dapat dihapus.');
        }

        $language->delete();

        return back()->with('success', "Bahasa {$language->name} dihapus.");
    }

    protected function generateJsonTranslation(string $targetCode): void
    {
        $targetPath = lang_path("{$targetCode}.json");
        if (file_exists($targetPath)) {
            return;
        }

        $enPath = lang_path('en.json');
        if (!file_exists($enPath)) {
            return;
        }

        $enStrings = json_decode(file_get_contents($enPath), true) ?? [];
        $translated = [];

        try {
            $tr = new GoogleTranslate($targetCode, 'en');
            foreach ($enStrings as $key => $val) {
                $translated[$key] = $tr->translate($val) ?: $val;
            }
        } catch (\Throwable) {
            $translated = $enStrings;
        }

        if (!is_dir(lang_path())) {
            mkdir(lang_path(), 0755, true);
        }

        file_put_contents($targetPath, json_encode($translated, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
