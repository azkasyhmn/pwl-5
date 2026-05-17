@extends('layout')

@section('content')
    <div class="container"> 
        <h2 class="mb-4">Daftar Kategori</h2>
        
        <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">Tambah Kategori</a>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $key => $categories)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $categories->category }}</td>
                    <td>
                        <a href="{{ route('categories.edit', $categories->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('categories.destroy', $categories->id) }}" method="POST" class="d-inline">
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