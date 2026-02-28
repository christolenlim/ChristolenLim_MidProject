@extends('employees.layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">Daftar Karyawan</h4>
    <a href="/employees/create" class="btn btn-success">+ Tambah</a>
</div>

<table class="table table-hover table-bordered text-center align-middle">
    <thead class="table-primary">
        <tr>
            <th>Nama</th>
            <th>Umur</th>
            <th>Alamat</th>
            <th>No Telp</th>
            <th width="160">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($employees as $e)
        <tr>
            <td>{{ $e->name }}</td>
            <td>{{ $e->age }}</td>
            <td>{{ $e->address }}</td>
            <td>{{ $e->phone }}</td>
            <td>
                <a href="/employees/{{ $e->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                <form action="/employees/{{ $e->id }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-muted">Belum ada data</td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection