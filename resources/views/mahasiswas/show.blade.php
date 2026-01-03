<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detail Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow">
            <h3 class="text-lg font-semibold mb-4">Informasi Mahasiswa</h3>

            <div class="space-y-2">
                <p><strong>NIM:</strong> {{ $mahasiswa->nim }}</p>
                <p><strong>Nama:</strong> {{ $mahasiswa->nama }}</p>
                <p><strong>Angkatan:</strong> {{ $mahasiswa->angkatan }}</p>
                <p><strong>Prodi:</strong> {{ $mahasiswa->prodi->nama_prodi ?? '-' }}</p>
                <p><strong>Dosen:</strong> {{ $mahasiswa->dosen->nama_dosen ?? '-' }}</p>
            </div>

            @if($mahasiswa->foto)
                <div class="mt-4">
                    <strong>Foto:</strong><br>
                    <img src="{{ asset('storage/'.$mahasiswa->foto) }}" width="150" class="rounded shadow" alt="Foto {{ $mahasiswa->nama }}">
                </div>
            @endif

            <div class="flex justify-end mt-6">
                <a href="{{ route('mahasiswas.index') }}"
                   class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</x-app-layout>