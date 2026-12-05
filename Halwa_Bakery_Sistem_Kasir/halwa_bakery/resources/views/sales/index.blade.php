@extends('layouts.app') @section('title','Riwayat Transaksi')
@section('content')
<h2 class="page-title mb-3">Riwayat Transaksi</h2><div class="card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Invoice</th><th>Tanggal</th><th>Kasir</th><th>Pembayaran</th><th>Total</th><th></th></tr></thead><tbody>
@forelse($sales as $sale)<tr><td>{{ $sale->invoice_number }}</td><td>{{ $sale->created_at->format('d/m/Y H:i') }}</td><td>{{ $sale->user->name }}</td><td>{{ strtoupper($sale->payment_method) }}</td><td>Rp {{ number_format($sale->total,0,',','.') }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('sales.show',$sale) }}">Detail</a></td></tr>@empty<tr><td colspan="6" class="text-center">Belum ada transaksi.</td></tr>@endforelse
</tbody></table></div>{{ $sales->links() }}</div>
@endsection
