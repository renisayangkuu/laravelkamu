@extends('layouts.app')

@section('title', 'Edit Inventaris')

@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Edit Item</h2>

    <form action="{{ route('inventory.update', $inventory) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Nama Item *</label>
            <input type="text" name="name" value="{{ old('name', $inventory->name) }}" class="w-full border rounded px-3 py-2 @error('name') border-red-500 @enderror" required>
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Kategori *</label>
            <input type="text" name="category" value="{{ old('category', $inventory->category) }}" class="w-full border rounded px-3 py-2 @error('category') border-red-500 @enderror" required>
            @error('category')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Jumlah *</label>
            <input type="number" name="quantity" value="{{ old('quantity', $inventory->quantity) }}" class="w-full border rounded px-3 py-2 @error('quantity') border-red-500 @enderror" required>
            @error('quantity')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Lokasi *</label>
            <input type="text" name="location" value="{{ old('location', $inventory->location) }}" class="w-full border rounded px-3 py-2 @error('location') border-red-500 @enderror" required>
            @error('location')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Tanggal Pembelian</label>
            <input type="date" name="purchase_date" value="{{ old('purchase_date', $inventory->purchase_date?->format('Y-m-d')) }}" class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Harga (Rp)</label>
            <input type="number" name="price" value="{{ old('price', $inventory->price) }}" class="w-full border rounded px-3 py-2" step="0.01">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Catatan</label>
            <textarea name="notes" rows="3" class="w-full border rounded px-3 py-2">{{ old('notes', $inventory->notes) }}</textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Update</button>
            <a href="{{ route('inventory.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400">Batal</a>
        </div>
    </form>
</div>
@endsection
