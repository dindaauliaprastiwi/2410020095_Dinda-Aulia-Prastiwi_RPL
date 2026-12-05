@extends('layouts.app') @section('title','Detail Transaksi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="page-title">Struk Transaksi</h2><button class="btn btn-outline-secondary" onclick="window.print()">Cetak</button></div>
<div class="card p-4 mx-auto" style="max-width:760px" id="receipt"><div class="text-center"><h3 class="fw-bold">HALWA BAKERY</h3><p class="text-muted">Bukti transaksi penjualan</p></div><hr>
<div class="row mb-3"><div class="col"><strong>Invoice</strong><br>{{ $sale->invoice_number }}</div><div class="col text-end"><strong>Tanggal</strong><br>{{ $sale->created_at->format('d/m/Y H:i') }}</div></div>
<p>Kasir: {{ $sale->user->name }}</p><div class="table-responsive"><table class="table"><thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th class="text-end">Subtotal</th></tr></thead><tbody>
@foreach($sale->items as $item)<tr><td>{{ $item->product_name }}</td><td>Rp {{ number_format($item->price,0,',','.') }}</td><td>{{ $item->quantity }}</td><td class="text-end">Rp {{ number_format($item->subtotal,0,',','.') }}</td></tr>@endforeach
</tbody></table></div><div class="ms-auto" style="max-width:300px"><div class="d-flex justify-content-between"><span>Total</span><strong>Rp {{ number_format($sale->total,0,',','.') }}</strong></div><div class="d-flex justify-content-between"><span>Dibayar</span><span>Rp {{ number_format($sale->paid,0,',','.') }}</span></div><div class="d-flex justify-content-between"><span>Kembalian</span><span>Rp {{ number_format($sale->change,0,',','.') }}</span></div><div class="d-flex justify-content-between"><span>Metode</span><span>{{ strtoupper($sale->payment_method) }}</span></div></div><hr><p class="text-center mb-0">Terima kasih telah berbelanja.</p></div>
@endsection
