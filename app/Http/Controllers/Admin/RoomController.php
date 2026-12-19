<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::withCount('bookings')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return Inertia::render('Admin/Rooms/Index', [
            'rooms' => $rooms->map(fn (Room $room) => [
                ...$room->toArray(),
                'path' => $room->editorialPath(),
                'featured_position' => $room->featuredPosition(),
                'alaric_room_id' => Room::ALARIC_ROOM_IDS[$room->room_code] ?? null,
            ]),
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
            'featuredPosition' => $room->featuredPosition(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateRoom($request);

        if ($request->hasFile('image_file')) {
            $path = app(ImageOptimizer::class)->store($request->file('image_file'), 'rooms', 'image_file');
            $validated['image_url'] = '/storage/' . $path;
        }
        unset($validated['image_file']);

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(4);

        $room = Room::create($validated);
        $this->audit($request, $room, 'created', $validated);

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar / Villa berhasil ditambahkan!');
    }

    public function update(Request $request, Room $room)
    {
        $validated = $this->validateRoom($request, $room);
        $previousImage = $room->image_url;

        if ($request->hasFile('image_file')) {
            $path = app(ImageOptimizer::class)->store($request->file('image_file'), 'rooms', 'image_file');
            $validated['image_url'] = '/storage/' . $path;
        }
        unset($validated['image_file']);

        $room->update($validated);
        $this->audit($request, $room, 'updated', $room->getChanges());

        if ($request->hasFile('image_file') && str_starts_with((string) $previousImage, '/storage/rooms/')
            && !in_array($previousImage, $room->gallery ?? [], true)) {
            Storage::disk('public')->delete(substr($previousImage, strlen('/storage/')));
        }

        return redirect()->route('admin.rooms.index')->with('success', 'Detail Kamar berhasil diperbarui!');
    }

    protected function validateRoom(Request $request, ?Room $room = null): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'room_code' => ['nullable', 'string', 'max:50', Rule::unique('rooms')->ignore($room?->id)],
            'category' => 'required|string|max:255',
            'view_type' => 'nullable|string|max:100',
            'badge' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price_per_night' => 'required|numeric|min:0',
            'size_sqm' => 'required|string|max:100',
            'capacity' => 'required|string|max:100',
            'max_adults' => 'nullable|integer|min:1|max:20',
            'max_children' => 'nullable|integer|min:0|max:20',
            'bed_type' => 'required|string|max:100',
            'image_url' => 'nullable|string|max:500',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'total_units' => 'required|integer|min:1',
            'is_available' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);
    }

    public function destroy(Request $request, Room $room)
    {
        if ($room->bookings()->exists()) {
            return redirect()->back()->with('error', 'Kamar yang memiliki reservasi tidak dapat dihapus. Nonaktifkan publikasi kamar melalui halaman edit.');
        }

        $room->delete();
        $this->audit($request, $room, 'deleted');

        return redirect()->back()->with('success', 'Kamar / Villa telah dihapus.');
    }

    private function audit(Request $request, Room $room, string $action, array $changes = []): void
    {
        Log::info("room.{$action}", [
            'room_id' => $room->id,
            'user_id' => $request->user()?->id,
            'ip_address' => $request->ip(),
            'changes' => $changes,
        ]);
    }
}
