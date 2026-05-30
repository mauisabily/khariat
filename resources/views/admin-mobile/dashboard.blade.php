@extends('admin-mobile.layout')
@section('title', 'Utama')
@section('header')
<div class="header-row">
    <div>
        <div class="header-title">Admin Panel</div>
        <div class="header-subtitle">{{ $masjid->name ?? 'e-Khairat' }}</div>
    </div>
    <div class="header-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
</div>
@endsection
@section('content')
<div class="admin-card">
    <div class="admin-card-name">{{ $user->name }}</div>
    <div class="admin-card-role">Pentadbir Masjid</div>
    @if($masjid)
    <div class="admin-card-masjid">{{ $masjid->name }}</div>
    @endif
    <div class="admin-badge"><span class="dot"></span> Admin</div>
</div>

<div class="section-label">Ahli</div>
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #0277BD, #039BE5);">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
        </div>
        <div class="stat-value">{{ $totalMembers }}</div>
        <div class="stat-label">Jumlah Ahli</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #2E7D32, #4CAF50);">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        </div>
        <div class="stat-value">{{ $activeMembers }}</div>
        <div class="stat-label">Ahli Aktif</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #C62828, #EF5350);">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
        </div>
        <div class="stat-value">{{ $deceasedMembers }}</div>
        <div class="stat-label">Meninggal</div>
    </div>
    <div class="stat-card" style="cursor: pointer;" onclick="window.location='{{ route('admin.tanggungan-settings') }}'">
        <div class="stat-icon" style="background: linear-gradient(135deg, #7B1FA2, #AB47BC);">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" /></svg>
        </div>
        <div class="stat-value" style="font-size: 1rem;">{{ $totalDependents }}</div>
        <div class="stat-label">Tanggungan</div>
    </div>
</div>

<div class="section-label">
    Kewangan
    <a href="{{ route('admin.kewangan-settings') }}" class="section-settings" title="Tetapan Kewangan">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
    </a>
</div>
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #2E7D32, #66BB6A);">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        </div>
        <div class="stat-value">RM {{ number_format($totalRevenue, 0) }}</div>
        <div class="stat-label">Jumlah Kutipan</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #E65100, #FF9800);">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" /></svg>
        </div>
        <div class="stat-value">RM {{ number_format($totalExpenses, 0) }}</div>
        <div class="stat-label">Jumlah Pengeluaran</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, {{ ($totalRevenue - $totalExpenses) >= 0 ? '#0277BD, #039BE5' : '#C62828, #EF5350' }});">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" /></svg>
        </div>
        <div class="stat-value">RM {{ number_format($totalRevenue - $totalExpenses, 0) }}</div>
        <div class="stat-label">Baki</div>
    </div>
    <div class="stat-card" style="cursor: pointer;" onclick="window.location='{{ route('admin.kewangan-settings') }}'">
        <div class="stat-icon" style="background: linear-gradient(135deg, #5E35B1, #9575CD);">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
        </div>
        <div class="stat-value" style="font-size: 1rem;">Tetapan</div>
        <div class="stat-label">Kewangan</div>
    </div>
</div>

@if($pendingPayments > 0)
<div class="card" style="background: #FFF8E1; border-color: #FFE082;">
    <div style="display: flex; align-items: center; gap: 0.75rem;">
        <div style="width: 36px; height: 36px; border-radius: 50%; background: #F9A825; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="white" style="width: 18px; height: 18px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>
        </div>
        <div>
            <div style="font-size: 0.875rem; font-weight: 600; color: #E65100;">{{ $pendingPayments }} pembayaran menunggu pengesahan</div>
        </div>
    </div>
</div>
@endif
@if($recentPayments->count() > 0)
<div class="card">
    <div class="card-header">Pembayaran Terkini</div>
    @foreach($recentPayments as $payment)
    <div class="list-item">
        <div class="list-icon" style="background: {{ $payment->status === 'completed' ? '#2E7D32' : '#F9A825' }};">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $payment->status === 'completed' ? 'M4.5 12.75l6 6 9-13.5' : 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z' }}" /></svg>
        </div>
        <div class="list-content">
            <div class="list-title">{{ $payment->member->name ?? 'Ahli' }}</div>
            <div class="list-subtitle">{{ $payment->payment_date?->format('d/m/Y') ?? '-' }} &middot; {{ ucfirst($payment->payment_method ?? '-') }}</div>
        </div>
        <div>
            <div class="list-amount" style="color: {{ $payment->status === 'completed' ? '#2E7D32' : '#E65100' }}">RM {{ number_format($payment->amount, 2) }}</div>
            <div style="text-align: right;"><span class="badge {{ $payment->status === 'completed' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($payment->status) }}</span></div>
        </div>
    </div>
    @endforeach
</div>
@endif
@if($recentMembers->count() > 0)
<div class="card">
    <div class="card-header">Ahli Terbaru</div>
    @foreach($recentMembers as $member)
    <div class="list-item">
        <div class="list-icon" style="background: #0277BD;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
        </div>
        <div class="list-content">
            <div class="list-title">{{ $member->name }}</div>
            <div class="list-subtitle">{{ $member->member_id }} &middot; {{ $member->registration_date?->format('d/m/Y') ?? '-' }}</div>
        </div>
        <span class="badge {{ $member->status === 'active' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($member->status) }}</span>
    </div>
    @endforeach
</div>
@endif
@endsection

@push('styles')
<style>
.section-label {
    font-size: 0.75rem; font-weight: 700; color: var(--gray-500);
    text-transform: uppercase; letter-spacing: 0.75px;
    margin: 1.25rem 0 0.625rem; padding-left: 2px;
    display: flex; align-items: center; justify-content: space-between;
}
.section-settings {
    display: inline-flex; align-items: center; justify-content: center;
    width: 28px; height: 28px; border-radius: 8px;
    background: var(--gray-100); color: var(--gray-500);
    text-decoration: none; transition: all 0.2s;
}
.section-settings:active { transform: scale(0.9); background: var(--gray-200); }
.section-settings svg { width: 16px; height: 16px; }
</style>
@endpush
