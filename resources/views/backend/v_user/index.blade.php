@extends('backend.v_layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-white">Daftar User</h1>
                <p class="mt-2 text-gray-400">Kelola akun user dan level akses di sistem backend.</p>
            </div>
            <a href="{{ route('backend.user.create') }}" class="inline-flex items-center rounded-2xl bg-green-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-green-500">
                Tambah User
            </a>
        </div>

        @if(session('success'))
            <div class="rounded-3xl border border-green-500 bg-green-600/10 p-4 text-green-100">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="rounded-3xl border border-red-500 bg-red-600/10 p-4 text-red-100">
                {{ session('error') }}
            </div>
        @endif

        @if($users->count())
            <div class="overflow-hidden rounded-3xl border border-gray-700 bg-slate-950 shadow-lg shadow-black/20">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-800 text-left text-sm text-gray-300">
                        <thead class="bg-slate-900 text-xs uppercase tracking-[0.12em] text-gray-400">
                            <tr>
                                <th class="px-4 py-4">#</th>
                                <th class="px-4 py-4">User</th>
                                <th class="px-4 py-4">Role</th>
                                <th class="px-4 py-4">Status</th>
                                <th class="px-4 py-4">Telepon</th>
                                <th class="px-4 py-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800 bg-slate-950">
                            @foreach($users as $user)
                                <tr class="hover:bg-slate-900/80">
                                    <td class="px-4 py-4 font-semibold text-gray-200">{{ $user->id }}</td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-12 w-12 overflow-hidden rounded-full border border-gray-700 bg-gray-800">
                                                <img src="{{ $user->foto ? asset('storage/img-user/' . $user->foto) : asset('Backend/images/users/profile.png') }}" alt="{{ $user->nama }}" class="h-full w-full object-cover" />
                                            </div>
                                            <div>
                                                <p class="font-semibold text-white">{{ $user->nama }}</p>
                                                <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-gray-300">{{ $user->role === '1' ? 'Admin' : ($user->role === '2' ? 'Superadmin' : 'Customer') }}</td>
                                    <td class="px-4 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $user->status == 1 ? 'bg-emerald-500/10 text-emerald-200' : 'bg-red-500/10 text-red-200' }}">
                                            {{ $user->status == 1 ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-gray-300">{{ $user->hp }}</td>
                                    <td class="px-4 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('backend.user.edit', $user) }}" class="inline-flex items-center rounded-2xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-500">Edit</a>
                                            @if(auth()->id() !== $user->id)
                                                <form action="{{ route('backend.user.destroy', $user) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center rounded-2xl bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-500">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $users->links() }}
            </div>
        @else
            <div class="rounded-3xl border border-dashed border-gray-700 bg-slate-950 p-12 text-center text-gray-400">
                Tidak ada user yang ditemukan.
            </div>
        @endif
    </div>
@endsection
