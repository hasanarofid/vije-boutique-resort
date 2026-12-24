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
use Illuminate\Validation\ValidationException;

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
            'uploadLimits' => $this->uploadLimits(),
        ]);
    }

    public function edit(Room $room)
    {
        return Inertia::render('Admin/Rooms/CreateEdit', [
            'room' => $room,
            'featuredPosition' => $room->featuredPosition(),
            'uploadLimits' => $this->uploadLimits(),
        ]);
    }

    private function uploadLimits(): array
    {
        return [
            'file' => min(4096 * 1024, ini_parse_quantity(ini_get('upload_max_filesize'))),
            'total' => ini_parse_quantity(ini_get('post_max_size')),
            'count' => (int) ini_get('max_file_uploads'),
        ];
    }

    public function store(Request $request)
    {
        $validated = $this->roomData($request);

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(4);

        $room = Room::create($validated);
        $this->audit($request, $room, 'created', $validated);

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar / Villa berhasil ditambahkan!');
    }

    public function update(Request $request, Room $room)
    {
        $validated = $this->roomData($request, $room);
        $previousImage = $room->image_url;

        $room->update($validated);
        $this->audit($request, $room, 'updated', $room->getChanges());

        if ($request->hasFile('image_file') && preg_match('~^/storage/rooms/[a-f0-9-]{36}\.webp$~D', (string) $previousImage)
            && !in_array($previousImage, $room->gallery ?? [], true)) {
            Storage::disk('public')->delete(substr($previousImage, strlen('/storage/')));
        }

        return redirect()->route('admin.rooms.index')->with('success', 'Detail Kamar berhasil diperbarui!');
    }

    private function roomData(Request $request, ?Room $room = null): array
    {
        $data = $this->validateRoom($request, $room);
        $files = $data['gallery_files'] ?? [];
        $order = $data['gallery_order'] ?? [];
        $existing = array_diff($room?->photos() ?? [], [$room?->image_url]);
        $uploads = array_map(fn ($index) => "upload:{$index}", array_keys($files));
        if (array_diff($order, $existing, $uploads) || array_diff($uploads, $order)) {
            throw ValidationException::withMessages(['gallery_order' => 'Urutan foto tidak valid. Muat ulang halaman dan coba lagi.']);
        }
        if (array_key_exists('amenities', $data)) {
            $data['amenities'] = array_values(array_unique($data['amenities'] ?? []));
        }
        $optimizer = app(ImageOptimizer::class);
        $stored = [];
        try {
            foreach ($files as $index => $file) {
                $stored["upload:{$index}"] = $optimizer->store($file, 'rooms', "gallery_files.{$index}");
            }
            if ($request->hasFile('image_file')) {
                $stored['cover'] = $optimizer->store($request->file('image_file'), 'rooms', 'image_file');
                $data['image_url'] = '/storage/' . $stored['cover'];
            }
        } catch (ValidationException $error) {
            Storage::disk('public')->delete(array_values($stored));
            throw $error;
        }
        if (array_key_exists('gallery_order', $data)) {
            $data['gallery'] = array_map(fn ($key) => isset($stored[$key]) ? '/storage/' . $stored[$key] : $key, $order);
        } elseif ($request->hasFile('image_file') && $room) {
            $data['gallery'] = array_values($existing);
        }
        unset($data['image_file'], $data['gallery_files'], $data['gallery_order']);

        return $data;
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
            'gallery_order' => 'nullable|array|max:20',
            'gallery_order.*' => 'required|string|distinct:strict|max:500',
            'gallery_files' => 'nullable|array|max:20',
            'gallery_files.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'amenities' => 'nullable|array|max:40',
            'amenities.*' => 'required|string|max:120',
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
