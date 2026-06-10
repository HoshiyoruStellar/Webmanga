@extends('backend.v_layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-white">{{ $judul }}</h1>
                <p class="mt-2 text-gray-400">Perbarui informasi user, role, foto profil, dan kata sandi.</p>
            </div>
            <a href="{{ route('backend.user.index') }}" class="inline-flex items-center rounded-2xl bg-gray-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-700">
                Kembali ke Daftar User
            </a>
        </div>

        <div class="overflow-hidden rounded-3xl border border-gray-700 bg-slate-950 shadow-lg shadow-black/20">
            <form action="{{ route('backend.user.update', $edit->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid gap-8 p-6 lg:grid-cols-[320px_1fr]">
                    <div class="space-y-5 rounded-3xl border border-gray-800 bg-slate-900 p-5">
                        <div class="space-y-3 text-center">
                            <div class="mx-auto h-28 w-28 overflow-hidden rounded-full border border-gray-700 bg-gray-800">
                                <img src="{{ $edit->foto ? asset('storage/img-user/' . $edit->foto) : asset('Backend/images/users/profile.png') }}" alt="Avatar {{ $edit->nama }}" class="h-full w-full object-cover" />
                            </div>
                            <div>
                                <p class="text-lg font-semibold text-white">Foto Profil</p>
                                <p class="text-sm text-gray-400">Unggah foto baru untuk mengganti yang lama.</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <label class="block text-sm font-medium text-gray-300">Unggah Foto</label>
                            <input type="file" name="foto" accept="image/*" class="w-full rounded-2xl border border-gray-700 bg-slate-950 px-4 py-3 text-sm text-gray-100 file:rounded-xl file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:text-white" />
                            @error('foto')
                                <p class="text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="space-y-6 rounded-3xl border border-gray-800 bg-slate-900 p-6">
                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-300">Nama</label>
                                <input type="text" name="nama" value="{{ old('nama', $edit->nama) }}" class="mt-2 w-full rounded-2xl border border-gray-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30" placeholder="Masukkan nama" required />
                                @error('nama')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-300">Email</label>
                                <input type="email" name="email" value="{{ old('email', $edit->email) }}" class="mt-2 w-full rounded-2xl border border-gray-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30" placeholder="Masukkan email" required />
                                @error('email')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-300">Role / Level</label>
                                <select name="role" class="mt-2 w-full rounded-2xl border border-gray-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30" required>
                                    <option value="0" {{ old('role', $edit->role) === '0' ? 'selected' : '' }}>Customer</option>
                                    <option value="1" {{ old('role', $edit->role) === '1' ? 'selected' : '' }}>Admin</option>
                                    <option value="2" {{ old('role', $edit->role) === '2' ? 'selected' : '' }}>Superadmin</option>
                                </select>
                                @error('role')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-300">Status</label>
                                <select name="status" class="mt-2 w-full rounded-2xl border border-gray-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30" required>
                                    <option value="1" {{ old('status', $edit->status) === '1' ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('status', $edit->status) === '0' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                                @error('status')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-300">HP</label>
                                <input type="text" name="hp" value="{{ old('hp', $edit->hp) }}" class="mt-2 w-full rounded-2xl border border-gray-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30" placeholder="Masukkan nomor HP" required />
                                @error('hp')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-300">Password Baru</label>
                                <input type="password" name="password" class="mt-2 w-full rounded-2xl border border-gray-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30" placeholder="Kosongkan jika tidak ingin ganti" autocomplete="new-password" />
                                @error('password')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="mt-2 w-full rounded-2xl border border-gray-700 bg-slate-950 px-4 py-3 text-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30" placeholder="Ulangi password baru" autocomplete="new-password" />
                            <p class="mt-2 text-sm text-gray-500">Kosongkan jika tidak ingin mengubah password.</p>
                        </div>

                        <div class="rounded-2xl border border-dashed border-gray-700 bg-slate-950 p-4 text-sm text-gray-400">
                            <p><strong>Catatan:</strong> Password hanya akan diubah jika Anda mengisi field ini. Foto lama akan diganti hanya jika Anda mengunggah foto baru.</p>
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                            <a href="{{ route('backend.user.index') }}" class="inline-flex items-center rounded-2xl border border-gray-700 bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Batal</a>
                            <button type="submit" class="inline-flex items-center rounded-2xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-500">Simpan Perubahan</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection