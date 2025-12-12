@extends('layouts.kasir')

@section('title', 'Dashboard Kasir')

@section('slot')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold text-purple-700 mb-2">Selamat Datang, Kasir!</h1>
    <p class="text-gray-600 mb-8">Gunakan menu di sidebar untuk transaksi harian.</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-700">Total Transaksi Hari Ini</h3>
            <p class="text-4xl font-bold text-purple-600 mt-3">0</p>
        </div>
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-700">Stok Kritis</h3>
            <p class="text-4xl font-bold text-red-600 mt-3">3</p>
        </div>
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-700">Total Barang</h3>
            <p class="text-4xl font-bold text-green-600 mt-3">127</p>
        </div>
    </div>

    <div class="mt-8 bg-white rounded-xl shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Transaksi Terakhir</h2>
        <p class="text-gray-500">Belum ada transaksi hari ini.</p>
    </div>
</div>
@endsection