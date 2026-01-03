<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow">
            <form method="POST" action="{{ route('mahasiswas.update', $mahasiswa->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- NIM -->
                <div class="mb-4">
                    <label for="nim" class="block font-medium text-sm text-gray-700 dark:text-gray-300">NIM</label>
                    <input type="text" name="nim" id="nim" value="{{ old('nim', $mahasiswa->nim) }}"
                           class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    @error('nim') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <!-- Nama -->
                <div class="mb-4">
                    <label for="nama" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Nama</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $mahasiswa->nama) }}"
                           class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    @error('nama') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <!-- Angkatan -->
                <div class="mb-4">
                    <label for="angkatan" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Angkatan</label>
                    <input type="text" name="angkatan" id="angkatan" value="{{ old('angkatan', $mahasiswa->angkatan) }}"
                           class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    @error('angkatan') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <!-- Prodi -->
                <div class="mb-4">
                    <label for="prodi_id" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Prodi</label>
                    <select name="prodi_id" id="prodi_id" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        @foreach($prodis as $p)
                            <option value="{{ $p->id }}" {{ $mahasiswa->prodi_id == $p->id ? 'selected' : '' }}>
                                {{ $p->nama_prodi }}
                            </option>
                        @endforeach
                    </select>
                    @error('prodi_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <!-- Dosen -->
                <div class="mb-4">
                    <label for="dosen_id" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Dosen Pembimbing</label>
                    <select name="dosen_id" id="dosen_id" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        @foreach($dosens as $d)
                            <option value="{{ $d->id }}" {{ $mahasiswa->dosen_id == $d->id ? 'selected' : '' }}>
                                {{ $d->nama_dosen }}
                            </option>
                        @endforeach
                    </select>
                    @error('dosen_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <!-- Foto -->
                <div class="mb-4">
                    <label for="foto" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Foto</label>
                    @if($mahasiswa->foto)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$mahasiswa->foto) }}" width="100" class="rounded" alt="Foto {{ $mahasiswa->nama }}">
                        </div>
                    @endif
                    <input type="file" name="foto" id="foto"
                           class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    @error('foto') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <!-- Tombol Update & Batal -->
                <div class="flex justify-end mt-6">
                    <a href="{{ route('mahasiswas.index') }}"
                       class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 mr-2">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white border border-blue-700 rounded hover:bg-blue-700">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>