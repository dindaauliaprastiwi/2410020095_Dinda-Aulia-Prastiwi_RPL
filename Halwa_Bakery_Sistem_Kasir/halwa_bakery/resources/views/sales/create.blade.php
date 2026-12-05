@extends('layouts.app') @section('title','Transaksi Kasir')
@section('content')
<h2 class="page-title mb-3">Transaksi Kasir</h2>
@if($products->isEmpty())<div class="alert alert-warning">Belum ada produk aktif dengan stok tersedia. Tambahkan produk atau stok terlebih dahulu.</div>@else
<div class="card p-4"><form method="POST" action="{{ route('sales.store') }}" id="saleForm">@csrf
<div class="row g-3 align-items-end"><div class="col-md-7"><label class="form-label">Pilih produk</label><select id="productSelect" class="form-select"><option value="">-- Pilih produk --</option>@foreach($products as $p)<option value="{{ $p->id }}" data-name="{{ $p->name }}" data-price="{{ $p->price }}" data-stock="{{ $p->stock }}">{{ $p->name }} — Rp {{ number_format($p->price,0,',','.') }} (stok {{ $p->stock }})</option>@endforeach</select></div><div class="col-md-3"><label class="form-label">Jumlah</label><input id="quantityInput" class="form-control" type="number" min="1" value="1"></div><div class="col-md-2"><button type="button" id="addItem" class="btn btn-primary w-100">Tambah</button></div></div>
<div class="table-responsive mt-4"><table class="table" id="cartTable"><thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead><tbody id="cartBody"><tr><td colspan="5" class="text-center text-muted">Belum ada produk dipilih.</td></tr></tbody></table></div>
<div class="row justify-content-end"><div class="col-md-5"><div class="d-flex justify-content-between fs-5 fw-bold mb-3"><span>Total</span><span id="totalText">Rp 0</span></div>
<div class="mb-3"><label class="form-label">Pembayaran (Rp)</label><input class="form-control" type="number" min="0" name="paid" id="paidInput" required></div>
<div class="mb-3"><label class="form-label">Metode pembayaran</label><select class="form-select" name="payment_method" required><option value="tunai">Tunai</option><option value="transfer">Transfer</option><option value="qris">QRIS</option></select></div>
<div class="mb-3"><label class="form-label">Catatan (opsional)</label><textarea class="form-control" name="notes"></textarea></div>
<button class="btn btn-primary w-100" type="submit">Simpan Transaksi</button></div></div>
</form></div>
@endif
@endsection
@push('scripts')
<script>
const cart = new Map();
const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');
const select = document.getElementById('productSelect');
if (select) {
 document.getElementById('addItem').addEventListener('click', () => {
  const opt = select.options[select.selectedIndex]; const qty = Number(document.getElementById('quantityInput').value);
  if (!opt.value || qty < 1) return alert('Pilih produk dan jumlah yang benar.');
  const id = opt.value, stock = Number(opt.dataset.stock), existing = cart.get(id);
  const newQty = qty + (existing ? existing.quantity : 0);
  if (newQty > stock) return alert('Jumlah melebihi stok tersedia.');
  cart.set(id, {id, name:opt.dataset.name, price:Number(opt.dataset.price), stock, quantity:newQty});
  render(); select.value=''; document.getElementById('quantityInput').value=1;
 });
 function render() {
  const body=document.getElementById('cartBody'); body.innerHTML=''; let total=0, index=0;
  cart.forEach(item=>{
   const subtotal=item.price*item.quantity; total+=subtotal;
   const tr=document.createElement('tr');
   tr.innerHTML=`<td>${item.name}<input type="hidden" name="items[${index}][product_id]" value="${item.id}"></td><td>${rupiah(item.price)}</td><td><input class="form-control form-control-sm" style="width:85px" type="number" min="1" max="${item.stock}" name="items[${index}][quantity]" value="${item.quantity}"></td><td>${rupiah(subtotal)}</td><td><button type="button" class="btn btn-sm btn-outline-danger">Hapus</button></td>`;
   tr.querySelector('input[type=number]').addEventListener('change',e=>{let v=Number(e.target.value);if(v<1||v>item.stock){alert('Jumlah tidak valid atau melebihi stok.');render();return;}item.quantity=v;render();});
   tr.querySelector('button').addEventListener('click',()=>{cart.delete(item.id);render();}); body.appendChild(tr); index++;
  });
  if(!cart.size) body.innerHTML='<tr><td colspan="5" class="text-center text-muted">Belum ada produk dipilih.</td></tr>';
  document.getElementById('totalText').textContent=rupiah(total);
  document.getElementById('paidInput').min=total;
 }
 document.getElementById('saleForm').addEventListener('submit',e=>{if(!cart.size){e.preventDefault();alert('Tambahkan minimal satu produk.');}});
}
</script>
@endpush
