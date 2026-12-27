@php($isEditing = isset($promotion) && $promotion)
<form method="POST" action="{{ $isEditing ? route('admin.promotions.update', $promotion) : route('admin.promotions.store') }}" class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:grid-cols-2">
    @csrf
    @if($isEditing) @method('PUT') @endif
    <div class="md:col-span-2"><h2 class="font-semibold">{{ $isEditing ? 'Ubah promo' : 'Tambah promo baru' }}</h2><p class="mt-1 text-xs text-slate-500">Promo ditampilkan pada website publik hanya saat status aktif dan masih dalam periode tanggalnya.</p></div>
    <label class="text-sm font-medium">Nama promo<input class="field mt-1.5" name="title" value="{{ old('title', $promotion->title ?? '') }}" maxlength="150" required></label>
    <label class="text-sm font-medium">Diskon (%)<input class="field mt-1.5" type="number" name="discount_percent" min="0" max="100" value="{{ old('discount_percent', $promotion->discount_percent ?? 0) }}" required></label>
    <label class="text-sm font-medium">Tanggal mulai<input class="field mt-1.5" type="date" name="start_date" value="{{ old('start_date', isset($promotion) ? $promotion->start_date->format('Y-m-d') : '') }}" required></label>
    <label class="text-sm font-medium">Tanggal berakhir<input class="field mt-1.5" type="date" name="end_date" value="{{ old('end_date', isset($promotion) ? $promotion->end_date->format('Y-m-d') : '') }}" required></label>
    <label class="text-sm font-medium md:col-span-2">Deskripsi<textarea class="field mt-1.5" name="description" rows="3" maxlength="2000" required>{{ old('description', $promotion->description ?? '') }}</textarea></label>
    <label class="flex items-center gap-2 text-sm md:col-span-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $promotion->is_active ?? true))> Aktif</label>
    <div class="flex flex-wrap gap-2 md:col-span-2">
        <button class="rounded-lg bg-amber-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-900">{{ $isEditing ? 'Simpan perubahan' : 'Tambah promo' }}</button>
        @if($isEditing)<a href="{{ route('admin.promotions') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm hover:bg-slate-50">Batal</a>@endif
    </div>
</form>
