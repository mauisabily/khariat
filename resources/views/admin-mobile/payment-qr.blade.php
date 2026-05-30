@extends('admin-mobile.layout')
@section('title', 'Imbas QR')
@section('header')
<div class="header-row">
    <div>
        <div class="header-title">Pembayaran QR</div>
        <div class="header-subtitle">{{ $member->name ?? '' }}</div>
    </div>
    <div class="header-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
</div>
@endsection
@section('content')
<a href="{{ route('admin.payments') }}" style="display:inline-flex;align-items:center;gap:0.375rem;color:var(--primary-light);font-size:0.8125rem;font-weight:500;text-decoration:none;margin-bottom:1rem;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
    Kembali
</a>

<div class="card" style="text-align:center;">
    <div style="font-size:0.875rem;font-weight:600;margin-bottom:0.5rem;">Imbas Kod QR ini</div>
    <div style="font-size:0.75rem;color:var(--gray-500);margin-bottom:1rem;">Ahli mengimbas untuk membuat pembayaran</div>

    <div style="background:#fff;padding:1.5rem;border-radius:16px;border:2px solid var(--gray-200);display:inline-block;margin-bottom:1rem;">
        <div id="qrContainer" style="width:200px;height:200px;display:flex;align-items:center;justify-content:center;">
            <div style="text-align:center;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:80px;height:80px;color:var(--gray-300);"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z" /></svg>
                <div style="font-size:0.75rem;color:var(--gray-400);margin-top:0.5rem;">Kod QR akan dijana</div>
            </div>
        </div>
    </div>

    <div style="background:var(--gray-100);border-radius:12px;padding:1rem;margin-bottom:1rem;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.5rem;">
            <span style="font-size:0.75rem;color:var(--gray-500);">Ahli</span>
            <span style="font-size:0.875rem;font-weight:600;">{{ $member->name }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.5rem;">
            <span style="font-size:0.75rem;color:var(--gray-500);">Yuran</span>
            <span style="font-size:0.875rem;font-weight:500;">{{ $fee->invoice_number }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <span style="font-size:0.75rem;color:var(--gray-500);">Jumlah</span>
            <span style="font-size:1.25rem;font-weight:700;color:var(--success);">RM {{ number_format($fee->amount, 2) }}</span>
        </div>
    </div>

    <div style="font-size:0.6875rem;color:var(--gray-400);">Pembayaran akan disahkan secara automatik selepas berjaya</div>
</div>
@endsection
