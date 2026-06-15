@extends('backend.v_layouts.app')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Edit Menu</h1>
            <p class="mt-2 text-gray-400">Perbarui data menu makanan/minuman restoran.</p>
        </div>
        <a href="{{ route('backend.product.index') }}" class="inline-flex items-center rounded-2xl bg-gray-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-700">Kembali</a>
    </div>

    @if($errors->any())
        <div class="mb-4 rounded-3xl border border-red-500 bg-red-600/10 p-4 text-red-100">
            <ul class="list-disc list-inside">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="rounded-3xl border border-gray-700 bg-slate-950 p-6 shadow-lg shadow-black/20">
        <form action="{{ route('backend.product.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-300">Nama Menu</label>
                    <input type="text" name="title" value="{{ old('title', $product->title) }}" class="mt-2 w-full rounded-2xl border border-gray-700 bg-slate-900 px-4 py-3 text-white" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">Kategori</label>
                    <input type="text" name="category" value="{{ old('category', $product->category) }}" class="mt-2 w-full rounded-2xl border border-gray-700 bg-slate-900 px-4 py-3 text-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">Harga</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" class="mt-2 w-full rounded-2xl border border-gray-700 bg-slate-900 px-4 py-3 text-white" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">Gambar Menu</label>
                    <input type="file" name="image" class="mt-2 w-full rounded-2xl border border-gray-700 bg-slate-900 px-4 py-3 text-white file:rounded-xl file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:text-white" accept="image/*">
                    @if($product->image)
                        <img src="{{ asset('storage/img-product/' . $product->image) }}" alt="{{ $product->title }}" class="mt-3 h-20 w-20 rounded-xl object-cover border border-gray-700">
                    @endif
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-300">Deskripsi</label>
                    <textarea name="description" rows="4" class="mt-2 w-full rounded-2xl border border-gray-700 bg-slate-900 px-4 py-3 text-white" required>{{ old('description', $product->description) }}</textarea>
                </div>
            </div>
            <div class="mt-6 text-right">
                <button type="submit" class="inline-flex items-center rounded-2xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-500">Update Menu</button>
            </div>
        </form>
    </div>
@endsection
