@extends('layout')

@section('content')
    <div class="container"> 
        <h2 class="mb-4">Daftar Rak Buku</h2>
        
        <a href="{{ route('bookshelfs.create') }}" class="btn btn-primary mb-3">Tambah Rak</a>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Kode Rak</th>
                    <th>Nama Rak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookshelfs as $key => $shelf)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $shelf->code }}</td>
                    <td>{{ $shelf->name }}</td>
                    <td>
                        <a href="{{ route('bookshelfs.edit', $shelf->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('bookshelfs.destroy', $shelf->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Data masih kosong.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection