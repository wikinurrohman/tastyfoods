@extends('layouts.admin')

@section('content')
    <h1>Daftar Konten Tentang</h1>
    <a href="{{ route('admin.tentang.create') }}" class="btn btn-primary">Tambah Konten</a>
    <table class="table">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tentangs as $tentang)
                <tr>
                    <td>{{ $tentang->judul }}</td>
                    <td>
                        <a href="{{ route('admin.tentang.edit', $tentang->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.tentang.destroy', $tentang->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection