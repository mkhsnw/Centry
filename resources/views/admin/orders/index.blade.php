@extends('layouts.app')

@section('title', 'Daftar Pesanan')

@section('content')
    {{-- DATA DUMMY ORDER --}}
    @php
        $orders = [
            [
                'invoice' => 'INV-20251201-001',
                'customer' => 'Budi Santoso',
                'date' => '18 Des 2025, 14:30',
                'total' => 450000,
                'payment_status' => 'paid',
                'status' => 'completed'
            ],
            [
                'invoice' => 'INV-20251201-002',
                'customer' => 'Siti Aminah',
                'date' => '18 Des 2025, 13:15',
                'total' => 1250000,
                'payment_status' => 'unpaid',
                'status' => 'pending'
            ],
            [
                'invoice' => 'INV-20251201-003',
                'customer' => 'Rizky Febian',
                'date' => '17 Des 2025, 09:45',
                'total' => 2400000,
                'payment_status' => 'paid',
                'status' => 'shipping'
            ],
            [
                'invoice' => 'INV-20251201-004',
                'customer' => 'Dewi Persik',
                'date' => '16 Des 2025, 16:20',
                'total' => 89000,
                'payment_status' => 'failed',
                'status' => 'cancelled'
            ],
        ];
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Pesanan Masuk</h1>
        <button class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 transition shadow-sm">
            <svg class="h-4 w-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            Export Excel
        </button>
    </div>

    <div class="border-b border-slate-200 mb-6 overflow-x-auto">
        <nav class="-mb-px flex gap-8 min-w-max">
            <a href="#" class="border-b-2 border-brand-600 py-4 text-sm font-medium text-brand-600">
                Semua <span class="ml-1 rounded-full bg-brand-100 px-2 py-0.5 text-xs text-brand-700">124</span>
            </a>
            <a href="#" class="border-b-2 border-transparent py-4 text-sm font-medium text-slate-500 hover:border-slate-300 hover:text-slate-700">
                Pending <span class="ml-1 rounded-full bg-yellow-100 px-2 py-0.5 text-xs text-yellow-700">3</span>
            </a>
            <a href="#" class="border-b-2 border-transparent py-4 text-sm font-medium text-slate-500 hover:border-slate-300 hover:text-slate-700">
                Dikirim <span class="ml-1 rounded-full bg-blue-100 px-2 py-0.5 text-xs text-blue-700">12</span>
            </a>
            <a href="#" class="border-b-2 border-transparent py-4 text-sm font-medium text-slate-500 hover:border-slate-300 hover:text-slate-700">
                Selesai
            </a>
            <a href="#" class="border-b-2 border-transparent py-4 text-sm font-medium text-slate-500 hover:border-slate-300 hover:text-slate-700">
                Dibatalkan
            </a>
        </nav>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Invoice</th>
                        <th class="px-6 py-4 font-semibold">Pelanggan</th>
                        <th class="px-6 py-4 font-semibold">Tanggal</th>
                        <th class="px-6 py-4 font-semibold">Total</th>
                        <th class="px-6 py-4 font-semibold">Pembayaran</th>
                        <th class="px-6 py-4 font-semibold">Status Order</th>
                        <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($orders as $order)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-medium text-brand-600 cursor-pointer hover:underline">
                            {{ $order['invoice'] }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($order['customer']) }}&background=random&color=fff&size=32" alt="" class="h-8 w-8 rounded-full">
                                <span class="text-slate-900 font-medium">{{ $order['customer'] }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-500">
                            {{ $order['date'] }}
                        </td>
                        <td class="px-6 py-4 font-semibold text-slate-700">
                            Rp {{ number_format($order['total'], 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-4">
                            @if($order['payment_status'] == 'paid')
                                <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Lunas</span>
                            @elseif($order['payment_status'] == 'unpaid')
                                <span class="inline-flex items-center rounded-full bg-yellow-50 px-2.5 py-0.5 text-xs font-medium text-yellow-700 ring-1 ring-inset ring-yellow-600/20">Belum Bayar</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">Gagal</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @php
                                $statusClass = match($order['status']) {
                                    'completed' => 'bg-green-100 text-green-700',
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    'shipping' => 'bg-blue-100 text-blue-700',
                                    'cancelled' => 'bg-slate-100 text-slate-500',
                                    default => 'bg-slate-100 text-slate-500'
                                };
                                $statusLabel = match($order['status']) {
                                    'completed' => 'Selesai',
                                    'pending' => 'Menunggu',
                                    'shipping' => 'Dikirim',
                                    'cancelled' => 'Dibatalkan',
                                    default => 'Unknown'
                                };
                            @endphp
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button class="text-brand-600 hover:text-brand-800 font-medium text-sm">Detail</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-6 py-4">
            <div class="flex justify-between items-center text-sm text-slate-500">
                <p>Menampilkan 4 dari 4 data</p>
                <div class="flex gap-2">
                     <button class="px-3 py-1 border rounded hover:bg-slate-50 text-slate-400" disabled>Prev</button>
                    <button class="px-3 py-1 border rounded hover:bg-slate-50 text-slate-400" disabled>Next</button>
                </div>
            </div>
        </div>
    </div>
@endsection
