@extends('dashboard-layouts.layout')

@section('title','Dashboard Utama')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-slate-800">Dashboard</h1>
        <p class="text-sm text-slate-500 mt-1">Ringkasan performa toko dan aktivitas terakhir.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-sm text-slate-500">Penjualan Hari Ini</div>
            <div class="text-xl font-bold mt-2">Rp 12.500.000</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-sm text-slate-500">Pesanan Baru</div>
            <div class="text-xl font-bold mt-2">34</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-sm text-slate-500">Produk Kosong</div>
            <div class="text-xl font-bold mt-2">8</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-sm text-slate-500">Pelanggan Baru</div>
            <div class="text-xl font-bold mt-2">21</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-4">
        <h2 class="text-lg font-semibold mb-4">Pesanan Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="text-left text-sm text-gray-600">
                        <th class="py-2 px-3">Order</th>
                        <th class="py-2 px-3">Pelanggan</th>
                        <th class="py-2 px-3">Total</th>
                        <th class="py-2 px-3">Status</th>
                        <th class="py-2 px-3">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr>
                        <td class="py-3 px-3 text-sm">#1001</td>
                        <td class="py-3 px-3 text-sm">Andi</td>
                        <td class="py-3 px-3 text-sm">Rp 350.000</td>
                        <td class="py-3 px-3 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-green-700 bg-green-100 text-xs">Terkirim</span></td>
                        <td class="py-3 px-3 text-sm">2026-02-05</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-3 text-sm">#1002</td>
                        <td class="py-3 px-3 text-sm">Siti</td>
                        <td class="py-3 px-3 text-sm">Rp 120.000</td>
                        <td class="py-3 px-3 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-amber-700 bg-amber-100 text-xs">Diproses</span></td>
                        <td class="py-3 px-3 text-sm">2026-02-05</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection