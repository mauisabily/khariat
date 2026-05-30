@extends('admin-mobile.layout')
@section('title', 'Tetapan Kewangan')
@section('header')
<div class="header-row">
    <div>
        <div class="header-title">Tetapan Kewangan</div>
        <div class="header-subtitle">{{ $masjid->name ?? '' }}</div>
    </div>
    <div class="header-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
</div>
@endsection
@section('content')
<a href="{{ route('admin.dashboard') }}" style="display: inline-flex; align-items: center; gap: 0.375rem; color: var(--primary-light); font-size: 0.8125rem; font-weight: 500; text-decoration: none; margin-bottom: 1rem;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
    Kembali ke Dashboard
</a>

@if(session('success'))
<div class="alert-success">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
    {{ session('success') }}
</div>
@endif

<div class="card">
    <div class="card-header">Tetapan Yuran</div>
    <form method="POST" action="{{ route('admin.kewangan-settings.save') }}">
        @csrf
        <div class="form-group">
            <label class="form-label" for="collection_amount">Jumlah Kutipan (RM) *</label>
            <input type="number" class="form-input" id="collection_amount" name="collection_amount" value="{{ $setting->collection_amount }}" required min="0" step="0.01" inputmode="decimal" placeholder="Contoh: 10.00">
            <span style="font-size:0.6875rem;color:var(--gray-500);margin-top:0.25rem;display:block;">Jumlah yang dikenakan kepada setiap ahli</span>
            @error('collection_amount')
            <span style="font-size:0.75rem;color:#C62828;margin-top:0.25rem;display:block;">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="collection_frequency">Tempoh Kutipan *</label>
            <div style="display: flex; gap: 0.5rem;">
                <label class="freq-option {{ $setting->collection_frequency === 'monthly' ? 'active' : '' }}">
                    <input type="radio" name="collection_frequency" value="monthly" {{ $setting->collection_frequency === 'monthly' ? 'checked' : '' }} style="display:none;">
                    <div class="freq-card">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                        <span>Bulanan</span>
                    </div>
                </label>
                <label class="freq-option {{ $setting->collection_frequency === 'quarterly' ? 'active' : '' }}">
                    <input type="radio" name="collection_frequency" value="quarterly" {{ $setting->collection_frequency === 'quarterly' ? 'checked' : '' }} style="display:none;">
                    <div class="freq-card">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z" /></svg>
                        <span>Suku Tahun</span>
                    </div>
                </label>
                <label class="freq-option {{ $setting->collection_frequency === 'yearly' ? 'active' : '' }}">
                    <input type="radio" name="collection_frequency" value="yearly" {{ $setting->collection_frequency === 'yearly' ? 'checked' : '' }} style="display:none;">
                    <div class="freq-card">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" /></svg>
                        <span>Tahunan</span>
                    </div>
                </label>
            </div>
            @error('collection_frequency')
            <span style="font-size:0.75rem;color:#C62828;margin-top:0.25rem;display:block;">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" class="btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
            Simpan Tetapan
        </button>
    </form>
</div>

<div class="card">
    <div class="card-header">Ringkasan</div>
    <div class="profile-row">
        <span class="profile-label">Jumlah Seorang</span>
        <span class="profile-value">RM {{ number_format($setting->collection_amount, 2) }}</span>
    </div>
    <div class="profile-row">
        <span class="profile-label">Tempoh</span>
        <span class="profile-value">
            @if($setting->collection_frequency === 'monthly')Bulanan
            @elseif($setting->collection_frequency === 'quarterly')Suku Tahun
            @else Tahunan @endif
        </span>
    </div>
    @if($setting->collection_amount > 0)
    <div class="profile-row">
        <span class="profile-label">Anggaran Setahun</span>
        <span class="profile-value" style="font-weight: 700; color: var(--success);">
            @if($setting->collection_frequency === 'monthly')RM {{ number_format($setting->collection_amount * 12, 2) }}
            @elseif($setting->collection_frequency === 'quarterly')RM {{ number_format($setting->collection_amount * 4, 2) }}
            @else RM {{ number_format($setting->collection_amount, 2) }}@endif
        </span>
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
.freq-option { cursor: pointer; flex: 1; }
.freq-card {
    display: flex; flex-direction: column; align-items: center; gap: 0.375rem;
    padding: 0.75rem 0.5rem; border-radius: 12px;
    border: 2px solid var(--gray-200); background: var(--white);
    transition: all 0.2s; text-align: center;
}
.freq-card span { font-size: 0.6875rem; font-weight: 500; color: var(--gray-500); }
.freq-option input:checked + .freq-card {
    border-color: var(--primary-accent); background: #E8F5E9;
}
.freq-option input:checked + .freq-card span { color: var(--primary-light); font-weight: 600; }
.freq-option input:checked + .freq-card svg { color: var(--primary-light); }
.freq-card:active { transform: scale(0.96); }
.freq-card svg { color: var(--gray-400); }
</style>
@endpush
