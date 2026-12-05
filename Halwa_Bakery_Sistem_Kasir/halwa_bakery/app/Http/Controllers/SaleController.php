<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function create()
    {
        $products = Product::where('is_active', true)->where('stock', '>', 0)->orderBy('name')->get();
        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'paid' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:tunai,transfer,qris'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $sale = DB::transaction(function () use ($data) {
            $prepared = [];
            $total = 0;

            foreach ($data['items'] as $item) {
                $product = Product::whereKey($item['product_id'])->lockForUpdate()->firstOrFail();
                if (!$product->is_active || $product->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok produk {$product->name} tidak mencukupi.",
                    ]);
                }
                $subtotal = (float) $product->price * (int) $item['quantity'];
                $total += $subtotal;
                $prepared[] = [
                    'product' => $product,
                    'quantity' => (int) $item['quantity'],
                    'subtotal' => $subtotal,
                ];
            }

            if ((float) $data['paid'] < $total) {
                throw ValidationException::withMessages(['paid' => 'Jumlah pembayaran kurang dari total belanja.']);
            }

            $sale = Sale::create([
                'invoice_number' => 'HB-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'user_id' => auth()->id(),
                'total' => $total,
                'paid' => $data['paid'],
                'change' => (float) $data['paid'] - $total,
                'payment_method' => $data['payment_method'],
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($prepared as $row) {
                $product = $row['product'];
                $sale->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $row['quantity'],
                    'price' => $product->price,
                    'subtotal' => $row['subtotal'],
                ]);
                $product->decrement('stock', $row['quantity']);
            }

            return $sale;
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Transaksi berhasil disimpan.');
    }

    public function index()
    {
        $sales = Sale::with('user')->latest()->paginate(15);
        return view('sales.index', compact('sales'));
    }

    public function show(Sale $sale)
    {
        $sale->load(['items', 'user']);
        return view('sales.show', compact('sale'));
    }

    public function report(Request $request)
    {
        $from = $request->input('from', today()->startOfMonth()->toDateString());
        $to = $request->input('to', today()->toDateString());

        $query = Sale::with('user')->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to);
        $totalRevenue = (clone $query)->sum('total');
        $transactionCount = (clone $query)->count();
        $sales = $query->latest()->paginate(20)->withQueryString();

        return view('sales.report', compact('from', 'to', 'totalRevenue', 'transactionCount', 'sales'));
    }
}
