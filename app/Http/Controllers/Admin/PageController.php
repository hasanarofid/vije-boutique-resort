<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PageController extends Controller
{
    /**
     * Display Home sections separately + pages list for SEO management.
     */
    public function index()
    {
        $homePage = Page::where('slug', 'home')->first();
        $homeSections = $homePage
            ? $homePage->sections()->orderBy('order')->get()
            : collect();

        return Inertia::render('Admin/Pages/Index', [
            'homePage' => $homePage,
            'homeSections' => $homeSections,
            'pages' => Page::withCount('sections')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Pages/CreateEdit', [
            'page' => null,
        ]);
    }

    /**
     * Store a newly created page in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'slug' => 'required|string|max:100|unique:pages,slug',
            'meta_description' => 'nullable|string|max:500',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);
        Page::create($validated);

        return redirect()->route('admin.pages.index')->with('success', 'Halaman baru berhasil dibuat.');
    }

    /**
     * Show the form for editing page metadata / SEO.
     */
    public function edit(Page $page)
    {
        return Inertia::render('Admin/Pages/CreateEdit', [
            'page' => $page->load('sections'),
        ]);
    }

    /**
     * Update the page metadata (SEO title, slug, description).
     */
    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'slug' => 'required|string|max:100|unique:pages,slug,' . $page->id,
            'meta_description' => 'nullable|string|max:500',
            'is_active' => 'required|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);
        $page->update($validated);

        return redirect()->route('admin.pages.index')->with('success', 'Detail halaman berhasil diperbarui.');
    }

    /**
     * Edit an individual section (Hero Slider, Testimonials, Editorial, etc.).
     */
    public function editSection(Section $section)
    {
        return Inertia::render('Admin/Pages/EditSection', [
            'section' => $section->load('page'),
        ]);
    }

    public function editExclusiveOffers()
    {
        $home = Page::where('slug', 'home')->firstOrFail();

        return $this->editSection($home->sections()->where('key', 'exclusive_offers')->firstOrFail());
    }

    /**
     * Update an individual section with optional uploaded slide images.
     */
    public function updateSection(Request $request, Section $section)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:120',
            'is_active' => 'required|boolean',
            'order' => 'required|integer|min:0',
            'content' => 'required|array',
            'hero_files' => 'nullable|array',
            'hero_files.*' => 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:8192',
        ]);

        $content = $validated['content'];

        if ($section->key === 'exclusive_offers') {
            $content = $request->validate([
                'content.description' => 'nullable|string|max:300',
                'content.items' => 'nullable|array|max:3',
                'content.items.*' => 'required|array:title,description,slug,image_url,is_active',
                'content.items.*.title' => 'required|string|max:100',
                'content.items.*.description' => 'required|string|max:220',
                'content.items.*.slug' => 'required|in:romantic-escape,extended-stay,early-bird,seasonal-offers|distinct',
                'content.items.*.image_url' => ['nullable', 'string', 'max:255', 'regex:~^/(?:storage/offers|images)/[A-Za-z0-9._/-]+\.(?:jpg|jpeg|png|webp|avif)$~i', 'not_regex:~(?:^|/)\.\.(?:/|$)~'],
                'content.items.*.is_active' => 'required|boolean',
                'offer_files' => 'nullable|array|max:3',
                // Keep three optimized photos plus form data below Nginx's default 1 MiB request limit.
                'offer_files.*' => 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:300',
            ])['content'] ?? [];

            foreach ($content['items'] ?? [] as $idx => $item) {
                if ($file = $request->file("offer_files.$idx")) {
                    $path = Storage::disk('public')->putFile('offers', $file);
                    if (!$path) {
                        throw \Illuminate\Validation\ValidationException::withMessages(["offer_files.$idx" => 'Foto gagal disimpan.']);
                    }
                    $content['items'][$idx]['image_url'] = '/storage/' . $path;
                }
                $content['items'][$idx]['is_active'] = (bool) $item['is_active'];
            }
        }

        if ($section->key === 'hero' && isset($content['slides']) && is_array($content['slides'])) {
            $uploadedFiles = $request->file('hero_files', []);
            foreach ($content['slides'] as $idx => $slide) {
                if (isset($uploadedFiles[$idx]) && $uploadedFiles[$idx]) {
                    $path = Storage::disk('public')->putFile('hero', $uploadedFiles[$idx]);
                    $content['slides'][$idx]['image_url'] = '/storage/' . $path;
                }
            }
        }

        $section->update([
            'title' => $validated['title'],
            'is_active' => (bool) $validated['is_active'],
            'order' => (int) $validated['order'],
            'content' => $content,
        ]);

        $route = $section->key === 'exclusive_offers' ? 'admin.exclusive-offers.edit' : 'admin.pages.index';

        return redirect()->route($route)->with('success', "Section '{$section->title}' berhasil diperbarui.");
    }

    /**
     * Remove the specified page.
     */
    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil dihapus.');
    }
}
