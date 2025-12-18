@extends('layouts.app')

@section('title', 'Tambah Produk Baru')

@section('content')
    <div class="mb-6">
        <a href="#" class="text-slate-500 hover:text-brand-600 text-sm mb-2 inline-block">&larr; Kembali ke daftar</a>
        <h1 class="text-2xl font-bold text-slate-800">Tambah Produk Baru</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-4">Informasi Dasar</h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Produk</label>
                        <input type="text"
                            class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500"
                            placeholder="Contoh: Sepatu Lari Nike">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                        <textarea rows="5"
                            class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500"
                            placeholder="Jelaskan detail produk..."></textarea>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-4">Harga & Stok</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2.5 text-slate-400 text-sm">Rp</span>
                            <input type="number"
                                class="w-full rounded-lg border border-slate-200 pl-10 pr-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500"
                                placeholder="0">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Stok Awal</label>
                        <input type="number"
                            class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500"
                            placeholder="0">
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1 space-y-6">

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-sm font-bold text-slate-800 mb-4 uppercase tracking-wide">Status</h3>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-slate-600">Aktifkan Produk</span>
                    <input type="checkbox" class="h-5 w-5 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                        checked>
                </div>
                <p class="text-xs text-slate-400">Produk akan langsung tampil di toko jika aktif.</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-sm font-bold text-slate-800 mb-4 uppercase tracking-wide">Kategori</h3>
                <select
                    class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none bg-white">
                    <option value="">Pilih Kategori...</option>
                    <option value="1">Elektronik</option>
                    <option value="2">Fashion Pria</option>
                    <option value="3">Fashion Wanita</option>
                    <option value="4">Aksesoris</option>
                </select>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-sm font-bold text-slate-800 mb-4 uppercase tracking-wide">Gambar Produk</h3>
                <div
                    class="border-2 border-dashed border-slate-200 rounded-lg p-6 flex flex-col items-center justify-center text-center hover:bg-slate-50 transition cursor-pointer group">
                    <div
                        class="h-12 w-12 rounded-full bg-slate-100 flex items-center justify-center mb-3 group-hover:bg-brand-50 transition">
                        <svg class="h-6 w-6 text-slate-400 group-hover:text-brand-600" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-slate-600">Klik untuk upload</p>
                    <p class="text-xs text-slate-400 mt-1">atau drag and drop</p>
                    <p class="text-[10px] text-slate-400 mt-2">PNG, JPG up to 5MB</p>
                </div>
            </div>

        </div>
    </div>

    <div class="mt-8 border-t border-slate-200 pt-6 flex justify-end gap-3">
        <button type="button"
            class="px-6 py-2.5 rounded-lg border border-slate-300 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">Batal</button>
        <button type="button"
            class="px-6 py-2.5 rounded-lg bg-brand-600 text-sm font-medium text-white hover:bg-brand-700 shadow-lg shadow-brand-500/30 transition">Simpan
            Produk</button>
    </div>
@endsection
