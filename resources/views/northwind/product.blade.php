@extends('layouts.app')

@section('content')
    <section class="hero">
        <p class="muted"><a href="{{ route('northwind.index') }}">Back to dashboard</a></p>
        <h1>{{ $product->product_name }}</h1>
        <p>
            {{ $product->category?->category_name ?? 'No category' }} |
            {{ $product->supplier?->company_name ?? 'No supplier' }} |
            ${{ number_format((float) $product->unit_price, 2) }}
        </p>
    </section>

    <section class="grid two-up">
        <article class="panel">
            <h2>Inventory</h2>
            <table>
                <tbody>
                <tr><th>Quantity per unit</th><td>{{ $product->quantity_per_unit ?? 'N/A' }}</td></tr>
                <tr><th>Units in stock</th><td>{{ $product->units_in_stock }}</td></tr>
                <tr><th>Units on order</th><td>{{ $product->units_on_order }}</td></tr>
                <tr><th>Reorder level</th><td>{{ $product->reorder_level }}</td></tr>
                <tr><th>Status</th><td>{{ $product->discontinued ? 'Discontinued' : 'Active' }}</td></tr>
                </tbody>
            </table>
        </article>

        <article class="panel">
            <h2>Recent Orders</h2>
            @forelse ($product->orderDetails as $detail)
                <div class="list-card">
                    <a href="{{ route('northwind.orders.show', $detail->order) }}">Order #{{ $detail->order_id }}</a>
                    <div class="muted">
                        {{ $detail->order?->customer?->company_name ?? 'Unknown customer' }} |
                        Qty {{ $detail->quantity }} |
                        Discount {{ number_format($detail->discount * 100, 0) }}%
                    </div>
                </div>
            @empty
                <p class="muted">No orders reference this product yet.</p>
            @endforelse
        </article>
    </section>
@endsection
