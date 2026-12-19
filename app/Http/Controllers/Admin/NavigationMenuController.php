<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ImageOptimizer;
use App\Models\NavigationMenu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NavigationMenuController extends Controller
{
    public function index(): Response
    {
        $mainMenus = NavigationMenu::whereNull('parent_id')
            ->orderBy('sort_order')
            ->with('children')
            ->get();

        return Inertia::render('Admin/Menus/Index', [
            'mainMenus' => $mainMenus,
        ]);
    }

    public function editSubMenu(NavigationMenu $menu): Response
    {
        abort_unless($menu->parent_id !== null, 404);
        $menu->load('parent');

        return Inertia::render('Admin/Menus/Edit', [
            'menu' => $menu,
        ]);
    }

    public function storeSubMenu(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'parent_id' => 'required|exists:navigation_menus,id',
            'title' => 'required|string|max:120',
            'url' => 'required|string|max:255',
        ]);

        $parent = NavigationMenu::whereNull('parent_id')->findOrFail($validated['parent_id']);
        $maxOrder = (int) NavigationMenu::where('parent_id', $parent->id)->max('sort_order');
        $cleanUrl = '/' . ltrim($validated['url'], '/');

        $created = NavigationMenu::create([
            'parent_id' => $parent->id,
            'title' => $validated['title'],
            'subtitle' => "Discover {$validated['title']} at Vije Boutique Resort, Ubud — Bali.",
            'url' => $cleanUrl,
            'blocks' => [
                [
                    'id' => 'blk_' . uniqid(),
                    'type' => 'text',
                    'heading' => $validated['title'] . ' — Sanctuary Experience',
                    'body' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.',
                ],
                [
                    'id' => 'blk_' . uniqid(),
                    'type' => 'image',
                    'url' => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=1600&q=80',
                    'caption' => 'Vije Boutique Resort — ' . $validated['title'],
                ],
            ],
            'is_layout_locked' => false,
            'is_active' => true,
            'sort_order' => $maxOrder + 1,
        ]);

        return redirect()->route('admin.menus.sub.edit', $created->id)
            ->with('success', "Sub-menu '{$validated['title']}' dibuat. Silakan atur blok konten seperti WordPress.");
    }

    public function updateSubMenu(Request $request, NavigationMenu $menu): RedirectResponse
    {
        if (!$menu->parent_id) {
            return back()->with('error', 'Main menu tidak dapat diubah.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:120',
            'subtitle' => 'nullable|string|max:255',
            'url' => 'required|string|max:255',
            'is_active' => 'boolean',
            'is_layout_locked' => 'boolean',
            'blocks' => 'nullable|array',
            'blocks.*.id' => 'required|string',
            'blocks.*.type' => 'required|in:text,image,video',
            'blocks.*.heading' => 'nullable|string|max:255',
            'blocks.*.body' => 'nullable|string',
            'blocks.*.url' => 'nullable|string|max:1000',
            'blocks.*.caption' => 'nullable|string|max:255',
        ]);

        // If layout is already locked and user didn't unlock it in this request, preserve block order/count
        if ($menu->is_layout_locked && ($validated['is_layout_locked'] ?? true)) {
            $validated['blocks'] = $menu->blocks;
        }

        $validated['url'] = '/' . ltrim($validated['url'], '/');
        $menu->update($validated);

        return back()->with('success', "Halaman sub-menu '{$menu->title}' berhasil disimpan.");
    }

    public function toggleLock(NavigationMenu $menu): RedirectResponse
    {
        if (!$menu->parent_id) {
            return back()->with('error', 'Main menu tidak dapat dikunci.');
        }

        $menu->update(['is_layout_locked' => !$menu->is_layout_locked]);

        return back()->with('success', $menu->is_layout_locked ? 'Tata letak dikunci.' : 'Tata letak dibuka kembali.');
    }

    public function uploadBlockImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $path = app(ImageOptimizer::class)->store($request->file('image'), 'menus', 'image');

        return response()->json([
            'url' => '/storage/' . $path,
        ]);
    }

    public function destroySubMenu(NavigationMenu $menu): RedirectResponse
    {
        if (!$menu->parent_id) {
            return back()->with('error', 'Main menu tidak dapat dihapus.');
        }

        $menu->delete();

        return back()->with('success', 'Sub-menu berhasil dihapus.');
    }
}
