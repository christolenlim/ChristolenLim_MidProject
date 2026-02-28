@extends('employees.layout')

@section('content')

<h4 class="fw-bold mb-3">Tambah Karyawan</h4>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="/employees" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Umur</label>
        <input type="number" name="age" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="address" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">No Telp</label>
        <input type="text" name="phone" class="form-control">
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="/employees" class="btn btn-secondary">Kembali</a>
</form>

@endsection