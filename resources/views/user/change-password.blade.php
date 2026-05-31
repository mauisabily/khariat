<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#1B5E20">
    <title>Tukar Kata Laluan - e-Khairat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh; min-height: 100dvh;
            background: linear-gradient(135deg, #0D3B12 0%, #1B5E20 50%, #4CAF50 100%);
            display: flex; align-items: center; justify-content: center; padding: 1rem;
        }
        .card {
            background: #fff; border-radius: 16px; padding: 2rem 1.5rem;
            width: 100%; max-width: 400px; box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        }
        .logo-area { text-align: center; margin-bottom: 1.5rem; }
        .logo-area svg { width: 48px; height: 48px; color: #1B5E20; margin-bottom: 0.75rem; }
        .logo-area h1 { font-size: 1.25rem; font-weight: 700; color: #0D3B12; }
        .logo-area p { font-size: 0.8125rem; color: #6C757D; margin-top: 0.25rem; }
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
        .btn-back {
            display: flex; align-items: center; justify-content: center; gap: 0.375rem;
            width: 100%; padding: 0.75rem;
            background: #fff; color: #495057; border: 2px solid #E9ECEF; border-radius: 12px;
            font-family: 'Poppins', sans-serif; font-size: 0.875rem; font-weight: 500;
            text-decoration: none; margin-top: 0.75rem; transition: all 0.2s;
        }
        .btn-back:active { transform: scale(0.98); }
        .btn-back svg { width: 18px; height: 18px; }
        .alert { padding: 0.75rem 1rem; border-radius: 12px; font-size: 0.8125rem; font-weight: 500; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem; }
        .alert-danger { background: #FFEBEE; color: #C62828; }
        .alert-success { background: #E8F5E9; color: #2E7D32; }
        .alert svg { width: 18px; height: 18px; flex-shrink: 0; }
        .pw-toggle {
            position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer; padding: 0.25rem;
            color: #ADB5BD;
        }
        .pw-toggle svg { width: 20px; height: 20px; }
        .pw-wrap { position: relative; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo-area">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
            <h1>Tukar Kata Laluan</h1>
            <p>Masukkan kata laluan lama dan baru anda</p>
        </div>

        @if(session('success'))
        <div class="alert alert-success">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" /></svg>
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ $action }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="current_password">Kata Laluan Semasa *</label>
                <div class="pw-wrap">
                    <input type="password" class="form-input" id="current_password" name="current_password" required placeholder="Masukkan kata laluan semasa" style="padding-right:2.5rem;">
                    <button type="button" class="pw-toggle" onclick="togglePw('current_password')"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg></button>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Kata Laluan Baru *</label>
                <div class="pw-wrap">
                    <input type="password" class="form-input" id="password" name="password" required placeholder="Sekurang-kurangnya 8 aksara" minlength="8" style="padding-right:2.5rem;">
                    <button type="button" class="pw-toggle" onclick="togglePw('password')"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg></button>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="password_confirmation">Sahkan Kata Laluan Baru *</label>
                <div class="pw-wrap">
                    <input type="password" class="form-input" id="password_confirmation" name="password_confirmation" required placeholder="Ulang kata laluan baru" style="padding-right:2.5rem;">
                    <button type="button" class="pw-toggle" onclick="togglePw('password_confirmation')"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg></button>
                </div>
            </div>
            <button type="submit" class="btn-submit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                Simpan Kata Laluan Baru
            </button>
        </form>

        <a href="{{ $backUrl }}" class="btn-back">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
            Kembali ke Profil
        </a>
    </div>

    <script>
    function togglePw(id) {
        var el = document.getElementById(id);
        el.type = el.type === 'password' ? 'text' : 'password';
    }
    </script>
</body>
</html>
