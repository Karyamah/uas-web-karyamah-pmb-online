<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            📊 Statistik Mahasiswa
        </h2>
    </x-slot>

    <div class="py-6 px-6 space-y-8" style="background: linear-gradient(135deg, #EFF6FF 0%, #EEF2FF 50%, #FAF5FF 100%); min-height: 100vh;">
        <!-- Tombol Export -->
        <div class="flex gap-4">
            <button onclick="exportChartsToPdf()"  
                class="px-6 py-3 rounded-lg shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 font-medium text-white"
                style="background: linear-gradient(135deg, #3B82F6 0%, #1D4ED8 100%);">
                📑 Export Semua Grafik ke PDF
            </button>
            <a href="{{ route('mahasiswas.exportStatistikPdf') }}"
                class="px-6 py-3 rounded-lg shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 font-medium text-white"
                style="background: linear-gradient(135deg, #10B981 0%, #059669 100%);">
                🧾 Export Statistik ke PDF
            </a>
        </div>

        <!-- Stat Box -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            <!-- Total Mahasiswa -->
            <div class="rounded-2xl shadow-xl p-8 text-center transform hover:scale-105 transition-all duration-300" style="background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);">
                <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4" style="background: rgba(255, 255, 255, 0.2);">
                    <span class="text-3xl">👨‍🎓</span>
                </div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-white" style="opacity: 0.9;">Total Mahasiswa</h3>
                <p class="text-4xl font-bold mt-3 text-white">{{ $angkatanStat->sum('total') }}</p>
            </div>

            <!-- Jumlah Prodi -->
            <div class="rounded-2xl shadow-xl p-8 text-center transform hover:scale-105 transition-all duration-300" style="background: linear-gradient(135deg, #0EA5E9 0%, #06B6D4 100%);">
                <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4" style="background: rgba(255, 255, 255, 0.2);">
                    <span class="text-3xl">📚</span>
                </div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-white" style="opacity: 0.9;">Jumlah Prodi</h3>
                <p class="text-4xl font-bold mt-3 text-white">{{ $prodiStat->count() }}</p>
            </div>

            <!-- Jumlah Dosen -->
            <div class="rounded-2xl shadow-xl p-8 text-center transform hover:scale-105 transition-all duration-300" style="background: linear-gradient(135deg, #10B981 0%, #14B8A6 100%);">
                <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4" style="background: rgba(255, 255, 255, 0.2);">
                    <span class="text-3xl">👨‍🏫</span>
                </div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-white" style="opacity: 0.9;">Jumlah Dosen</h3>
                <p class="text-4xl font-bold mt-3 text-white">{{ $dosenStat->count() }}</p>
            </div>
        </div>

        <!-- Grid Grafik -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-6">
            <!-- Angkatan -->
            <div class="bg-white rounded-2xl shadow-xl p-8 hover:shadow-2xl transition-all duration-300 border border-slate-100">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b-2 border-indigo-100">
                    <div class="bg-indigo-100 p-2 rounded-lg">
                        <span class="text-2xl">📅</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">Mahasiswa per Angkatan</h3>
                </div>
                <div class="h-72">
                    <canvas id="chartAngkatan"></canvas>
                </div>
            </div>

            <!-- Prodi -->
            <div class="bg-white rounded-2xl shadow-xl p-8 hover:shadow-2xl transition-all duration-300 border border-slate-100">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b-2 border-blue-100">
                    <div class="bg-blue-100 p-2 rounded-lg">
                        <span class="text-2xl">🎓</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">Mahasiswa per Prodi</h3>
                </div>
                <div class="h-72">
                    <canvas id="chartProdi"></canvas>
                </div>
            </div>

            <!-- Dosen -->
            <div class="bg-white rounded-2xl shadow-xl p-8 hover:shadow-2xl transition-all duration-300 border border-slate-100 md:col-span-2">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b-2 border-emerald-100">
                    <div class="bg-emerald-100 p-2 rounded-lg">
                        <span class="text-2xl">👥</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">Mahasiswa per Dosen Pembimbing</h3>
                </div>
                <div class="h-96">
                    <canvas id="chartDosen"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Konfigurasi warna elegan
        const elegantColors = {
            primary: ['#6366F1', '#8B5CF6', '#A855F7', '#C084FC', '#E879F9'],
            secondary: ['#0EA5E9', '#06B6D4', '#14B8A6', '#10B981', '#22C55E'],
            accent: ['#F59E0B', '#F97316', '#EF4444', '#EC4899', '#8B5CF6']
        };

        // Grafik Angkatan - Bar Chart Elegan
        const angkatanLabels = @json($angkatanStat->pluck('angkatan'));
        const angkatanData = @json($angkatanStat->pluck('total'));

        new Chart(document.getElementById('chartAngkatan'), {
            type: 'bar',
            data: {
                labels: angkatanLabels,
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: angkatanData,
                    backgroundColor: 'rgba(99, 102, 241, 0.8)',
                    borderColor: 'rgba(99, 102, 241, 1)',
                    borderWidth: 2,
                    borderRadius: 8,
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
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        ticks: { 
                            stepSize: 1,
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
                            font: { size: 12, weight: '500' }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Grafik Prodi - Doughnut Chart Premium
        const prodiLabels = @json($prodiStat->map(fn($p) => $p->prodi->nama_prodi));
        const prodiData = @json($prodiStat->pluck('total'));

        new Chart(document.getElementById('chartProdi'), {
            type: 'doughnut',
            data: {
                labels: prodiLabels,
                datasets: [{
                    data: prodiData,
                    backgroundColor: [
                        '#6366F1', '#8B5CF6', '#0EA5E9', '#14B8A6',
                        '#10B981', '#F59E0B', '#EF4444', '#EC4899'
                    ],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 8,
                    hoverBorderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { 
                            color: '#475569',
                            font: { size: 12, weight: '500' },
                            padding: 15,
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

        // Grafik Dosen - Horizontal Bar Premium
        const dosenLabels = @json($dosenStat->map(fn($d) => $d->dosen->nama));
        const dosenData = @json($dosenStat->pluck('total'));

        new Chart(document.getElementById('chartDosen'), {
            type: 'bar',
            data: {
                labels: dosenLabels,
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: dosenData,
                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                    borderColor: 'rgba(16, 185, 129, 1)',
                    borderWidth: 2,
                    borderRadius: 8,
                    hoverBackgroundColor: 'rgba(20, 184, 166, 0.9)'
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(30, 41, 59, 0.95)',
                        padding: 12,
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: '#10B981',
                        borderWidth: 1,
                        cornerRadius: 8
                    }
                },
                scales: {
                    x: { 
                        beginAtZero: true,
                        ticks: { 
                            stepSize: 1,
                            color: '#64748B',
                            font: { size: 12 }
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.1)',
                            drawBorder: false
                        }
                    },
                    y: {
                        ticks: {
                            color: '#64748B',
                            font: { size: 11, weight: '500' }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Export Semua Grafik ke PDF
        function exportChartsToPdf() {
            const angkatanCanvas = document.getElementById('chartAngkatan');
            const prodiCanvas = document.getElementById('chartProdi');
            const dosenCanvas = document.getElementById('chartDosen');

            const angkatanImg = angkatanCanvas.toDataURL('image/png');
            const prodiImg = prodiCanvas.toDataURL('image/png');
            const dosenImg = dosenCanvas.toDataURL('image/png');

            fetch("{{ route('mahasiswas.exportChartsPdf') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    angkatan: angkatanImg,
                    prodi: prodiImg,
                    dosen: dosenImg
                })
            })
            .then(response => response.blob())
            .then(blob => {
                const link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = "grafik_statistik.pdf";
                link.click();
            });
        }
    </script>
</x-app-layout>