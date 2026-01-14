@extends('layouts.admin_layouts')

@section('title', 'Dashboard Admin')

@section('content')

<div class="container mx-auto p-10">
    <h1 class="text-3xl font-semibold mb-6">Dashboard Admin</h1>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <!-- Total Events -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Event</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalEvents }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="text-blue-600">
                        <path fill="currentColor" d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2m0 16H5V10h14z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Categories -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Kategori</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalCategories }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="text-green-600">
                        <path fill="currentColor" d="M4 4h6v6H4zm10 0h6v6h-6zM4 14h6v6H4zm10 3a3 3 0 1 0 6 0a3 3 0 1 0-6 0"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Active Events -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Event Aktif</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $activeEvents }}</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="text-purple-600">
                        <path fill="currentColor" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10s10-4.48 10-10S17.52 2 12 2m-2 15l-5-5l1.41-1.41L10 14.17l7.59-7.59L19 8z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Tickets -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Tiket</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalTickets }}</p>
                </div>
                <div class="bg-orange-100 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="text-orange-600">
                        <path fill="currentColor" d="M22 10V6a2 2 0 0 0-2-2H4c-1.1 0-1.99.89-1.99 2v4c1.1 0 1.99.9 1.99 2a2 2 0 0 1-2 2v4c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-4c-1.1 0-2-.9-2-2s.9-2 2-2m-2-1.46c-1.19.69-2 1.99-2 3.46s.81 2.77 2 3.46V18H4v-2.54c1.19-.69 2-1.99 2-3.46s-.81-2.77-2-3.46V6h16z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Events Table -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-semibold mb-4">Event Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Event</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentEvents as $event)
                    <tr>
                        <td>{{ $event->nama }}</td>
                        <td><span class="badge badge-sm">{{ $event->kategori->nama ?? 'N/A' }}</span></td>
                        <td>{{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}</td>
                        <td>
                            @if(\Carbon\Carbon::parse($event->tanggal)->isFuture())
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-neutral">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada event tersedia.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('events.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <h3 class="text-lg font-semibold mb-2">Kelola Event</h3>
            <p class="text-gray-600 text-sm">Tambah, edit, atau hapus event</p>
        </a>
        <a href="{{ route('categories.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <h3 class="text-lg font-semibold mb-2">Kelola Kategori</h3>
            <p class="text-gray-600 text-sm">Atur kategori event</p>
        </a>
        <a href="#" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
            <h3 class="text-lg font-semibold mb-2">Laporan</h3>
            <p class="text-gray-600 text-sm">Lihat statistik dan laporan</p>
        </a>
    </div>
</div>

@endsection