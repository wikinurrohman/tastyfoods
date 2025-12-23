@extends('layouts.sidebar-layout')

@section('content')
    <h1>Edit Konten Tentang</h1>
    <form action="{{ route('admin.tentang.update', $tentang->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="judul">Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ $tentang->judul }}" required>
        </div>
        <div class="form-group">
            <label for="konten">Konten</label>
            <textarea name="konten" class="form-control" required>{{ $tentang->konten }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Perbarui</button>
    </form>
@endsection