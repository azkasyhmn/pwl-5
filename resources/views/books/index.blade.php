@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Katalog Buku Perpustakaan</h2>
    <a href="{{ route('books.create') }}" class="btn btn-primary">Tambah Buku Baru</a>
    <a href="{{ route('books.export-excel') }}" target="_blank" class="btn btn-primary">Export ke Excel</a>
    <a href="{{ route('books.export-pdf') }}" target="_blank" class="btn btn-primary">Export ke PDF</a>
    <form action="{{ route('books.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file" class="form-control" required>
        <button type="submit" class="btn btn-primary">Import Excel</button>
    </form>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Cover</th>
                        <th>Informasi Buku</th>
                        <th>Kategori & Rak</th>
                        <th>Penerbit</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $key => $book)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>
                            @if($book->cover)
                                <img src="{{ asset('storage/books/cover/'.$book->cover) }}" 
                                     alt="Cover {{ $book->title }}" 
                                     class="img-thumbnail" 
                                     style="width: 80px; height: 110px; object-fit: cover;">
                            @else
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center img-thumbnail" 
                                     style="width: 80px; height: 110px;">
                                    <small>No Cover</small>
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $book->title }}</strong><br>
                            <small class="text-muted">Penulis: {{ $book->author }} ({{ $book->year }})</small>
                        </td>
                        <td>
                            <span class="badge bg-info text-dark">{{ $book->category->category }}</span><br>
                            <small class="text-muted"><i class="bi bi-archive"></i> {{ $book->bookshelf->name }}</small>
                        </td>
                        <td>
                            {{ $book->publisher }}<br>
                            <small class="text-muted">{{ $book->city }}</small>
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                
                                <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" 
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Belum ada data buku yang tersedia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection