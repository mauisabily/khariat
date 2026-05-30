@extends('user.layout')
@section('title', 'Tanggungan')
@section('header')
<div class="header-row">
    <div>
        <div class="header-title">Tanggungan</div>
        <div class="header-subtitle">{{ $dependents->where('approval_status', 'approved')->where('status', 'active')->count() }} aktif / {{ $dependents->count() }} jumlah</div>
    </div>
    <div class="header-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
</div>
@endsection
@section('content')
@if(session('success'))
<div class="alert" style="background: #E8F5E9; color: #2E7D32; padding: 0.75rem 1rem; border-radius: 12px; font-size: 0.8125rem; font-weight: 500; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="alert" style="background: #FFEBEE; color: #C62828; padding: 0.75rem 1rem; border-radius: 12px; font-size: 0.8125rem; font-weight: 500; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
    {{ session('error') }}
</div>
@endif

@if($dependents->where('approval_status', 'pending')->count() > 0)
<div class="card" style="background: #FFF8E1; border-color: #FFE082;">
    <div style="font-size:0.8125rem;font-weight:600;color:#E65100;margin-bottom:0.5rem;">Permohonan Menunggu</div>
    @foreach($dependents->where('approval_status', 'pending') as $dependent)
    <div class="list-item" style="padding: 0.625rem 0;">
        <div class="list-icon" style="background: {{ $dependent->relationship === 'spouse' ? '#7B1FA2' : '#0277BD' }}; width:36px;height:36px;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0" /></svg>
        </div>
        <div class="list-content">
            <div class="list-title" style="font-size:0.8125rem;">{{ $dependent->name }}</div>
            <div class="list-subtitle" style="font-size:0.6875rem;">{{ ucfirst($dependent->relationship) }} &middot; {{ $dependent->ic_number }}</div>
        </div>
        <span class="badge badge-warning" style="font-size:0.625rem;">Menunggu</span>
    </div>
    @endforeach
</div>
@endif

@if($dependents->where('approval_status', 'approved')->where('status', 'active')->count() > 0)
<div class="card">
    <div class="card-header">Tanggungan Aktif</div>
    @foreach($dependents->where('approval_status', 'approved')->where('status', 'active') as $dependent)
    <div class="list-item">
        <div class="list-icon" style="background: {{ $dependent->relationship === 'spouse' ? '#7B1FA2' : ($dependent->relationship === 'child' ? '#0277BD' : ($dependent->relationship === 'parent' ? '#5E35B1' : '#F57F17')) }};">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $dependent->relationship === 'spouse' ? 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z' : 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z' }}" /></svg>
        </div>
        <div class="list-content">
            <div class="list-title">{{ $dependent->name }}</div>
            <div class="list-subtitle">{{ ucfirst($dependent->relationship) }} &middot; {{ $dependent->ic_number ?: '-' }} @if($dependent->date_of_birth) &middot; {{ $dependent->date_of_birth->age }} tahun @endif</div>
        </div>
        <span class="badge badge-success">Aktif</span>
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
<div class="card">
    <div class="empty-state">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
        <p>Tiada tanggungan didaftarkan</p>
    </div>
</div>
@endif

<div class="card" style="border: 2px dashed #4CAF50; cursor: pointer;" onclick="document.getElementById('addFormCard').style.display = document.getElementById('addFormCard').style.display === 'none' ? 'block' : 'none';">
    <div style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.25rem 0;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#4CAF50" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
        <span style="font-size: 0.875rem; font-weight: 600; color: #4CAF50;">Tambah Tanggungan</span>
    </div>
</div>

<div id="addFormCard" class="card" style="display: none; border-color: #4CAF50;">
    <div class="card-header">Permohonan Baru</div>
    <form method="POST" action="{{ route('user.dependents.store') }}">
        @csrf
        <div class="form-group">
            <label class="form-label" for="name">Nama Penuh *</label>
            <input type="text" class="form-input" id="name" name="name" value="{{ old('name') }}" required placeholder="Nama tanggungan">
            @error('name')
            <span style="font-size:0.75rem;color:#C62828;margin-top:0.25rem;display:block;">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="ic_number">No. Kad Pengenalan *</label>
            <input type="text" class="form-input" id="ic_number" name="ic_number" value="{{ old('ic_number') }}" required placeholder="12 digit IC" maxlength="12" inputmode="numeric">
            @error('ic_number')
            <span style="font-size:0.75rem;color:#C62828;margin-top:0.25rem;display:block;">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="relationship">Hubungan *</label>
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                @if(!$setting || $setting->dep_spouse)
                <label class="rel-option {{ old('relationship') === 'spouse' ? 'active' : '' }}">
                    <input type="radio" name="relationship" value="spouse" {{ old('relationship') === 'spouse' ? 'checked' : '' }} style="display:none;" required>
                    <div class="rel-card">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                        <span>Spouse</span>
                    </div>
                </label>
                @endif
                @if(!$setting || $setting->dep_child)
                <label class="rel-option {{ old('relationship') === 'child' ? 'active' : '' }}">
                    <input type="radio" name="relationship" value="child" {{ old('relationship') === 'child' ? 'checked' : '' }} style="display:none;">
                    <div class="rel-card">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                        <span>Anak</span>
                    </div>
                </label>
                @endif
                @if($setting && $setting->dep_parent)
                <label class="rel-option {{ old('relationship') === 'parent' ? 'active' : '' }}">
                    <input type="radio" name="relationship" value="parent" {{ old('relationship') === 'parent' ? 'checked' : '' }} style="display:none;">
                    <div class="rel-card">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                        <span>Ibu/Bapa</span>
                    </div>
                </label>
                @endif
                @if($setting && $setting->dep_sibling)
                <label class="rel-option {{ old('relationship') === 'sibling' ? 'active' : '' }}">
                    <input type="radio" name="relationship" value="sibling" {{ old('relationship') === 'sibling' ? 'checked' : '' }} style="display:none;">
                    <div class="rel-card">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" /></svg>
                        <span>Adik/Beradik</span>
                    </div>
                </label>
                @endif
            </div>
            @error('relationship')
            <span style="font-size:0.75rem;color:#C62828;margin-top:0.25rem;display:block;">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group" id="dobGroup" style="display:none;">
            <label class="form-label" for="date_of_birth">Tarikh Lahir</label>
            <input type="date" class="form-input" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}">
            @if($setting && $setting->dep_child)
            <span style="font-size:0.6875rem;color:var(--gray-500);margin-top:0.25rem;display:block;">Had umur tanggungan: {{ $setting->dep_child_max_age }} tahun</span>
            @endif
            @error('date_of_birth')
            <span style="font-size:0.75rem;color:#C62828;margin-top:0.25rem;display:block;">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" class="btn-submit" style="background: linear-gradient(135deg, #0D3B12 0%, #4CAF50 100%); color: #fff; border: none; border-radius: 12px; padding: 0.875rem; width: 100%; font-family: 'Poppins', sans-serif; font-size: 0.9375rem; font-weight: 600; cursor: pointer; margin-top: 0.25rem;">
            Hantar Permohonan
        </button>
    </form>
</div>
@endsection

@push('styles')
<style>
.form-group { margin-bottom: 1rem; }
.form-label { display: block; font-size: 0.8125rem; font-weight: 500; color: #495057; margin-bottom: 0.375rem; }
.form-input {
    width: 100%; padding: 0.75rem 1rem;
    border: 2px solid #E9ECEF; border-radius: 12px;
    font-family: 'Poppins', sans-serif; font-size: 0.875rem;
    background: #fff; color: #212529; transition: border-color 0.2s;
}
.form-input:focus { outline: none; border-color: #4CAF50; }
.rel-option { cursor: pointer; }
.rel-card {
    display: flex; flex-direction: column; align-items: center; gap: 0.25rem;
    padding: 0.625rem 0.75rem; border-radius: 10px;
    border: 2px solid #E9ECEF; background: #fff;
    transition: all 0.2s; text-align: center; min-width: 70px;
}
.rel-card span { font-size: 0.6875rem; font-weight: 500; color: #6C757D; }
.rel-option input:checked + .rel-card { border-color: #4CAF50; background: #E8F5E9; }
.rel-option input:checked + .rel-card span { color: #1B5E20; font-weight: 600; }
.rel-option input:checked + .rel-card svg { color: #1B5E20; }
.rel-card svg { color: #ADB5BD; }
.rel-card:active { transform: scale(0.95); }
</style>
@endpush

@push('styles')
<script>
document.querySelectorAll('input[name="relationship"]').forEach(function(el) {
    el.addEventListener('change', function() {
        document.getElementById('dobGroup').style.display = this.value === 'child' ? 'block' : 'none';
    });
});
if (document.querySelector('input[name="relationship"]:checked')) {
    var val = document.querySelector('input[name="relationship"]:checked').value;
    document.getElementById('dobGroup').style.display = val === 'child' ? 'block' : 'none';
}
</script>
@endpush
