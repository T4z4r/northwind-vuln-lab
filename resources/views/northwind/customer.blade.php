@extends('layouts.app')

@section('content')
    <section class="hero">
        <p class="muted"><a href="{{ route('northwind.index') }}">Back to dashboard</a></p>
        <h1>{{ $customer->company_name }}</h1>
        <p>
            {{ $customer->contact_name ?? 'No contact listed' }} |
            {{ $customer->country ?? 'No country listed' }} |
            Customer ID {{ $customer->id }}
        </p>
    </section>

    <section class="panel">
        <h2>Orders</h2>
        @forelse ($customer->orders as $order)
            <div class="list-card">
                <a href="{{ route('northwind.orders.show', $order) }}">Order #{{ $order->id }}</a>
                <div class="muted">
                    {{ optional($order->order_date)->format('M d, Y') ?? 'No order date' }} |
                    {{ trim(($order->employee?->first_name ?? '') . ' ' . ($order->employee?->last_name ?? '')) ?: 'No employee' }} |
                    {{ $order->shipper?->company_name ?? 'No shipper' }}
                </div>
            </div>
        @empty
            <p class="muted">This customer does not have any seeded orders yet.</p>
        @endforelse
    </section>
@endsection
