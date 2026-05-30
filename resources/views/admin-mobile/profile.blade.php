@extends('admin-mobile.layout')
@section('title', 'Profil')
@section('header')
<div class="header-row">
    <div>
        <div class="header-title">Profil Admin</div>
        <div class="header-subtitle">{{ $user->email }}</div>
    </div>
    <div class="header-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
</div>
@endsection
@section('content')
<div class="admin-card">
    <div class="admin-card-name">{{ $user->name }}</div>
    <div class="admin-card-role">{{ $user->email }}</div>
    @if($masjid)
    <div class="admin-card-masjid">{{ $masjid->name }}</div>
    @endif
    <div class="admin-badge"><span class="dot"></span> Pentadbir</div>
</div>
<div class="card">
    <div class="card-header">Maklumat Akaun</div>
    <div class="profile-row">
        <span class="profile-label">Nama</span>
        <span class="profile-value">{{ $user->name }}</span>
    </div>
    <div class="profile-row">
        <span class="profile-label">Emel</span>
        <span class="profile-value">{{ $user->email }}</span>
    </div>
    <div class="profile-row">
        <span class="profile-label">Peranan</span>
        <span class="profile-value"><span class="badge badge-info">Admin</span></span>
    </div>
</div>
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
        <span class="profile-label">Emel Masjid</span>
        <span class="profile-value">{{ $masjid->email }}</span>
    </div>
    @endif
</div>
@endif
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn-logout">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
        Log Keluar
    </button>
</form>
@endsection
