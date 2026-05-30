<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#1B5E20">
    <title>Pendaftaran Ahli - e-Khairat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh; min-height: 100dvh;
            background: linear-gradient(135deg, #0D3B12 0%, #1B5E20 50%, #4CAF50 100%);
            display: flex; align-items: center; justify-content: center;
            padding: 1rem;
        }
        .register-card {
            background: #fff; border-radius: 16px; padding: 2rem 1.5rem;
            width: 100%; max-width: 400px; box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        }
        .logo-area { text-align: center; margin-bottom: 1.5rem; }
        .logo-area h1 { font-size: 1.25rem; font-weight: 700; color: #0D3B12; }
        .logo-area p { font-size: 0.8125rem; color: #6C757D; margin-top: 0.25rem; }
        .masjid-badge {
            display: inline-flex; align-items: center; gap: 0.375rem;
            background: #E8F5E9; color: #1B5E20; padding: 0.375rem 0.75rem;
            border-radius: 20px; font-size: 0.75rem; font-weight: 600; margin-top: 0.5rem;
        }
        .form-group { margin-bottom: 1rem; }
        .form-label { display: block; font-size: 0.8125rem; font-weight: 500; color: #495057; margin-bottom: 0.375rem; }
        .form-input {
            width: 100%; padding: 0.75rem 1rem;
            border: 2px solid #E9ECEF; border-radius: 12px;
            font-family: 'Poppins', sans-serif; font-size: 0.875rem;
            background: #fff; color: #212529; transition: border-color 0.2s;
        }
        .form-input:focus { outline: none; border-color: #4CAF50; }
        .btn-submit {
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            width: 100%; padding: 0.875rem;
            background: linear-gradient(135deg, #0D3B12 0%, #4CAF50 100%);
            color: #fff; border: none; border-radius: 12px;
            font-family: 'Poppins', sans-serif; font-size: 0.9375rem; font-weight: 600;
            cursor: pointer; transition: all 0.2s; margin-top: 0.25rem;
        }
        .btn-submit:active { transform: scale(0.98); opacity: 0.9; }
        .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; }
        .alert { padding: 0.75rem 1rem; border-radius: 12px; font-size: 0.8125rem; font-weight: 500; margin-bottom: 1rem; }
        .alert-danger { background: #FFEBEE; color: #C62828; }
        .alert-success { background: #E8F5E9; color: #2E7D32; }
        .success-state { text-align: center; padding: 1rem 0; }
        .success-state svg { width: 64px; height: 64px; color: #2E7D32; margin-bottom: 1rem; }
        .success-state h2 { font-size: 1.125rem; color: #212529; margin-bottom: 0.5rem; }
        .success-state p { font-size: 0.8125rem; color: #6C757D; }
    </style>
</head>
<body>
    <div class="register-card">
        @if($error ?? false)
            <div class="alert alert-danger">{{ $error }}</div>
        @elseif($registered ?? false)
            <div class="success-state">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <h2>Pendaftaran Berjaya!</h2>
                <p>Anda telah berjaya didaftarkan sebagai ahli. Sila log masuk untuk mengakses akaun anda.</p>
            </div>
        @else
            <div class="logo-area">
                <h1>Pendaftaran Ahli</h1>
                <p>Sila lengkapkan butiran anda</p>
                @if($masjid ?? false)
                <div class="masjid-badge">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z" /></svg>
                    {{ $masjid->name }}
                </div>
                @endif
            </div>

            <form method="POST" action="{{ route('register.submit', $token) }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="name">Nama Penuh *</label>
                    <input type="text" class="form-input" id="name" name="name" value="{{ old('name', $magicLink->name ?? '') }}" required placeholder="Nama penuh anda">
                </div>
                <div class="form-group">
                    <label class="form-label" for="ic_number">No. Kad Pengenalan *</label>
                    <input type="text" class="form-input" id="ic_number" name="ic_number" value="{{ old('ic_number') }}" required placeholder="Contoh: 880101011234" maxlength="12" inputmode="numeric">
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Emel</label>
                    <input type="email" class="form-input" id="email" name="email" value="{{ old('email', $magicLink->email ?? '') }}" placeholder="email@contoh.com">
                </div>
                <div class="form-group">
                    <label class="form-label" for="phone">No. Telefon *</label>
                    <input type="tel" class="form-input" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="Contoh: 0123456789" maxlength="15">
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Kata Laluan *</label>
                    <input type="password" class="form-input" id="password" name="password" required placeholder="Sekurang-kurangnya 8 aksara" minlength="8">
                </div>
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Sahkan Kata Laluan *</label>
                    <input type="password" class="form-input" id="password_confirmation" name="password_confirmation" required placeholder="Ulang kata laluan">
                </div>
                <button type="submit" class="btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    Daftar Sekarang
                </button>
            </form>
        @endif
    </div>
</body>
</html>
