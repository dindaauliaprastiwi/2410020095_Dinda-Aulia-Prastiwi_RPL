@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<h2 class="page-title mb-1">Dashboard</h2><p class="muted mb-4">Ringkasan aktivitas Halwa Bakery</p>
<div class="row g-3 mb-4">
 <div class="col-md-4"><div class="card p-4"><div class="muted">Penjualan hari ini</div><h3 class="money mt-2">Rp {{ number_format($todaySales,0,',','.') }}</h3></div></div>
 <div class="col-md-4"><div class="card p-4"><div class="muted">Transaksi hari ini</div><h3 class="mt-2">{{ $todayTransactions }}</h3></div></div>
 <div class="col-md-4"><div class="card p-4"><div class="muted">Jumlah produk</div><h3 class="mt-2">{{ $productCount }}</h3></div></div>
</div>
<div class="row g-3">
 <div class="col-lg-7"><div class="card p-4"><h5>Transaksi terbaru</h5><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Invoice</th><th>Kasir</th><th>Total</th><th></th></tr></thead><tbody>
 @forelse($recentSales as $sale)<tr><td>{{ $sale->invoice_number }}</td><td>{{ $sale->user->name }}</td><td>Rp {{ number_format($sale->total,0,',','.') }}</td><td><a href="{{ route('sales.show',$sale) }}">Detail</a></td></tr>@empty<tr><td colspan="4" class="text-center text-muted">Belum ada transaksi.</td></tr>@endforelse
 </tbody></table></div></div></div>
 <div class="col-lg-5"><div class="card p-4"><h5>Stok menipis (5 atau kurang)</h5>@forelse($lowStock as $product)<div class="d-flex justify-content-between border-bottom py-2"><span>{{ $product->name }}</span><strong>{{ $product->stock }}</strong></div>@empty<p class="text-muted mb-0">Tidak ada stok menipis.</p>@endforelse</div></div>
</div>
@endsection
