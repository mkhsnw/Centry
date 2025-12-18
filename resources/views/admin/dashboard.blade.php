@extends('layouts.app')

@section('title', 'Dashboard Overview')

@section('content')
    <div class="mb-8 flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Ringkasan Bisnis</h1>
            <p class="text-slate-500">Pantau performa toko Anda hari ini.</p>
        </div>
        <div>
            <button
                class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700 transition-colors shadow-lg shadow-brand-500/30">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Export Laporan
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3 mb-8">
        <div
            class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 p-6 text-white shadow-xl shadow-blue-500/20">
            <div class="relative z-10">
                <p class="mb-1 text-sm font-medium text-blue-100">Total Pendapatan</p>
                <h3 class="text-3xl font-bold">Rp 12.500.000</h3>
                <p class="mt-2 text-xs text-blue-100 flex items-center gap-1">
                    <span class="rounded bg-white/20 px-1.5 py-0.5 font-bold">+12%</span>
                    dari bulan lalu
                </p>
            </div>
            <svg class="absolute -right-4 -bottom-4 h-32 w-32 text-white/10" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z">
                </path>
            </svg>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Order Baru</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800">145</h3>
                </div>
                <div class="rounded-full bg-orange-50 p-3 text-orange-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-1.5 w-full rounded-full bg-slate-100">
                <div class="h-1.5 w-[70%] rounded-full bg-orange-500"></div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Produk</p>
                    <h3 class="mt-1 text-2xl font-bold text-slate-800">1,204</h3>
                </div>
                <div class="rounded-full bg-emerald-50 p-3 text-emerald-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
            <p class="mt-2 text-xs text-red-500 font-medium">5 produk stok menipis!</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

        <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-slate-100 shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-slate-800">Tren Pendapatan</h3>
                <select class="text-xs border-slate-200 rounded-lg text-slate-500">
                    <option>7 Hari Terakhir</option>
                    <option>Bulan Ini</option>
                </select>
            </div>
            <div class="relative h-80 w-full">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-slate-100 shadow-sm">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Kategori Terlaris</h3>
            <div class="relative h-64 w-full flex justify-center items-center">
                <canvas id="productChart"></canvas>
            </div>
            <div class="mt-4 flex justify-center gap-4 text-xs text-slate-500">
                <div class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-blue-500"></span> Elektronik</div>
                <div class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-blue-400"></span> Fashion</div>
                <div class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-blue-200"></span> Lainnya</div>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-100 shadow-sm flex flex-col">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Peringatan Stok Menipis</h3>
                    <p class="text-xs text-slate-500">Segera lakukan restock untuk barang berikut.</p>
                </div>
                <a href="#" class="text-sm font-medium text-brand-600 hover:text-brand-700">Lihat Semua</a>
            </div>

            <div class="p-0 overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Produk</th>
                            <th class="px-6 py-3 text-center">Sisa Stok</th>
                            <th class="px-6 py-3 text-center">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr class="group hover:bg-slate-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="h-10 w-10 rounded bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                    <span class="font-medium text-slate-900 group-hover:text-brand-600 transition">Sepatu
                                        Nike Air Jordan</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="font-bold text-red-600">2</span> <span class="text-xs text-slate-400">/
                                    100</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2 py-1 text-xs font-semibold text-red-600 ring-1 ring-inset ring-red-600/10">
                                    <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span> Critical
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button
                                    class="text-brand-600 hover:text-brand-800 font-medium text-xs border border-brand-200 px-3 py-1.5 rounded-lg hover:bg-brand-50 transition">
                                    + Restock
                                </button>
                            </td>
                        </tr>
                        <tr class="group hover:bg-slate-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="h-10 w-10 rounded bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                    <span class="font-medium text-slate-900 group-hover:text-brand-600 transition">Kemeja
                                        Flanel Uniqlo</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="font-bold text-orange-500">5</span> <span class="text-xs text-slate-400">/
                                    50</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="inline-flex items-center gap-1 rounded-full bg-orange-50 px-2 py-1 text-xs font-semibold text-orange-600 ring-1 ring-inset ring-orange-600/10">
                                    Warning
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button
                                    class="text-brand-600 hover:text-brand-800 font-medium text-xs border border-brand-200 px-3 py-1.5 rounded-lg hover:bg-brand-50 transition">
                                    + Restock
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Pelanggan Sultan 👑</h3>
            <div class="space-y-4">

                <div class="flex items-center justify-between group cursor-pointer">
                    <div class="flex items-center gap-3">
                        <img class="h-10 w-10 rounded-full bg-slate-100"
                            src="https://ui-avatars.com/api/?name=Andi+Pratama&background=random" alt="">
                        <div>
                            <p class="text-sm font-semibold text-slate-800 group-hover:text-brand-600 transition">Andi
                                Pratama</p>
                            <p class="text-xs text-slate-500">12 Order • Member Gold</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-slate-800">Rp 5.2jt</p>
                    </div>
                </div>

                <hr class="border-slate-50">

                <div class="flex items-center justify-between group cursor-pointer">
                    <div class="flex items-center gap-3">
                        <img class="h-10 w-10 rounded-full bg-slate-100"
                            src="https://ui-avatars.com/api/?name=Siska+Kohl&background=random" alt="">
                        <div>
                            <p class="text-sm font-semibold text-slate-800 group-hover:text-brand-600 transition">Siska
                                Kohl</p>
                            <p class="text-xs text-slate-500">8 Order • Member Silver</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-slate-800">Rp 3.8jt</p>
                    </div>
                </div>

                <hr class="border-slate-50">

                <div class="flex items-center justify-between group cursor-pointer">
                    <div class="flex items-center gap-3">
                        <img class="h-10 w-10 rounded-full bg-slate-100"
                            src="https://ui-avatars.com/api/?name=Budi+Doremi&background=random" alt="">
                        <div>
                            <p class="text-sm font-semibold text-slate-800 group-hover:text-brand-600 transition">Budi
                                Doremi</p>
                            <p class="text-xs text-slate-500">5 Order • Member Silver</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-slate-800">Rp 1.5jt</p>
                    </div>
                </div>

                <button
                    class="w-full mt-2 py-2 text-xs font-medium text-slate-500 bg-slate-50 rounded-lg hover:bg-slate-100 transition">
                    Lihat Semua Pelanggan
                </button>
            </div>
        </div>

    </div>

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-4 flex justify-between items-center">
            <h2 class="text-lg font-bold text-slate-800">Transaksi Terakhir</h2>
            <a href="#" class="text-sm font-medium text-brand-600 hover:text-brand-700">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Invoice</th>
                        <th class="px-6 py-3 font-semibold">Pelanggan</th>
                        <th class="px-6 py-3 font-semibold">Status</th>
                        <th class="px-6 py-3 font-semibold">Total</th>
                        <th class="px-6 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-slate-900">#INV-2023001</td>
                        <td class="px-6 py-4">Budi Santoso</td>
                        <td class="px-6 py-4">
                            <span
                                class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                                Selesai
                            </span>
                        </td>
                        <td class="px-6 py-4 font-medium text-slate-700">Rp 450.000</td>
                        <td class="px-6 py-4 text-right">
                            <button class="text-slate-400 hover:text-brand-600 transition-colors">Detail</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-slate-900">#INV-2023002</td>
                        <td class="px-6 py-4">Siti Aminah</td>
                        <td class="px-6 py-4">
                            <span
                                class="inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800">
                                Pending
                            </span>
                        </td>
                        <td class="px-6 py-4 font-medium text-slate-700">Rp 120.000</td>
                        <td class="px-6 py-4 text-right">
                            <button class="text-slate-400 hover:text-brand-600 transition-colors">Detail</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // --- DATA DUMMY (Nanti diganti variabel dari Controller) ---
            const dummyDates = ['12 Des', '13 Des', '14 Des', '15 Des', '16 Des', '17 Des', '18 Des'];
            const dummyRevenue = [1200000, 1900000, 1500000, 2200000, 1800000, 2800000, 2500000];

            const dummyCategories = ['Elektronik', 'Fashion Pria', 'Fashion Wanita', 'Aksesoris', 'Sepatu'];
            const dummySalesQty = [45, 30, 25, 15, 10];

            // Konfigurasi Warna (Sesuai tema CSS Tailwind Anda)
            const brandColor = '#3b82f6'; // Blue-500

            // --------------------------------------------------------
            // 1. CONFIG REVENUE CHART (Line)
            // --------------------------------------------------------
            const ctxRevenue = document.getElementById('revenueChart').getContext('2d');

            // Bikin Gradient agar terlihat mahal
            let gradient = ctxRevenue.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(59, 130, 246, 0.5)'); // Atas agak pekat
            gradient.addColorStop(1, 'rgba(59, 130, 246, 0.0)'); // Bawah transparan

            new Chart(ctxRevenue, {
                type: 'line',
                data: {
                    labels: dummyDates,
                    datasets: [{
                        label: 'Total Pendapatan (Rp)',
                        data: dummyRevenue,
                        borderColor: brandColor,
                        backgroundColor: gradient,
                        borderWidth: 2,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: brandColor,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4 // Garis melengkung (smooth)
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }, // Sembunyikan legend default
                        tooltip: {
                            backgroundColor: '#1e293b',
                            padding: 12,
                            titleFont: {
                                size: 13
                            },
                            bodyFont: {
                                size: 14
                            },
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    // Format Rupiah di Tooltip
                                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                borderDash: [5, 5],
                                color: '#f1f5f9'
                            },
                            ticks: {
                                font: {
                                    size: 11
                                },
                                callback: function(value) {
                                    return 'Rp ' + (value / 1000) + 'k'; // Singkat angka axis (1200k)
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 11
                                }
                            }
                        }
                    }
                }
            });

            // --------------------------------------------------------
            // 2. CONFIG PRODUCT CHART (Doughnut)
            // --------------------------------------------------------
            const ctxProduct = document.getElementById('productChart').getContext('2d');

            new Chart(ctxProduct, {
                type: 'doughnut',
                data: {
                    labels: dummyCategories,
                    datasets: [{
                        data: dummySalesQty,
                        backgroundColor: [
                            '#3b82f6', // Brand 500
                            '#60a5fa', // Brand 400
                            '#93c5fd', // Brand 300
                            '#bfdbfe', // Brand 200
                            '#dbeafe' // Brand 100
                        ],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%', // Lubang tengah besar (gaya modern)
                    plugins: {
                        legend: {
                            display: false
                        }, // Kita pakai custom legend HTML di atas
                        tooltip: {
                            backgroundColor: '#1e293b',
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ' + context.raw + ' terjual';
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
