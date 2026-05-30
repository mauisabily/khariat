@extends('admin-mobile.layout')
@section('title', 'Tanggungan - ' . $member->name)
@section('header')
<div class="header-row">
    <div>
        <div class="header-title">Tanggungan</div>
        <div class="header-subtitle">{{ $member->name }}</div>
    </div>
    <div class="header-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
</div>
@endsection
@section('content')
<a href="{{ route('admin.members') }}" style="display: inline-flex; align-items: center; gap: 0.375rem; color: var(--primary-light); font-size: 0.8125rem; font-weight: 500; text-decoration: none; margin-bottom: 1rem;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
    Kembali ke Senarai Ahli
</a>

@if(session('success'))
<div class="alert-success" style="background: #E8F5E9; color: #2E7D32; padding: 0.75rem 1rem; border-radius: 12px; font-size: 0.8125rem; font-weight: 500; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
    {{ session('success') }}
</div>
@endif

<div class="card">
    <div style="display: flex; align-items: center; gap: 0.875rem; margin-bottom: 0.5rem;">
        <div class="list-icon" style="background: var(--primary); width: 44px; height: 44px;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:22px;height:22px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
        </div>
        <div>
            <div style="font-size: 0.9375rem; font-weight: 600;">{{ $member->name }}</div>
            <div style="font-size: 0.75rem; color: var(--gray-500);">{{ $member->member_id }} &middot; {{ $dependents->count() }} tanggungan</div>
        </div>
    </div>
</div>

@if($dependents->where('approval_status', 'pending')->count() > 0)
<div class="card" style="border-color: #FFE082;">
    <div class="card-header" style="color: #E65100;">Menunggu Kelulusan ({{ $dependents->where('approval_status', 'pending')->count() }})</div>
    @foreach($dependents->where('approval_status', 'pending') as $dependent)
    <div class="list-item">
        <div class="list-icon" style="background: {{ $dependent->relationship === 'spouse' ? '#7B1FA2' : ($dependent->relationship === 'child' ? '#0277BD' : '#5E35B1') }};">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0" /></svg>
        </div>
        <div class="list-content">
            <div class="list-title">{{ $dependent->name }}</div>
            <div class="list-subtitle">{{ ucfirst($dependent->relationship) }} &middot; {{ $dependent->ic_number }} @if($dependent->date_of_birth) &middot; {{ $dependent->date_of_birth->age }} thn @endif</div>
        </div>
        <div style="display: flex; gap: 4px;">
            <form method="POST" action="{{ route('admin.dependents.approve', $dependent->id) }}" style="margin:0;">
                @csrf
                @method('PATCH')
                <button type="submit" style="background: #E8F5E9; color: #2E7D32; border: none; border-radius: 8px; width: 32px; height: 32px; cursor: pointer; display: flex; align-items: center; justify-content: center;" title="Luluskan">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                </button>
            </form>
            <form method="POST" action="{{ route('admin.dependents.reject', $dependent->id) }}" style="margin:0;" onsubmit="return confirm('Tolak permohonan ini?');">
                @csrf
                @method('PATCH')
                <button type="submit" style="background: #FFEBEE; color: #C62828; border: none; border-radius: 8px; width: 32px; height: 32px; cursor: pointer; display: flex; align-items: center; justify-content: center;" title="Tolak">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endif

@if($dependents->where('approval_status', 'approved')->count() > 0)
<div class="card" style="padding: 0.5rem 1.25rem;">
    <div class="card-header">Diluluskan</div>
    @foreach($dependents->where('approval_status', 'approved') as $dependent)
    <div class="list-item">
        <div class="list-icon" style="background: {{ $dependent->relationship === 'spouse' ? '#7B1FA2' : ($dependent->relationship === 'child' ? '#0277BD' : '#5E35B1') }};">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        </div>
        <div class="list-content">
            <div class="list-title">{{ $dependent->name }}</div>
            <div class="list-subtitle">{{ ucfirst($dependent->relationship) }} &middot; {{ $dependent->ic_number }} @if($dependent->date_of_birth) &middot; {{ $dependent->date_of_birth->age }} thn @endif</div>
        </div>
        <span class="badge {{ $dependent->status === 'active' ? 'badge-success' : 'badge-danger' }}">{{ ucfirst($dependent->status) }}</span>
    </div>
    @endforeach
</div>
@endif

@if($dependents->where('approval_status', 'rejected')->count() > 0)
<div class="card">
    <div class="card-header">Ditolak</div>
    @foreach($dependents->where('approval_status', 'rejected') as $dependent)
    <div class="list-item" style="opacity: 0.6;">
        <div class="list-icon" style="background: #9E9E9E;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
        </div>
        <div class="list-content">
            <div class="list-title">{{ $dependent->name }}</div>
            <div class="list-subtitle">{{ ucfirst($dependent->relationship) }} &middot; {{ $dependent->ic_number }}</div>
        </div>
        <span class="badge badge-danger">Ditolak</span>
    </div>
    @endforeach
</div>
@endif

@if($dependents->where('approval_status', 'expired')->count() > 0)
<div class="card">
    <div class="card-header">Tamat Tempoh</div>
    @foreach($dependents->where('approval_status', 'expired') as $dependent)
    <div class="list-item" style="opacity: 0.5;">
        <div class="list-icon" style="background: #C62828;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
        </div>
        <div class="list-content">
            <div class="list-title" style="color: #C62828;">{{ $dependent->name }}</div>
            <div class="list-subtitle">{{ ucfirst($dependent->relationship) }} &middot; {{ $dependent->notes }}</div>
        </div>
        <span class="badge badge-danger">Tidak Layak</span>
    </div>
    @endforeach
</div>
@endif

@if($dependents->count() === 0)
<div class="card"><div class="empty-state">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
    <p>Tiada tanggungan untuk ahli ini</p>
</div></div>
@endif
@endsection
