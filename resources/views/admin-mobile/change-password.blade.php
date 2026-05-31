@extends('admin-mobile.layout')

@section('title', 'Tukar Kata Laluan')

@section('header')
<div class="header-row">
    <div style="display:flex;align-items:center;gap:0.75rem;">
        <a href="{{ route('admin.profile') }}" style="color:#fff;text-decoration:none;display:flex;align-items:center;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:22px;height:22px;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
        </a>
        <div>
            <div class="header-title">Tukar Kata Laluan</div>
            <div class="header-subtitle">Kemaskini kata laluan akaun anda</div>
        </div>
    </div>
</div>
@endsection

@section('content')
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

@if($errors->any())
<div style="background:#FFEBEE;color:#C62828;padding:0.75rem 1rem;border-radius:12px;font-size:0.8125rem;font-weight:500;margin-bottom:1rem;display:flex;align-items:center;gap:0.5rem;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" /></svg>
    {{ $errors->first() }}
</div>
@endif

<div class="card">
    <div style="text-align:center;margin-bottom:1.25rem;">
        <div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,var(--primary) 0%,var(--primary-light) 100%);display:flex;align-items:center;justify-content:center;margin:0 auto 0.75rem;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:28px;height:28px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
        </div>
        <div style="font-size:0.9375rem;font-weight:600;color:var(--gray-900);">Tukar Kata Laluan</div>
        <div style="font-size:0.75rem;color:var(--gray-500);margin-top:0.25rem;">Masukkan kata laluan lama dan baru anda</div>
    </div>

    <form method="POST" action="{{ $action }}">
        @csrf

        <div style="margin-bottom:1rem;">
            <label style="display:block;font-size:0.8125rem;font-weight:500;color:var(--gray-700);margin-bottom:0.375rem;">Kata Laluan Semasa *</label>
            <div style="position:relative;">
                <input type="password" id="current_password" name="current_password" required placeholder="Masukkan kata laluan semasa" style="width:100%;padding:0.75rem 2.5rem 0.75rem 1rem;border:2px solid var(--gray-200);border-radius:12px;font-family:'Poppins',sans-serif;font-size:0.875rem;background:var(--white);color:var(--gray-900);">
                <button type="button" onclick="togglePw('current_password')" style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;padding:0.25rem;color:var(--gray-400);">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                </button>
            </div>
        </div>

        <div style="margin-bottom:1rem;">
            <label style="display:block;font-size:0.8125rem;font-weight:500;color:var(--gray-700);margin-bottom:0.375rem;">Kata Laluan Baru *</label>
            <div style="position:relative;">
                <input type="password" id="password" name="password" required placeholder="Sekurang-kurangnya 8 aksara" minlength="8" style="width:100%;padding:0.75rem 2.5rem 0.75rem 1rem;border:2px solid var(--gray-200);border-radius:12px;font-family:'Poppins',sans-serif;font-size:0.875rem;background:var(--white);color:var(--gray-900);">
                <button type="button" onclick="togglePw('password')" style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;padding:0.25rem;color:var(--gray-400);">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                </button>
            </div>
        </div>

        <div style="margin-bottom:1.25rem;">
            <label style="display:block;font-size:0.8125rem;font-weight:500;color:var(--gray-700);margin-bottom:0.375rem;">Sahkan Kata Laluan Baru *</label>
            <div style="position:relative;">
                <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ulang kata laluan baru" style="width:100%;padding:0.75rem 2.5rem 0.75rem 1rem;border:2px solid var(--gray-200);border-radius:12px;font-family:'Poppins',sans-serif;font-size:0.875rem;background:var(--white);color:var(--gray-900);">
                <button type="button" onclick="togglePw('password_confirmation')" style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;padding:0.25rem;color:var(--gray-400);">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                </button>
            </div>
        </div>

        <button type="submit" style="display:flex;align-items:center;justify-content:center;gap:0.5rem;width:100%;padding:0.875rem;background:linear-gradient(135deg,var(--primary) 0%,var(--primary-accent) 100%);color:#fff;border:none;border-radius:12px;font-family:'Poppins',sans-serif;font-size:0.9375rem;font-weight:600;cursor:pointer;transition:all 0.2s;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
            Simpan Kata Laluan Baru
        </button>
    </form>
</div>

<a href="{{ route('admin.profile') }}" style="display:flex;align-items:center;justify-content:center;gap:0.375rem;width:100%;padding:0.75rem;background:var(--white);color:var(--gray-700);border:2px solid var(--gray-200);border-radius:12px;font-family:'Poppins',sans-serif;font-size:0.875rem;font-weight:500;text-decoration:none;transition:all 0.2s;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
    Kembali ke Profil
</a>
@endsection

@push('scripts')
<script>
function togglePw(id) {
    var el = document.getElementById(id);
    el.type = el.type === 'password' ? 'text' : 'password';
}
</script>
@endpush