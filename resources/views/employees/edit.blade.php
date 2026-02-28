@extends('employees.layout')

@section('content')

<h4 class="fw-bold mb-3">Edit Karyawan</h4>

<form action="/employees/{{ $employee->id }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="name" value="{{ $employee->name }}" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Umur</label>
        <input type="number" name="age" value="{{ $employee->age }}" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="address" class="form-control">{{ $employee->address }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">No Telp</label>
        <input type="text" name="phone" value="{{ $employee->phone }}" class="form-control">
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="/employees" class="btn btn-secondary">Kembali</a>
</form>

@endsection