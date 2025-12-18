@extends('layouts.app')

@section('title', 'Manajemen Produk')

@section('content')
    {{-- DATA DUMMY (Simulasi data dari Controller) --}}
    @php
        $products = [
            [
                'id' => 1,
                'name' => 'Nike Air Jordan 1 Low',
                'sku' => 'NK-AJ1-001',
                'category' => 'Sepatu Pria',
                'price' => 2450000,
                'stock' => 2, // Low Stock Example
                'is_active' => true,
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=100&q=80'
            ],
            [
                'id' => 2,
                'name' => 'Kemeja Flannel Uniqlo',
                'sku' => 'UQ-FL-2023',
                'category' => 'Fashion Pria',
                'price' => 399000,
                'stock' => 45,
                'is_active' => true,
                'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=100&q=80'
            ],
            [
                'id' => 3,
                'name' => 'Apple Watch Series 8',
                'sku' => 'AP-WT-S8',
                'category' => 'Elektronik',
                'price' => 6500000,
                'stock' => 12,
                'is_active' => false, // Inactive Example
                'image' => 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?auto=format&fit=crop&w=100&q=80'
            ],
            [
                'id' => 4,
                'name' => 'Tas Ransel Eiger',
                'sku' => 'EG-BP-005',
                'category' => 'Aksesoris',
                'price' => 850000,
                'stock' => 0, // Out of Stock
                'is_active' => true,
                'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=100&q=80'
            ],
        ];
    @endphp

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Daftar Produk</h1>
            <p class="text-sm text-slate-500">Kelola katalog barang toko Anda.</p>
        </div>
        <button class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white shadow-lg shadow-brand-500/30 hover:bg-brand-700 transition">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Produk
        </button>
    </div>

    <div class="mb-6 flex flex-col gap-4 md:flex-row">
        <div class="relative flex-1">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </span>
            <input type="text" placeholder="Cari nama produk, SKU..." class="w-full rounded-lg border border-slate-200 py-2.5 pl-10 pr-4 text-sm focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500">
        </div>
        <select class="rounded-lg border border-slate-200 py-2.5 px-4 text-sm text-slate-600 focus:border-brand-500 focus:outline-none">
            <option>Semua Kategori</option>
            <option>Elektronik</option>
            <option>Fashion</option>
        </select>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Info Produk</th>
                        <th class="px-6 py-4 font-semibold">Kategori</th>
                        <th class="px-6 py-4 font-semibold">Harga</th>
                        <th class="px-6 py-4 font-semibold text-center">Stok</th>
                        <th class="px-6 py-4 font-semibold text-center">Status</th>
                        <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($products as $product)
                    <tr class="group hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="h-12 w-12 flex-shrink-0 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden">
                                    <img src="{{ $product['image'] }}" alt="Produk" class="h-full w-full object-cover">
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $product['name'] }}</p>
                                    <p class="text-xs text-slate-500">SKU: {{ $product['sku'] }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">
                                {{ $product['category'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-medium text-slate-700">
                            Rp {{ number_format($product['price'], 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($product['stock'] == 0)
                                <span class="inline-flex items-center rounded-full bg-red-100 px-2 py-1 text-xs font-bold text-red-700">Habis</span>
                            @elseif($product['stock'] <= 5)
                                <span class="text-red-600 font-bold flex justify-center items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    {{ $product['stock'] }}
                                </span>
                            @else
                                <span class="text-slate-600">{{ $product['stock'] }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="relative inline-block w-10 mr-2 align-middle select-none transition duration-200 ease-in">
                                <input type="checkbox" name="toggle" id="toggle-{{ $product['id'] }}" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer border-slate-300 checked:right-0 checked:border-brand-600" {{ $product['is_active'] ? 'checked' : '' }}/>
                                <label for="toggle-{{ $product['id'] }}" class="toggle-label block overflow-hidden h-5 rounded-full bg-slate-300 cursor-pointer peer-checked:bg-brand-600"></label>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button class="p-2 text-slate-400 hover:text-brand-600 transition">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                <button class="p-2 text-slate-400 hover:text-red-600 transition">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-6 py-4">
            <div class="flex justify-between items-center text-sm text-slate-500">
                <p>Menampilkan 1-4 dari 50 data</p>
                <div class="flex gap-2">
                    <button class="px-3 py-1 border rounded hover:bg-slate-50 text-slate-400" disabled>Prev</button>
                    <button class="px-3 py-1 border rounded hover:bg-slate-50">Next</button>
                </div>
            </div>
        </div>
    </div>
@endsection
