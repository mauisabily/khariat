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

@if(session('success'))
<div style="background:#E8F5E9;color:#2E7D32;padding:0.75rem 1rem;border-radius:12px;font-size:0.8125rem;font-weight:500;margin-bottom:1rem;display:flex;align-items:center;gap:0.5rem;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div style="background:#FFEBEE;color:#C62828;padding:0.75rem 1rem;border-radius:12px;font-size:0.8125rem;font-weight:500;margin-bottom:1rem;display:flex;align-items:center;gap:0.5rem;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" /></svg>
    {{ session('error') }}
</div>
@endif

@if($setting && $setting->is_verified)
<div style="background:#E8F5E9;color:#2E7D32;padding:0.75rem 1rem;border-radius:12px;font-size:0.8125rem;font-weight:500;margin-bottom:1rem;display:flex;align-items:center;gap:0.5rem;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
    Akaun telah disahkan oleh Superadmin
</div>
@elseif($setting && $setting->qr_code_path)
<div style="background:#FFF8E1;color:#E65100;padding:0.75rem 1rem;border-radius:12px;font-size:0.8125rem;font-weight:500;margin-bottom:1rem;display:flex;align-items:center;gap:0.5rem;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
    Menunggu pengesahan Superadmin
</div>
@endif

<form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card">
        <div class="card-header">Kod QR Pembayaran</div>
        <div style="font-size:0.75rem;color:var(--gray-500);margin-bottom:0.75rem;">Muat naik kod QR untuk pembayaran tunai</div>

        @if($setting && $setting->qr_code_path)
        <div style="margin-bottom:0.75rem;text-align:center;">
            <img src="{{ asset('storage/'.$setting->qr_code_path) }}" style="max-width:200px;max-height:200px;border-radius:12px;border:2px solid var(--gray-200);" alt="QR Code">
        </div>
        @endif

        <div style="position:relative;margin-bottom:0.5rem;">
            <input type="file" name="qr_code" id="qrInput" accept="image/*" style="display:none;" onchange="previewImage(this, 'qrPreview')">
            <label for="qrInput" style="display:flex;align-items:center;justify-content:center;gap:0.5rem;padding:0.75rem;border:2px dashed var(--gray-300);border-radius:12px;cursor:pointer;transition:all 0.2s;background:var(--gray-50);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;color:var(--gray-400);"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" /></svg>
                <span style="font-size:0.8125rem;color:var(--gray-500);">Pilih gambar QR</span>
            </label>
        </div>
        <div id="qrPreview" style="margin-top:0.5rem;"></div>
    </div>

    <div class="card">
        <div class="card-header">Maklumat Bank</div>

        <div style="margin-bottom:0.75rem;">
            <label style="display:block;font-size:0.75rem;font-weight:500;color:var(--gray-500);margin-bottom:0.375rem;">Nama Bank</label>
            <input type="text" name="bank_name" value="{{ $setting->bank_name ?? '' }}" placeholder="Contoh: Maybank" style="width:100%;padding:0.75rem;border:2px solid var(--gray-200);border-radius:10px;font-family:'Poppins',sans-serif;font-size:0.875rem;">
        </div>

        <div style="margin-bottom:0.75rem;">
            <label style="display:block;font-size:0.75rem;font-weight:500;color:var(--gray-500);margin-bottom:0.375rem;">Nombor Akaun</label>
            <input type="text" name="bank_account_number" value="{{ $setting->bank_account_number ?? '' }}" placeholder="Contoh: 1234567890" style="width:100%;padding:0.75rem;border:2px solid var(--gray-200);border-radius:10px;font-family:'Poppins',sans-serif;font-size:0.875rem;">
        </div>

        <div style="margin-bottom:0.75rem;">
            <label style="display:block;font-size:0.75rem;font-weight:500;color:var(--gray-500);margin-bottom:0.375rem;">Nama Akaun</label>
            <input type="text" name="bank_account_name" value="{{ $setting->bank_account_name ?? '' }}" placeholder="Contoh: Masjid Al-Hidayah" style="width:100%;padding:0.75rem;border:2px solid var(--gray-200);border-radius:10px;font-family:'Poppins',sans-serif;font-size:0.875rem;">
        </div>

        <div style="margin-bottom:0.75rem;">
            <label style="display:block;font-size:0.75rem;font-weight:500;color:var(--gray-500);margin-bottom:0.375rem;">Gambar Header Bank (Resit/Penyata)</label>
            <div style="font-size:0.6875rem;color:var(--gray-400);margin-bottom:0.5rem;">Untuk pengesahan oleh Superadmin</div>

            @if($setting && $setting->bank_header_path)
            <div style="margin-bottom:0.75rem;text-align:center;">
                <img src="{{ asset('storage/'.$setting->bank_header_path) }}" style="max-width:100%;max-height:200px;border-radius:12px;border:2px solid var(--gray-200);" alt="Bank Header">
            </div>
            @endif

            <div style="position:relative;">
                <input type="file" name="bank_header" id="bankHeaderInput" accept="image/*" style="display:none;" onchange="previewImage(this, 'bankHeaderPreview')">
                <label for="bankHeaderInput" style="display:flex;align-items:center;justify-content:center;gap:0.5rem;padding:0.75rem;border:2px dashed var(--gray-300);border-radius:12px;cursor:pointer;transition:all 0.2s;background:var(--gray-50);">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;color:var(--gray-400);"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" /></svg>
                    <span style="font-size:0.8125rem;color:var(--gray-500);">Pilih gambar header bank</span>
                </label>
            </div>
            <div id="bankHeaderPreview" style="margin-top:0.5rem;"></div>
        </div>
    </div>

    <button type="submit" style="width:100%;padding:0.875rem;background:linear-gradient(135deg,var(--primary) 0%,var(--primary-accent) 100%);color:#fff;border:none;border-radius:12px;font-family:'Poppins',sans-serif;font-size:0.9375rem;font-weight:600;cursor:pointer;margin-bottom:1rem;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;vertical-align:middle;margin-right:0.5rem;"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
        Simpan & Hantar untuk Pengesahan
    </button>
</form>
@endif

<a href="{{ route('admin.change-password') }}" style="display:flex;align-items:center;justify-content:center;gap:0.5rem;width:100%;padding:0.875rem;background:var(--white);color:var(--gray-700);border:2px solid var(--gray-200);border-radius:12px;font-family:'Poppins',sans-serif;font-size:0.9375rem;font-weight:600;text-decoration:none;margin-bottom:0.75rem;transition:all 0.2s;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
    Tukar Kata Laluan
</a>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn-logout">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
        Log Keluar
    </button>
</form>
@endsection

@push('scripts')
<script>
function previewImage(input, previewId) {
    var preview = document.getElementById(previewId);
    preview.innerHTML = '';
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.createElement('img');
            img.src = e.target.result;
            img.style.cssText = 'max-width:100%;max-height:200px;border-radius:12px;border:2px solid var(--gray-200);';
            preview.appendChild(img);
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
