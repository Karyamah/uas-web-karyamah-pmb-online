<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow overflow-visible">
            <form action="{{ route('mahasiswas.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- NIM -->
                <div class="mb-4">
                    <label for="nim" class="block font-medium text-sm text-gray-700 dark:text-gray-300">NIM</label>
                    <input type="text" name="nim" id="nim" value="{{ old('nim') }}"
                           class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    @error('nim') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <!-- Nama -->
                <div class="mb-4">
                    <label for="nama" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Nama</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama') }}"
                           class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    @error('nama') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <!-- Angkatan -->
                <div class="mb-4">
                    <label for="angkatan" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Angkatan</label>
                    <input type="text" name="angkatan" id="angkatan" value="{{ old('angkatan') }}"
                           class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    @error('angkatan') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <!-- Prodi -->
                <div class="mb-4">
                    <label for="prodi_id" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Prodi</label>
                    <select name="prodi_id" id="prodi_id" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        <option value="">-- Pilih Prodi --</option>
                        @foreach($prodis as $prodi)
                            <option value="{{ $prodi->id }}" {{ old('prodi_id') == $prodi->id ? 'selected' : '' }}>
                                {{ $prodi->nama_prodi }}
                            </option>
                        @endforeach
                    </select>
                    @error('prodi_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <!-- Dosen -->
                <div class="mb-4">
                    <label for="dosen_id" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Dosen</label>
                    <select name="dosen_id" id="dosen_id" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                        <option value="">-- Pilih Dosen --</option>
                        @foreach($dosens as $dosen)
                            <option value="{{ $dosen->id }}" {{ old('dosen_id') == $dosen->id ? 'selected' : '' }}>
                                {{ $dosen->nama_dosen }}
                            </option>
                        @endforeach
                    </select>
                    @error('dosen_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <!-- Foto -->
                <div class="mb-4">
                    <label for="foto" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Foto</label>
                    <input type="file" name="foto" id="foto"
                           class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                    @error('foto') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <!-- Tombol Simpan & Batal -->
                <div class="flex justify-end mt-6">
                    <a href="{{ route('mahasiswas.index') }}"
                       class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 mr-2">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white border border-blue-700 rounded hover:bg-blue-700">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>