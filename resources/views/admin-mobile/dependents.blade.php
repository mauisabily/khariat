@extends('admin-mobile.layout')
@section('title', 'Tanggungan')
@section('header')
<div class="header-row">
    <div>
        <div class="header-title">Tanggungan</div>
        <div class="header-subtitle">{{ $dependents->count() }} tanggungan</div>
    </div>
    <div class="header-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
</div>
@endsection
@section('content')
@if($dependents->count() > 0)
<div class="card" style="padding: 0.5rem 1.25rem;">
    @foreach($dependents as $dependent)
    <div class="list-item">
        <div class="list-icon" style="background: {{ $dependent->relationship === 'pasangan' ? '#7B1FA2' : '#0277BD' }};">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
        </div>
        <div class="list-content">
            <div class="list-title">{{ $dependent->name }}</div>
            <div class="list-subtitle">{{ ucfirst($dependent->relationship) }} &middot; {{ $dependent->member->name ?? '-' }}</div>
        </div>
        <span class="badge {{ ($dependent->approval_status ?? '') === 'approved' ? 'badge-success' : (($dependent->approval_status ?? '') === 'rejected' ? 'badge-danger' : 'badge-warning') }}">
            {{ ucfirst($dependent->approval_status ?? 'Menunggu') }}
        </span>
    </div>
    @endforeach
</div>
@else
<div class="card"><div class="empty-state">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" /></svg>
    <p>Tiada tanggungan didaftarkan</p>
</div></div>
@endif
@endsection
