@php($isEditing = isset($room) && $room)
<form method="POST" enctype="multipart/form-data" action="{{ $isEditing ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}" class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:grid-cols-2">
    @csrf
    @if($isEditing) @method('PUT') @endif
    <div class="md:col-span-2"><h2 class="font-semibold">{{ $isEditing ? 'Ubah informasi kamar' : 'Tambah kamar baru' }}</h2><p class="mt-1 text-xs text-slate-500">Harga dan informasi yang disimpan langsung digunakan pada website publik.</p></div>
    <label class="text-sm font-medium">Nama kamar<input class="field mt-1.5" name="name" value="{{ old('name', $room->name ?? '') }}" maxlength="120" required></label>
    <label class="text-sm font-medium">Kapasitas tamu<input class="field mt-1.5" type="number" name="capacity" min="1" max="20" value="{{ old('capacity', $room->capacity ?? 2) }}" required></label>
    <label class="text-sm font-medium">Harga per malam (Rp)<input class="field mt-1.5" type="number" name="price_per_night" min="0" step="0.01" value="{{ old('price_per_night', $room->price_per_night ?? '') }}" required></label>
    <label class="text-sm font-medium">Jumlah unit<input class="field mt-1.5" type="number" name="quantity" min="1" max="65535" value="{{ old('quantity', $room->quantity ?? 1) }}" required></label>
    <label class="text-sm font-medium md:col-span-2">Deskripsi<textarea class="field mt-1.5" name="description" rows="3" maxlength="2000" required>{{ old('description', $room->description ?? '') }}</textarea></label>
    @if($isEditing && $room->image_url)
        <div class="md:col-span-2"><p class="mb-2 text-xs text-slate-500">Foto saat ini</p><img src="{{ \Illuminate\Support\Str::startsWith($room->image_url, ['http://', 'https://']) ? $room->image_url : \Illuminate\Support\Facades\Storage::disk('public')->url($room->image_url) }}" alt="{{ $room->name }}" class="h-32 w-48 rounded-lg object-cover"></div>
    @endif
    <label class="text-sm font-medium">Unggah foto (JPG, PNG, WEBP · maks 5 MB)<input class="field mt-1.5" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"></label>
    <label class="text-sm font-medium">Atau URL foto eksternal (opsional)<input class="field mt-1.5" type="url" name="image_url" maxlength="500" placeholder="https://..." value="{{ old('image_url') }}"></label>
    <label class="flex items-center gap-2 text-sm md:col-span-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $room->is_active ?? true))> Aktif dan tampil di website</label>
    <div class="flex flex-wrap gap-2 md:col-span-2">
        <button class="rounded-lg bg-amber-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-900">{{ $isEditing ? 'Simpan perubahan' : 'Tambah kamar' }}</button>
        @if($isEditing)<a href="{{ route('admin.rooms') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm hover:bg-slate-50">Batal</a>@endif
    </div>
</form>
