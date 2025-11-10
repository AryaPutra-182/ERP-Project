@extends('layouts.app')

@section('title', 'Daftar Pemasok')

@section('content')

    <h1>Daftar Pemasok</h1>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('partners.create') }}" class="button-tambah">
        + Buat Pemasok Baru
    </a>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>Nama Pemasok</th>
                <th>Email</th>
                <th>Nama Kontak</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($partners as $partner)
            <tr>
                <td>{{ $partner->name }}</td>
                <td>{{ $partner->email ?? '-' }}</td>
                <td>{{ $partner->contact_name ?? '-' }}</td>
                <td>
                    <span class="badge {{ $partner->status == 'Aktif' ? 'badge-product' : 'badge-material' }}">
                        {{ $partner->status }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('partners.show', $partner->id) }}" class="button-edit">Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <style>
        .badge {
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 0.9em;
            font-weight: bold;
        }
        .badge-product { /* Kita pakai ulang style 'Aktif' */
            background-color: #2980b9; 
            color: white;
        }
        .badge-material { /* Kita pakai ulang style 'Tidak Aktif' */
            background-color: #f39c12; 
            color: #333;
        }
    </style>

@endsection