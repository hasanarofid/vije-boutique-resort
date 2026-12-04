<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Support\Str;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::withCount('bookings')->latest()->get();

        return Inertia::render('Admin/Rooms/Index', [
            'rooms' => $rooms
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Rooms/CreateEdit', [
            'room' => null,
        ]);
    }

    public function edit(Room $room)
    {
        return Inertia::render('Admin/Rooms/CreateEdit', [
            'room' => $room,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'badge' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price_per_night' => 'required|numeric|min:0',
            'size_sqm' => 'required|string|max:100',
            'capacity' => 'required|string|max:100',
            'bed_type' => 'required|string|max:100',
            'image_url' => 'nullable|string|max:500',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:4096',
            'total_units' => 'required|integer|min:1',
            'is_available' => 'boolean',
        ]);

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('rooms', 'public');
            $validated['image_url'] = '/storage/' . $path;
        }
        unset($validated['image_file']);

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(4);

        Room::create($validated);

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar / Villa berhasil ditambahkan!');
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'badge' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price_per_night' => 'required|numeric|min:0',
            'size_sqm' => 'required|string|max:100',
            'capacity' => 'required|string|max:100',
            'bed_type' => 'required|string|max:100',
            'image_url' => 'nullable|string|max:500',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:4096',
            'total_units' => 'required|integer|min:1',
            'is_available' => 'boolean',
        ]);

        if ($request->hasFile('image_file')) {
            if ($room->image_url && str_starts_with($room->image_url, '/storage/rooms/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $room->image_url));
            }
            $path = $request->file('image_file')->store('rooms', 'public');
            $validated['image_url'] = '/storage/' . $path;
        }
        unset($validated['image_file']);

        $room->update($validated);

        return redirect()->route('admin.rooms.index')->with('success', 'Detail Kamar berhasil diperbarui!');
    }

    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()->back()->with('success', 'Kamar / Villa telah dihapus.');
    }
}
