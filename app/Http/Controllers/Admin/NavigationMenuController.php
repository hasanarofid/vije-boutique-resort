<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NavigationMenu;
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

    public function storeSubMenu(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'parent_id' => 'required|exists:navigation_menus,id',
            'title' => 'required|string|max:120',
            'url' => 'required|string|max:255',
        ]);

        $parent = NavigationMenu::whereNull('parent_id')->findOrFail($validated['parent_id']);
        $maxOrder = (int) NavigationMenu::where('parent_id', $parent->id)->max('sort_order');

        NavigationMenu::create([
            'parent_id' => $parent->id,
            'title' => $validated['title'],
            'url' => $validated['url'],
            'is_active' => true,
            'sort_order' => $maxOrder + 1,
        ]);

        return back()->with('success', "Sub-menu '{$validated['title']}' berhasil ditambahkan.");
    }

    public function updateSubMenu(Request $request, NavigationMenu $menu): RedirectResponse
    {
        if (!$menu->parent_id) {
            return back()->with('error', 'Main menu tidak dapat diubah.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:120',
            'url' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $menu->update($validated);

        return back()->with('success', "Sub-menu '{$menu->title}' berhasil diperbarui.");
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
