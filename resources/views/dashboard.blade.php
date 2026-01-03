<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="p-2 rounded-lg" style="background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);">
                <span class="text-2xl">🎓</span>
            </div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                Dashboard Mahasiswa
            </h2>
        </div>
    </x-slot>

    <div class="py-8" style="background: linear-gradient(135deg, #EFF6FF 0%, #EEF2FF 50%, #FAF5FF 100%); min-height: calc(100vh - 64px);">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Welcome Banner -->
            <div class="rounded-2xl shadow-xl p-8 text-white relative overflow-hidden" style="background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 50%, #EC4899 100%);">
                <div class="relative z-10">
                    <h1 class="text-3xl font-bold mb-2">Selamat Datang! 👋</h1>
                    <p class="text-white/90 text-lg">Kelola data mahasiswa dengan mudah dan efisien</p>
                </div>
                <div class="absolute top-0 right-0 opacity-10 text-white" style="font-size: 200px; line-height: 1;">📚</div>
            </div>

            <!-- Stat Box -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Mahasiswa -->
                <div class="rounded-2xl shadow-xl p-8 text-center transform hover:scale-105 transition-all duration-300" style="background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg" style="background: rgba(255, 255, 255, 0.25);">
                        <span class="text-4xl">👨‍🎓</span>
                    </div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-white mb-2" style="opacity: 0.9;">Total Mahasiswa</h3>
                    <p class="text-5xl font-bold text-white mb-1"></p>
                    <p class="text-white/80 text-sm">Mahasiswa Aktif</p>
                </div>

                <!-- Total Dosen -->
                <div class="rounded-2xl shadow-xl p-8 text-center transform hover:scale-105 transition-all duration-300" style="background: linear-gradient(135deg, #0EA5E9 0%, #06B6D4 100%);">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg" style="background: rgba(255, 255, 255, 0.25);">
                        <span class="text-4xl">👩‍🏫</span>
                    </div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-white mb-2" style="opacity: 0.9;">Total Dosen</h3>
                    <p class="text-5xl font-bold text-white mb-1"></p>
                    <p class="text-white/80 text-sm">Dosen Pembimbing</p>
                </div>

                <!-- Total Prodi -->
                <div class="rounded-2xl shadow-xl p-8 text-center transform hover:scale-105 transition-all duration-300" style="background: linear-gradient(135deg, #10B981 0%, #14B8A6 100%);">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg" style="background: rgba(255, 255, 255, 0.25);">
                        <span class="text-4xl">🏫</span>
                    </div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-white mb-2" style="opacity: 0.9;">Total Prodi</h3>
                    <p class="text-5xl font-bold text-white mb-1"></p>
                    <p class="text-white/80 text-sm">Program Studi</p>
                </div>
            </div>

            <!-- Grafik Chart.js -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Grafik Angkatan -->
                <div class="bg-white rounded-2xl shadow-xl p-8 hover:shadow-2xl transition-all duration-300 border border-slate-100">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b-2 border-indigo-100">
                        <div class="p-2 rounded-lg" style="background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);">
                            <span class="text-2xl">📊</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">Grafik Angkatan</h3>
                            <p class="text-sm text-slate-500">Distribusi mahasiswa per tahun</p>
                        </div>
                    </div>
                    <div style="height: 280px;">
                        <canvas id="chartAngkatan"></canvas>
                    </div>
                </div>

                <!-- Grafik Prodi -->
                <div class="bg-white rounded-2xl shadow-xl p-8 hover:shadow-2xl transition-all duration-300 border border-slate-100">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b-2 border-blue-100">
                        <div class="p-2 rounded-lg" style="background: linear-gradient(135deg, #0EA5E9 0%, #06B6D4 100%);">
                            <span class="text-2xl">📈</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">Grafik Prodi</h3>
                            <p class="text-sm text-slate-500">Distribusi mahasiswa per program studi</p>
                        </div>
                    </div>
                    <div style="height: 280px;">
                        <canvas id="chartProdi"></canvas>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-xl p-8 border border-slate-100">
                <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                    <span>⚡</span> Quick Actions
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('mahasiswas.index') }}"
                       class="p-6 rounded-xl text-center font-semibold shadow-md hover:shadow-xl transition-all duration-300 transform hover:scale-105 text-white"
                       style="background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);">
                        <div class="text-3xl mb-2">👥</div>
                        Kelola Mahasiswa
                    </a>
                    <a href="#"
                       class="p-6 rounded-xl text-center font-semibold shadow-md hover:shadow-xl transition-all duration-300 transform hover:scale-105 text-white"
                       style="background: linear-gradient(135deg, #0EA5E9 0%, #06B6D4 100%);">
                        <div class="text-3xl mb-2">📊</div>
                        Lihat Statistik
                    </a>
                    <a href="#"
                       class="p-6 rounded-xl text-center font-semibold shadow-md hover:shadow-xl transition-all duration-300 transform hover:scale-105 text-white"
                       style="background: linear-gradient(135deg, #10B981 0%, #14B8A6 100%);">
                        <div class="text-3xl mb-2">📝</div>
                        Tambah Data
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- Script Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Grafik Angkatan - Bar Chart Premium
        new Chart(document.getElementById('chartAngkatan'), {
            type: 'bar',
            data: {
                labels: ['2024', '2025', '2026'],
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: [38, 45, 30],
                    backgroundColor: 'rgba(99, 102, 241, 0.8)',
                    borderColor: 'rgba(99, 102, 241, 1)',
                    borderWidth: 2,
                    borderRadius: 10,
                    hoverBackgroundColor: 'rgba(139, 92, 246, 0.9)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(30, 41, 59, 0.95)',
                        padding: 12,
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: '#6366F1',
                        borderWidth: 1,
                        cornerRadius: 8,
                        displayColors: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#64748B',
                            font: { size: 12 }
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.1)',
                            drawBorder: false
                        }
                    },
                    x: {
                        ticks: {
                            color: '#64748B',
                            font: { size: 13, weight: '600' }
                        },
                        grid: { display: false }
                    }
                }
            }
        });

        // Grafik Prodi - Doughnut Premium
        new Chart(document.getElementById('chartProdi'), {
            type: 'doughnut',
            data: {
                labels: ['Teknik Informatika', 'Sistem Informasi', 'Manajemen Informatika'],
                datasets: [{
                    data: [60, 40, 20],
                    backgroundColor: [
                        '#6366F1',
                        '#0EA5E9',
                        '#10B981'
                    ],
                    borderWidth: 4,
                    borderColor: '#ffffff',
                    hoverOffset: 10,
                    hoverBorderWidth: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#475569',
                            font: { size: 13, weight: '600' },
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(30, 41, 59, 0.95)',
                        padding: 12,
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: '#6366F1',
                        borderWidth: 1,
                        cornerRadius: 8
                    }
                }
            }
        });
    </script>
</x-app-layout>