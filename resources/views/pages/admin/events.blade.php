@extends('layouts.admin_layouts')

@section('title', 'Manajemen Event')

@section('content')

    <div class="container mx-auto p-10">
        <div class="flex">
            <h1 class="text-3xl font-semibold mb-4">Manajemen Event</h1>
            <button class="btn btn-primary ml-auto">Tambah Event</button>
        </div>
        <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
            <table class="table">
                <!-- head -->
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Event</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $index => $event)
                    <tr>
                        <th>{{ $index + 1 }}</th>
                        <td>
                            <div class="font-medium">{{ $event->nama }}</div>
                        </td>
                        <td>
                            <span class="badge badge-sm">{{ $event->kategori->nama ?? 'N/A' }}</span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}</td>
                        <td>{{ $event->lokasi }}</td>
                        <td>
                            @if(\Carbon\Carbon::parse($event->tanggal)->isFuture())
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-neutral">Selesai</span>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-sm btn-primary mr-2">Edit</button>
                            <button class="btn btn-sm bg-red-500 text-white">Hapus</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada event tersedia.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
