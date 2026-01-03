<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="p-2 rounded-lg" style="background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);">
                <span class="text-2xl">📚</span>
            </div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                Data Mahasiswa
            </h2>
        </div>
    </x-slot>

    <div class="py-8" style="background: linear-gradient(135deg, #EFF6FF 0%, #EEF2FF 50%, #FAF5FF 100%); min-height: calc(100vh - 64px);">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Success Alert -->
            @if(session('success'))
                <div class="mb-6 rounded-xl shadow-lg p-5 text-white animate-fade-in" style="background: linear-gradient(135deg, #10B981 0%, #14B8A6 100%);">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">✅</span>
                        <span class="font-semibold">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Action Buttons Section -->
            <div class="bg-white rounded-2xl shadow-xl p-6 mb-6 border border-slate-100">
                <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <span>⚡</span> Quick Actions
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                    <!-- Tambah Mahasiswa -->
                    <a href="{{ route('mahasiswas.create') }}"
                       class="px-5 py-4 rounded-xl text-white font-bold shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 inline-flex items-center justify-center gap-2"
                       style="background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);">
                        <span class="text-xl">➕</span> Tambah Mahasiswa
                    </a>

                    <!-- Export Excel -->
                    <a href="{{ route('mahasiswas.exportExcel') }}"
                       class="px-5 py-4 rounded-xl text-white font-bold shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 inline-flex items-center justify-center gap-2"
                       style="background: linear-gradient(135deg, #10B981 0%, #14B8A6 100%);">
                        <span class="text-xl">📊</span> Export Excel
                    </a>

                    <!-- Export PDF -->
                    <a href="{{ route('mahasiswas.exportPdf') }}"
                       class="px-5 py-4 rounded-xl text-white font-bold shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 inline-flex items-center justify-center gap-2"
                       style="background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);">
                        <span class="text-xl">📄</span> Export PDF
                    </a>
                </div>

                <!-- Import Excel -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-4 border-2 border-dashed border-indigo-200">
                    <form action="{{ route('mahasiswas.importExcel') }}" method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row items-center gap-3">
                        @csrf
                        <label class="flex-1 w-full">
                            <div class="flex items-center gap-2 text-slate-700 font-semibold mb-2">
                                <span>📥</span> Import Data Excel
                            </div>
                            <input type="file" name="file" 
                                   class="w-full border-2 border-indigo-200 px-4 py-3 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all bg-white" 
                                   required>
                        </label>
                        <button type="submit"
                                class="px-6 py-3 rounded-xl text-white font-bold shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 inline-flex items-center gap-2 whitespace-nowrap"
                                style="background: linear-gradient(135deg, #0EA5E9 0%, #06B6D4 100%);">
                            <span class="text-xl">⬆️</span> Upload File
                        </button>
                    </form>
                </div>
            </div>

            <!-- Table Section -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-100">
                <div class="p-6 border-b border-slate-100" style="background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);">
                    <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                        <span>📋</span> Daftar Mahasiswa
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">Total: {{ $mahasiswas->total() }} mahasiswa</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr style="background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);">
                                <th class="px-6 py-4 text-left text-sm font-bold text-white uppercase tracking-wider">NIM</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-white uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-white uppercase tracking-wider">Angkatan</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-white uppercase tracking-wider">Prodi</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-white uppercase tracking-wider">Dosen</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-white uppercase tracking-wider">Foto</th>
                                <th class="px-6 py-4 text-center text-sm font-bold text-white uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($mahasiswas as $m)
                                <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="font-mono text-sm font-semibold text-indigo-600">{{ $m->nim }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="font-semibold text-slate-800">{{ $m->nama }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold text-white" style="background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);">
                                            {{ $m->angkatan }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-sm text-slate-600">{{ $m->prodi->nama_prodi ?? '-' }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-sm text-slate-600">{{ $m->dosen->nama ?? '-' }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($m->foto)
                                            <img src="{{ asset('storage/'.$m->foto) }}" 
                                                 class="w-16 h-16 rounded-xl object-cover shadow-md border-2 border-white hover:scale-110 transition-transform duration-300"
                                                 alt="Foto {{ $m->nama }}">
                                        @else
                                            <div class="w-16 h-16 rounded-xl flex items-center justify-center text-2xl" style="background: linear-gradient(135deg, #E2E8F0 0%, #CBD5E1 100%);">
                                                👤
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <!-- Detail -->
                                            <a href="{{ route('mahasiswas.show', $m->id) }}"
                                               class="px-3 py-2 rounded-lg text-white font-bold shadow-md hover:shadow-lg hover:scale-105 transition-all duration-200 inline-flex items-center gap-1 text-xs"
                                               style="background: linear-gradient(135deg, #0EA5E9 0%, #06B6D4 100%);"
                                               title="Detail">
                                                🔍
                                            </a>
                                            <!-- Edit -->
                                            <a href="{{ route('mahasiswas.edit', $m->id) }}"
                                               class="px-3 py-2 rounded-lg text-white font-bold shadow-md hover:shadow-lg hover:scale-105 transition-all duration-200 inline-flex items-center gap-1 text-xs"
                                               style="background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);"
                                               title="Edit">
                                                ✏️
                                            </a>
                                            <!-- Hapus -->
                                            <form action="{{ route('mahasiswas.destroy', $m->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-2 rounded-lg text-white font-bold shadow-md hover:shadow-lg hover:scale-105 transition-all duration-200 inline-flex items-center gap-1 text-xs"
                                                        style="background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);"
                                                        onclick="return confirm('Yakin hapus data ini?')"
                                                        title="Hapus">
                                                    🗑️
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <div class="text-6xl opacity-30">📭</div>
                                            <p class="text-slate-500 font-semibold">Belum ada data mahasiswa</p>
                                            <a href="{{ route('mahasiswas.create') }}" 
                                               class="mt-2 px-5 py-2 rounded-lg text-white font-bold shadow-md hover:shadow-lg hover:scale-105 transition-all"
                                               style="background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);">
                                                ➕ Tambah Mahasiswa Pertama
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-slate-100" style="background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);">
                    {{ $mahasiswas->links() }}
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-in {
            animation: fade-in 0.5s ease-out;
        }
    </style>
</x-app-layout>