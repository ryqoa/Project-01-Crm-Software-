<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class RoomController extends Controller
{
    public function index(): View
    {
        return view('admin.rooms.index', [
            'rooms' => Room::latest()->paginate(10),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedRoom($request);
        $data['image_url'] = $this->saveImage($request, $data['image_url'] ?? null);
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');

        Room::create($data);

        return redirect()->route('admin.rooms')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room): View
    {
        return view('admin.rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $data = $this->validatedRoom($request);
        unset($data['image']);
        $previousImage = $room->image_url;

        if ($request->hasFile('image')) {
            $data['image_url'] = $this->saveImage($request, null);
        } elseif ($request->filled('image_url')) {
            $data['image_url'] = $request->input('image_url');
        }

        $data['is_active'] = $request->boolean('is_active');
        $room->update($data);
        if (array_key_exists('image_url', $data) && $data['image_url'] !== $previousImage) {
            $this->deleteStoredImage($previousImage);
        }

        return redirect()->route('admin.rooms')->with('success', 'Informasi kamar berhasil diperbarui.');
    }

    public function toggleStatus(Room $room): RedirectResponse
    {
        $room->update(['is_active' => ! $room->is_active]);

        return back()->with('success', 'Status kamar berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        if ($room->reservations()->exists()) {
            throw ValidationException::withMessages([
                'room' => 'Kamar memiliki riwayat reservasi dan tidak dapat dihapus. Nonaktifkan kamar sebagai gantinya.',
            ]);
        }

        $image = $room->image_url;
        $room->delete();
        $this->deleteStoredImage($image);

        return redirect()->route('admin.rooms')->with('success', 'Kamar berhasil dihapus.');
    }

    private function validatedRoom(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:2000'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'price_per_night' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'quantity' => ['required', 'integer', 'min:1', 'max:65535'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    private function saveImage(Request $request, ?string $imageUrl): ?string
    {
        if (! $request->hasFile('image')) {
            return $imageUrl;
        }

        # Uploaded room images are stored on Laravel's public disk for website delivery.
        $path = $request->file('image')->store('rooms', 'public');

        if (! $path) {
            throw new RuntimeException('Gambar kamar gagal disimpan ke storage.');
        }

        return $path;
    }

    private function deleteStoredImage(?string $imageUrl): void
    {
        if ($imageUrl && ! filter_var($imageUrl, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($imageUrl);
        }
    }
}
