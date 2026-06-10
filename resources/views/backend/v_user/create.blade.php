@extends('backend.v_layouts.app')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold">Tambah User</h1>
            <p class="text-gray-400 mt-2">Buat akun baru untuk admin atau customer.</p>
        </div>
        <a href="{{ route('backend.user.index') }}" class="inline-block bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded-lg shadow">Kembali</a>
    </div>

    @if($errors->any())
        <div class="mb-4 rounded-lg bg-red-600/10 border border-red-500 text-red-100 p-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-xl bg-card p-6 shadow-inner">
        <form action="{{ route('backend.user.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="grid gap-4 lg:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-300">Nama</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" class="mt-2 w-full rounded-lg border border-gray-600 bg-black px-4 py-2 text-gray-100" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="mt-2 w-full rounded-lg border border-gray-600 bg-black px-4 py-2 text-gray-100" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">Nomor HP</label>
                    <input type="text" name="hp" value="{{ old('hp') }}" class="mt-2 w-full rounded-lg border border-gray-600 bg-black px-4 py-2 text-gray-100" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">Role</label>
                    <select name="role" class="mt-2 w-full rounded-lg border border-gray-600 bg-black px-4 py-2 text-gray-100" required>
                        <option value="0" {{ old('role') === '0' ? 'selected' : '' }}>Customer</option>
                        <option value="1" {{ old('role') === '1' ? 'selected' : '' }}>Admin</option>
                        <option value="2" {{ old('role') === '2' ? 'selected' : '' }}>Superadmin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">Status</label>
                    <select name="status" class="mt-2 w-full rounded-lg border border-gray-600 bg-black px-4 py-2 text-gray-100" required>
                        <option value="1" {{ old('status') === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">Foto Profil</label>
                    <input type="file" name="foto" class="mt-2 w-full rounded-lg border border-gray-600 bg-black px-4 py-2 text-gray-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">Password</label>
                    <input type="password" name="password" class="mt-2 w-full rounded-lg border border-gray-600 bg-black px-4 py-2 text-gray-100" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="mt-2 w-full rounded-lg border border-gray-600 bg-black px-4 py-2 text-gray-100" required>
                </div>
            </div>

            <div class="mt-6 text-right">
                <button type="submit" class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">Simpan User</button>
            </div>
        </form>
    </div>
@endsection
