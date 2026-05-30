@extends('admin-mobile.layout')
@section('title', 'Tetapan Tanggungan')
@section('header')
<div class="header-row">
    <div>
        <div class="header-title">Tetapan Tanggungan</div>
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

<form method="POST" action="{{ route('admin.tanggungan-settings.save') }}">
    @csrf

    <div class="card">
        <div class="card-header">Tanggungan Yang Layak</div>
        <div style="font-size:0.75rem;color:var(--gray-500);margin-bottom:1rem;">Pilih hubungan keluarga yang layak sebagai tanggungan ahli kariah.</div>

        <div class="toggle-row">
            <div class="toggle-info">
                <div class="toggle-icon" style="background: #7B1FA2;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                </div>
                <div>
                    <div class="toggle-title">Suami / Isteri</div>
                    <div class="toggle-desc">Pasangan yang sah</div>
                </div>
            </div>
            <label class="switch">
                <input type="checkbox" name="dep_spouse" value="1" {{ $setting->dep_spouse ? 'checked' : '' }}>
                <span class="slider"></span>
            </label>
        </div>

        <div class="toggle-row">
            <div class="toggle-info">
                <div class="toggle-icon" style="background: #0277BD;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                </div>
                <div>
                    <div class="toggle-title">Anak</div>
                    <div class="toggle-desc">Anak kandung ahli</div>
                </div>
            </div>
            <label class="switch">
                <input type="checkbox" name="dep_child" value="1" {{ $setting->dep_child ? 'checked' : '' }} id="depChildToggle" onchange="toggleChildOptions()">
                <span class="slider"></span>
            </label>
        </div>

        <div id="childOptions" style="{{ $setting->dep_child ? '' : 'display:none;opacity:0.5;' }}">
            <div class="sub-option">
                <label class="form-label" for="dep_child_max_age">Had Umur Anak</label>
                <div style="display:flex;gap:0.5rem;align-items:center;">
                    <input type="number" class="form-input" id="dep_child_max_age" name="dep_child_max_age" value="{{ $setting->dep_child_max_age }}" min="1" max="30" style="width:80px;" inputmode="numeric">
                    <span style="font-size:0.8125rem;color:var(--gray-500);">tahun</span>
                </div>
                <div style="display:flex;gap:0.375rem;margin-top:0.5rem;">
                    <button type="button" class="age-chip {{ $setting->dep_child_max_age == 18 ? 'active' : '' }}" onclick="setAge(18)">18</button>
                    <button type="button" class="age-chip {{ $setting->dep_child_max_age == 21 ? 'active' : '' }}" onclick="setAge(21)">21</button>
                    <button type="button" class="age-chip {{ $setting->dep_child_max_age == 25 ? 'active' : '' }}" onclick="setAge(25)">25</button>
                </div>
            </div>
            <div class="toggle-row" style="border-top:1px solid var(--gray-100);margin-top:0.75rem;padding-top:0.75rem;">
                <div class="toggle-info">
                    <div>
                        <div class="toggle-title" style="font-size:0.8125rem;">Hanya Anak Bujang</div>
                        <div class="toggle-desc">Anak yang belum berkahwin sahaja layak</div>
                    </div>
                </div>
                <label class="switch">
                    <input type="checkbox" name="dep_child_unmarried_only" value="1" {{ $setting->dep_child_unmarried_only ? 'checked' : '' }}>
                    <span class="slider"></span>
                </label>
            </div>
        </div>

        <div class="toggle-row" style="border-top:1px solid var(--gray-100);">
            <div class="toggle-info">
                <div class="toggle-icon" style="background: #5E35B1;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                </div>
                <div>
                    <div class="toggle-title">Ibu / Bapa</div>
                    <div class="toggle-desc">Ibu atau bapa ahli</div>
                </div>
            </div>
            <label class="switch">
                <input type="checkbox" name="dep_parent" value="1" {{ $setting->dep_parent ? 'checked' : '' }}>
                <span class="slider"></span>
            </label>
        </div>

        <div class="toggle-row" style="border-top:1px solid var(--gray-100);">
            <div class="toggle-info">
                <div class="toggle-icon" style="background: #F57F17;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" /></svg>
                </div>
                <div>
                    <div class="toggle-title">Adik / Beradik</div>
                    <div class="toggle-desc">Adik-beradik ahli</div>
                </div>
            </div>
            <label class="switch">
                <input type="checkbox" name="dep_sibling" value="1" {{ $setting->dep_sibling ? 'checked' : '' }}>
                <span class="slider"></span>
            </label>
        </div>
    </div>

    <div class="card" style="margin-top:1rem;">
        <div class="card-header">Ringkasan Tetapan</div>
        <div id="summaryArea">
            @if($setting->dep_spouse)
            <div class="summary-item">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#2E7D32" style="width:16px;height:16px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                <span>Suami / Isteri layak</span>
            </div>
            @endif
            @if($setting->dep_child)
            <div class="summary-item">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#2E7D32" style="width:16px;height:16px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                <span>Anak layak (≤{{ $setting->dep_child_max_age }} tahun{{ $setting->dep_child_unmarried_only ? ', bujang' : '' }})</span>
            </div>
            @endif
            @if($setting->dep_parent)
            <div class="summary-item">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#2E7D32" style="width:16px;height:16px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                <span>Ibu / Bapa layak</span>
            </div>
            @endif
            @if($setting->dep_sibling)
            <div class="summary-item">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#2E7D32" style="width:16px;height:16px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                <span>Adik / Beradik layak</span>
            </div>
            @endif
            @if(!$setting->dep_spouse && !$setting->dep_child && !$setting->dep_parent && !$setting->dep_sibling)
            <div class="summary-item" style="color:var(--gray-400);">
                <span>Tiada tanggungan dipilih</span>
            </div>
            @endif
        </div>
    </div>

    <button type="submit" class="btn-primary" style="margin-top:1rem;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
        Simpan Tetapan
    </button>
</form>
@endsection

@push('styles')
<style>
.toggle-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0.75rem 0; gap: 0.75rem;
}
.toggle-info { display: flex; align-items: center; gap: 0.75rem; flex: 1; min-width: 0; }
.toggle-icon {
    width: 36px; height: 36px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.toggle-title { font-size: 0.875rem; font-weight: 500; color: var(--gray-900); }
.toggle-desc { font-size: 0.6875rem; color: var(--gray-500); margin-top: 1px; }

.switch {
    position: relative; display: inline-block; width: 48px; height: 28px; flex-shrink: 0;
}
.switch input { opacity: 0; width: 0; height: 0; }
.slider {
    position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0;
    background: var(--gray-200); transition: 0.3s; border-radius: 28px;
}
.slider:before {
    position: absolute; content: ""; height: 22px; width: 22px;
    left: 3px; bottom: 3px;
    background: white; transition: 0.3s; border-radius: 50%;
    box-shadow: 0 1px 3px rgba(0,0,0,0.15);
}
input:checked + .slider { background: var(--primary-accent); }
input:checked + .slider:before { transform: translateX(20px); }

.sub-option {
    padding: 0.75rem 0 0.5rem 3.5rem;
}
.age-chip {
    display: inline-flex; align-items: center; justify-content: center;
    padding: 0.375rem 0.75rem; border-radius: 8px;
    border: 2px solid var(--gray-200); background: var(--white);
    font-family: 'Poppins', sans-serif; font-size: 0.8125rem; font-weight: 600;
    color: var(--gray-500); cursor: pointer; transition: all 0.2s;
}
.age-chip.active { border-color: var(--primary-accent); background: #E8F5E9; color: var(--primary-light); }
.age-chip:active { transform: scale(0.95); }

.summary-item {
    display: flex; align-items: center; gap: 0.5rem;
    padding: 0.5rem 0; font-size: 0.8125rem; color: var(--gray-900);
    border-bottom: 1px solid var(--gray-100);
}
.summary-item:last-child { border-bottom: none; }
</style>
@endpush

@push('styles')
<script>
function toggleChildOptions() {
    var checked = document.getElementById('depChildToggle').checked;
    var opts = document.getElementById('childOptions');
    opts.style.display = checked ? '' : 'none';
    opts.style.opacity = checked ? '1' : '0.5';
}

function setAge(age) {
    document.getElementById('dep_child_max_age').value = age;
    document.querySelectorAll('.age-chip').forEach(function(el) {
        el.classList.remove('active');
    });
    event.target.classList.add('active');
}
</script>
@endpush
