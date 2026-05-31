@extends('user.layout')

@section('title', 'Profil')

@section('header')
<div class="header-row">
    <div>
        <div class="header-title">Profil Saya</div>
        <div class="header-subtitle">{{ $user->email }}</div>
    </div>
    <div class="header-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
</div>
@endsection

@section('content')
<div class="member-card">
    <div class="member-card-name">{{ $user->name }}</div>
    <div class="member-card-id">{{ $user->email }}</div>
    @if($member)
    <div class="member-card-id" style="margin-top: 4px;">No. Ahli: {{ $member->member_id }}</div>
    <div class="member-card-status">
        <span class="dot"></span>
        {{ ucfirst($member->status) }}
    </div>
    @endif
</div>

@if($member)
<div class="card">
    <div class="card-header">Maklumat Ahli</div>
    <div class="profile-row">
        <span class="profile-label">No. Ahli</span>
        <span class="profile-value">{{ $member->member_id }}</span>
    </div>
    <div class="profile-row">
        <span class="profile-label">Nama Penuh</span>
        <span class="profile-value">{{ $member->name }}</span>
    </div>
    <div class="profile-row">
        <span class="profile-label">No. KP / IC</span>
        <span class="profile-value">{{ $member->ic_number ?: '-' }}</span>
    </div>
    <div class="profile-row">
        <span class="profile-label">Emel</span>
        <span class="profile-value">{{ $member->email ?: '-' }}</span>
    </div>
    <div class="profile-row">
        <span class="profile-label">No. Telefon</span>
        <span class="profile-value">{{ $member->phone ?: '-' }}</span>
    </div>
    <div class="profile-row">
        <span class="profile-label">Alamat</span>
        <span class="profile-value">
            @if($member->address)
                {{ $member->address }}
                @if($member->postcode){{ ', ' . $member->postcode }}@endif
                @if($member->city){{ ' ' . $member->city }}@endif
                @if($member->state){{ ', ' . $member->state }}@endif
            @else
                -
            @endif
        </span>
    </div>
    <div class="profile-row">
        <span class="profile-label">Status</span>
        <span class="profile-value">
            <span class="badge {{ $member->status === 'active' ? 'badge-success' : 'badge-warning' }}">
                {{ ucfirst($member->status) }}
            </span>
        </span>
    </div>
    <div class="profile-row">
        <span class="profile-label">Tarikh Pendaftaran</span>
        <span class="profile-value">{{ $member->registration_date?->format('d/m/Y') ?? '-' }}</span>
    </div>
</div>
@endif

@if($masjid)
<div class="card">
    <div class="card-header">Maklumat Masjid</div>
    <div class="profile-row">
        <span class="profile-label">Nama Masjid</span>
        <span class="profile-value">{{ $masjid->name }}</span>
    </div>
    @if($masjid->address)
    <div class="profile-row">
        <span class="profile-label">Alamat</span>
        <span class="profile-value">{{ $masjid->address }}</span>
    </div>
    @endif
    @if($masjid->phone)
    <div class="profile-row">
        <span class="profile-label">Telefon</span>
        <span class="profile-value">{{ $masjid->phone }}</span>
    </div>
    @endif
    @if($masjid->email)
    <div class="profile-row">
        <span class="profile-label">Emel</span>
        <span class="profile-value">{{ $masjid->email }}</span>
    </div>
    @endif
</div>
@endif

<a href="{{ route('user.change-password') }}" style="display:flex;align-items:center;justify-content:center;gap:0.5rem;width:100%;padding:0.875rem;background:var(--white);color:var(--gray-700);border:2px solid var(--gray-200);border-radius:12px;font-family:'Poppins',sans-serif;font-size:0.9375rem;font-weight:600;text-decoration:none;margin-bottom:0.75rem;transition:all 0.2s;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
    Tukar Kata Laluan
</a>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn-logout">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
        </svg>
        Log Keluar
    </button>
</form>
@endsection
