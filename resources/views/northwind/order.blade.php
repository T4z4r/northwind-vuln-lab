@extends('layouts.app')

@section('content')
    <section class="hero">
        <p class="muted"><a href="{{ route('northwind.index') }}">Back to dashboard</a></p>
        <h1>Order #{{ $order->id }}</h1>
        <p>
            {{ $order->customer?->company_name ?? 'Unknown customer' }} |
            {{ optional($order->order_date)->format('M d, Y') ?? 'No order date' }} |
            {{ $order->ship_country ?? 'No ship country' }}
        </p>
    </section>

    <section class="grid two-up">
        <article class="panel">
            <h2>Shipment</h2>
            <table>
                <tbody>
                <tr><th>Shipper</th><td>{{ $order->shipper?->company_name ?? 'N/A' }}</td></tr>
                <tr><th>Employee</th><td>{{ trim(($order->employee?->first_name ?? '') . ' ' . ($order->employee?->last_name ?? '')) ?: 'N/A' }}</td></tr>
                <tr><th>Freight</th><td>${{ number_format((float) $order->freight, 2) }}</td></tr>
                <tr><th>Ship name</th><td>{{ $order->ship_name ?? 'N/A' }}</td></tr>
                <tr><th>Address</th><td>{{ $order->ship_address ?? 'N/A' }}</td></tr>
                <tr><th>City</th><td>{{ $order->ship_city ?? 'N/A' }}</td></tr>
                </tbody>
            </table>
        </article>

        <article class="panel">
            <h2>Line Items</h2>
            <table>
                <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Discount</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($order->details as $detail)
                    <tr>
                        <td>{{ $detail->product?->product_name ?? 'Unknown product' }}</td>
                        <td>{{ $detail->quantity }}</td>
                        <td>${{ number_format((float) $detail->unit_price, 2) }}</td>
                        <td>{{ number_format($detail->discount * 100, 0) }}%</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </article>
    </section>
@endsection
