@extends('user.layout')

@section('title', 'Utama')

@section('header')
<div class="header-row">
    <div>
        <div class="header-title">e-Khairat</div>
        <div class="header-subtitle">Selamat datang, {{ $user->name }}</div>
    </div>
    <div class="header-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
</div>
@endsection

@section('content')
@if($member)
<div class="member-card">
    <div class="member-card-name">{{ $member->name }}</div>
    <div class="member-card-id">No. Ahli: {{ $member->member_id }}</div>
    @if($masjid)
    <div class="member-card-masjid">{{ $masjid->name }}</div>
    @endif
    <div class="member-card-status">
        <span class="dot"></span>
        {{ ucfirst($member->status) }}
    </div>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #2E7D32, #4CAF50);">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div class="stat-value">RM {{ number_format($totalPaid, 2) }}</div>
        <div class="stat-label">Jumlah Dibayar</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #E65100, #FF9800);">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div class="stat-value">{{ $pendingFeesCount }}</div>
        <div class="stat-label">Yuran Belum Bayar</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #0277BD, #039BE5);">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </div>
        <div class="stat-value">{{ $dependentsCount }}</div>
        <div class="stat-label">Tanggungan</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #5E35B1, #9575CD);">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
            </svg>
        </div>
        <div class="stat-value">RM {{ number_format($pendingFeesAmount, 2) }}</div>
        <div class="stat-label">Jumlah Belum Bayar</div>
    </div>
</div>

@if($pendingFeesCount > 0)
<div class="card" style="background: #FFF8E1; border-color: #FFE082;">
    <div style="display: flex; align-items: center; gap: 0.75rem;">
        <div style="width: 36px; height: 36px; border-radius: 50%; background: #FF9800; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="white" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
        </div>
        <div>
            <div style="font-size: 0.875rem; font-weight: 600; color: #E65100;">Anda mempunyai {{ $pendingFeesCount }} yuran belum dibayar</div>
            <div style="font-size: 0.75rem; color: #BF360C;">Jumlah: RM {{ number_format($pendingFeesAmount, 2) }}</div>
        </div>
    </div>
</div>
@endif

@if($recentPayments->count() > 0)
<div class="card">
    <div class="card-header">Pembayaran Terkini</div>
    @foreach($recentPayments as $payment)
    <div class="list-item">
        <div class="list-icon" style="background: {{ $payment->status === 'completed' ? '#2E7D32' : ($payment->status === 'pending' ? '#F9A825' : '#C62828') }};">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $payment->status === 'completed' ? 'M4.5 12.75l6 6 9-13.5' : 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z' }}" />
            </svg>
        </div>
        <div class="list-content">
            <div class="list-title">{{ $payment->fee->invoice_number ?? 'Bayaran' }}</div>
            <div class="list-subtitle">{{ $payment->payment_date?->format('d/m/Y') ?? '-' }} &middot; {{ ucfirst($payment->payment_method ?? '-') }}</div>
        </div>
        <div>
            <div class="list-amount" style="color: {{ $payment->status === 'completed' ? '#2E7D32' : '#E65100' }}">RM {{ number_format($payment->amount, 2) }}</div>
            <div style="text-align: right;">
                <span class="badge {{ $payment->status === 'completed' ? 'badge-success' : ($payment->status === 'pending' ? 'badge-warning' : 'badge-danger') }}">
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
        <p>Tiada rekod pembayaran lagi</p>
    </div>
</div>
@endif

@else
<div class="card">
    <div class="empty-state">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
        </svg>
        <p>Maklumat ahli tidak ditemui</p>
        <p style="font-size: 0.75rem; margin-top: 0.5rem;">Sila hubungi pentadbir masjid</p>
    </div>
</div>
@endif
@endsection
