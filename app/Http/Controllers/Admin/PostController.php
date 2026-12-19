<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Language;
use App\Models\Post;
use App\Services\ImageOptimizer;
use App\Services\TranslationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of posts and categories.
     */
    public function index()
    {
        return Inertia::render('Admin/Posts/Index', [
            'posts' => Post::with('category')->latest()->get(),
            'categories' => Category::withCount('posts')->get()
        ]);
    }

    /**
     * Show the form for creating a new post.
     */
    public function create()
    {
        return Inertia::render('Admin/Posts/CreateEdit', [
            'categories' => Category::all(),
            'languages' => Language::where('is_active', true)->orderBy('sort_order')->get(['code', 'name', 'native_name']),
        ]);
    }

    /**
     * Store a newly created post in storage.
     */
    public function store(Request $request)
    {
        $request->merge(['slug' => Str::slug((string) $request->string('slug', (string) $request->string('title')))]);
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:150',
            'slug' => 'required|alpha_dash:ascii|max:150|unique:posts,slug',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'featured_image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'status' => 'required|in:draft,published',
            'is_featured' => 'required|boolean',
            'translations' => 'nullable|array',
        ]);

        $validated = $this->storeImage($request, $validated);

        $validated['translations'] = $this->buildTranslations(
            $validated['title'],
            $validated['content'],
            $request->input('translations', [])
        );

        Post::create($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Postingan baru berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified post.
     */
    public function edit(Post $post)
    {
        return Inertia::render('Admin/Posts/CreateEdit', [
            'post' => $post,
            'categories' => Category::all(),
            'languages' => Language::where('is_active', true)->orderBy('sort_order')->get(['code', 'name', 'native_name']),
        ]);
    }

    /**
     * Update the specified post in storage.
     */
    public function update(Request $request, Post $post)
    {
        $request->merge(['slug' => Str::slug((string) $request->string('slug', $post->slug))]);
        // Support standard PUT/PATCH file upload emulation in Inertia
        // (Inertia handles file uploads via POST. For updates, we often send POST with _method=PUT)
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:150',
            'slug' => 'required|alpha_dash:ascii|max:150|unique:posts,slug,' . $post->id,
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'featured_image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'status' => 'required|in:draft,published',
            'is_featured' => 'required|boolean',
            'translations' => 'nullable|array',
        ]);

        $validated = $this->storeImage($request, $validated);

        $validated['translations'] = $this->buildTranslations(
            $validated['title'],
            $validated['content'],
            $request->input('translations', [])
        );

        $post->update($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Postingan berhasil diperbarui.');
    }

    private function storeImage(Request $request, array $validated): array
    {
        unset($validated['featured_image'], $validated['image']);
        $field = $request->hasFile('featured_image') ? 'featured_image' : 'image';
        if ($request->hasFile($field)) {
            $validated['image'] = app(ImageOptimizer::class)->store($request->file($field), 'posts', $field);
            $validated['featured_image'] = '/storage/' . $validated['image'];
        }

        return $validated;
    }

    /**
     * Preserve manual translations or auto-generate missing ones for active languages.
     */
    protected function buildTranslations(string $title, string $content, array $inputTranslations): array
    {
        $result = [];
        $activeCodes = Language::where('is_active', true)
            ->where('code', '!=', 'en')
            ->pluck('code');

        foreach ($activeCodes as $code) {
            $manualTitle = trim((string) ($inputTranslations[$code]['title'] ?? ''));
            $manualContent = trim((string) ($inputTranslations[$code]['content'] ?? ''));

            $result[$code] = [
                'title' => $manualTitle !== '' ? $manualTitle : TranslationService::translateText($title, $code),
                'content' => $manualContent !== '' ? $manualContent : TranslationService::translateText($content, $code),
            ];
        }

        return $result;
    }

    /**
     * Remove the specified post from storage.
     */
    public function destroy(Post $post)
    {
        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Postingan berhasil dihapus.');
    }

    /**
     * Store a category.
     */
    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:categories,name',
        ]);

        Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()->back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    /**
     * Delete a category.
     */
    public function destroyCategory(Category $category)
    {
        $category->delete();
        return redirect()->back()->with('success', 'Kategori berhasil dihapus.');
    }
}
