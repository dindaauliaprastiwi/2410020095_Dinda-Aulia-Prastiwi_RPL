@extends('layouts.app') @section('title','Produk')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="page-title">Produk</h2><a class="btn btn-primary" href="{{ route('produk.create') }}">+ Tambah produk</a></div>
<div class="card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($products as $product)<tr><td><strong>{{ $product->name }}</strong><div class="small text-muted">{{ $product->description }}</div></td><td>{{ $product->category->name }}</td><td>Rp {{ number_format($product->price,0,',','.') }}</td><td>{{ $product->stock }}</td><td>{{ $product->is_active?'Aktif':'Nonaktif' }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('produk.edit',$product) }}">Edit</a><form class="d-inline" method="POST" action="{{ route('produk.destroy',$product) }}" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@empty<tr><td colspan="6" class="text-center">Belum ada produk.</td></tr>@endforelse
</tbody></table></div>{{ $products->links() }}</div>
@endsection
