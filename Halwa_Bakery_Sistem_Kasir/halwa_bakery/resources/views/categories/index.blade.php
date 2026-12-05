@extends('layouts.app') @section('title','Kategori')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="page-title">Kategori Produk</h2><a class="btn btn-primary" href="{{ route('kategori.create') }}">+ Tambah kategori</a></div>
<div class="card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Nama</th><th>Deskripsi</th><th>Jumlah produk</th><th>Aksi</th></tr></thead><tbody>
@forelse($categories as $category)<tr><td>{{ $category->name }}</td><td>{{ $category->description }}</td><td>{{ $category->products_count }}</td><td class="d-flex gap-2"><a class="btn btn-sm btn-outline-primary" href="{{ route('kategori.edit',$category) }}">Edit</a><form method="POST" action="{{ route('kategori.destroy',$category) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@empty<tr><td colspan="4" class="text-center">Belum ada kategori.</td></tr>@endforelse
</tbody></table></div>{{ $categories->links() }}</div>
@endsection
