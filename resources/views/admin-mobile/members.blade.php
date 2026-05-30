@extends('admin-mobile.layout')
@section('title', 'Ahli')
@section('header')
<div class="header-row">
    <div>
        <div class="header-title">Senarai Ahli</div>
        <div class="header-subtitle">{{ $members->count() }} ahli</div>
    </div>
    <div class="header-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
</div>
@endsection
@section('content')
@if($members->count() > 0)
<div class="search-wrap">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
    <input type="text" class="search-box" id="searchInput" placeholder="Cari ahli..." oninput="filterList()">
</div>
<div class="card" style="padding: 0.5rem 1.25rem;">
    @foreach($members as $member)
    <div class="list-item member-row">
        <div class="list-icon" style="background: {{ $member->status === 'active' ? '#0277BD' : '#F9A825' }};">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
        </div>
        <div class="list-content">
            <div class="list-title" data-search="{{ strtolower($member->name) }}">{{ $member->name }}</div>
            <div class="list-subtitle">{{ $member->member_id }} &middot; {{ $member->phone ?? '-' }}</div>
        </div>
        <a href="{{ route('admin.member-dependents', $member->id) }}" class="btn-view" title="Lihat Tanggungan">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
        </a>
        <span class="badge {{ $member->status === 'active' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($member->status) }}</span>
    </div>
    @endforeach
</div>
@else
<div class="card"><div class="empty-state">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
    <p>Tiada ahli didaftarkan</p>
</div></div>
@endif
@endsection

@push('styles')
<script>
function filterList() {
    var q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('.member-row').forEach(function(el) {
        var name = el.querySelector('[data-search]');
        el.style.display = name && name.dataset.search.indexOf(q) > -1 ? '' : 'none';
    });
}
</script>
@endpush
