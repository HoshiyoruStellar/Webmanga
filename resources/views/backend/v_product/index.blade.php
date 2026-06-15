@extends('backend.v_layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-white">Manajemen Menu</h1>
                <p class="mt-2 text-gray-400">Tambah, edit, dan hapus menu makanan/minuman restoran.</p>
            </div>
            <a href="{{ route('backend.product.create') }}" class="inline-flex items-center rounded-2xl bg-green-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-green-500">Tambah Menu</a>
        </div>

        @if(session('success'))
            <div class="rounded-3xl border border-green-500 bg-green-600/10 p-4 text-green-100">{{ session('success') }}</div>
        @endif

        @if($products->count())
            <div class="overflow-hidden rounded-3xl border border-gray-700 bg-slate-950 shadow-lg shadow-black/20">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-800 text-left text-sm text-gray-300">
                        <thead class="bg-slate-900 text-xs uppercase tracking-[0.12em] text-gray-400">
                            <tr>
                                <th class="px-4 py-4">#</th>
                                <th class="px-4 py-4">Menu</th>
                                <th class="px-4 py-4">Kategori</th>
                                <th class="px-4 py-4">Harga</th>
                                <th class="px-4 py-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800 bg-slate-950">
                            @foreach($products as $product)
                                <tr class="hover:bg-slate-900/80">
                                    <td class="px-4 py-4 font-semibold text-gray-200">{{ $product->id }}</td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $product->image ? asset('storage/img-product/' . $product->image) : asset('frontend/images/default-food.png') }}" alt="{{ $product->title }}" class="h-14 w-14 rounded-xl object-cover border border-gray-700" />
                                            <div>
                                                <p class="font-semibold text-white">{{ $product->title }}</p>
                                                <p class="text-xs text-gray-400 line-clamp-2">{{ Str::limit($product->description, 60) }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-gray-300">{{ $product->category ?? '-' }}</td>
                                    <td class="px-4 py-4 text-gray-300">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('backend.product.edit', $product) }}" class="inline-flex items-center rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-500">Edit</a>
                                            <form action="{{ route('backend.product.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center rounded-2xl bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-500">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">{{ $products->links() }}</div>
        @else
            <div class="rounded-3xl border border-dashed border-gray-700 bg-slate-950 p-12 text-center text-gray-400">Belum ada menu yang ditambahkan.</div>
        @endif
    </div>
@endsection
