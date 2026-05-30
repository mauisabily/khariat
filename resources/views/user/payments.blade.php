@extends('user.layout')

@section('title', 'Pembayaran')

@section('header')
<div class="header-row">
    <div>
        <div class="header-title">Pembayaran</div>
        <div class="header-subtitle">{{ $payments->count() }} rekod pembayaran</div>
    </div>
    <div class="header-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
</div>
@endsection

@section('content')
@if($payments->count() > 0)
<div class="card">
    <div class="card-header">Sejarah Pembayaran</div>
    @foreach($payments as $payment)
    <div class="list-item">
        <div class="list-icon" style="background: {{ $payment->status === 'verified' ? '#2E7D32' : ($payment->status === 'pending' ? '#F9A825' : '#C62828') }};">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $payment->status === 'verified' ? 'M4.5 12.75l6 6 9-13.5' : ($payment->status === 'pending' ? 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z' : 'M6 18L18 6M6 6l12 12') }}" />
            </svg>
        </div>
        <div class="list-content">
            <div class="list-title">{{ $payment->fee->invoice_number ?? 'Bayaran' }}</div>
            <div class="list-subtitle">
                {{ $payment->payment_date?->format('d/m/Y') ?? '-' }}
                @if($payment->payment_method) &middot; {{ ucfirst($payment->payment_method) }} @endif
                @if($payment->reference_number) &middot; {{ $payment->reference_number }} @endif
            </div>
        </div>
        <div>
            <div class="list-amount" style="color: {{ $payment->status === 'verified' ? '#2E7D32' : '#E65100' }}">
                RM {{ number_format($payment->amount, 2) }}
            </div>
            <div style="text-align: right;">
                <span class="badge {{ $payment->status === 'verified' ? 'badge-success' : ($payment->status === 'pending' ? 'badge-warning' : 'badge-danger') }}">
                    {{ ucfirst($payment->status) }}
                </span>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="card">
    <div class="empty-state">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
        </svg>
        <p>Tiada rekod pembayaran</p>
    </div>
</div>
@endif
@endsection
