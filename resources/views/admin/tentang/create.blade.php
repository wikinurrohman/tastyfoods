@extends('layouts.sidebar-layout')

@section('content')
    <h1>Tambah Konten Tentang</h1>
    <form action="{{ route('admin.tentang.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="judul">Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="konten">Konten</label>
            <textarea name="konten" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
@endsection