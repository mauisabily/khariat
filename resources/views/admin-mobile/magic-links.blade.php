@extends('admin-mobile.layout')
@section('title', 'Pendaftaran Ahli')
@section('header')
<div class="header-row">
    <div>
        <div class="header-title">Pendaftaran Ahli</div>
        <div class="header-subtitle">{{ $links->count() }} pautan</div>
    </div>
    <div class="header-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
</div>
@endsection
@section('content')
@if(session('success'))
<div class="alert-success">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
    {{ session('success') }}
</div>
@endif

@if(session('generated'))
@php
$generated = session('generated');
@endphp
<div class="card generated-card">
    <div class="card-header">Pautan Berjaya Dijana</div>
    <div class="generated-phone">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" /></svg>
        <span>{{ $generated['phone'] }}</span>
    </div>
    <div class="generated-url" id="genUrl">{{ $generated['url'] }}</div>
    <div style="display: flex; gap: 0.5rem; margin-top: 0.75rem;">
        <a href="https://wa.me/{{ $generated['phone'] }}?text={{ urlencode('Assalamualaikum! Sila daftar sebagai ahli kariah melalui pautan ini: ' . $generated['url'] . ' (pautan sah selama 7 hari)') }}" target="_blank" class="btn-whatsapp">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:18px;height:18px;"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            Hantar via WhatsApp
        </a>
        <button type="button" class="btn-copy-lg" onclick="copyGenLink()">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9.75a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" /></svg>
            Salin
        </button>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">Jana Pautan WhatsApp</div>
    <form method="POST" action="{{ route('admin.magic-links.store') }}">
        @csrf
        <div class="form-group">
            <label class="form-label" for="phone">Nombor Telefon</label>
            <input type="tel" class="form-input" id="phone" name="phone" placeholder="Contoh: 0123456789" required maxlength="15" inputmode="numeric" value="{{ old('phone') }}">
            @error('phone')
            <span style="font-size:0.75rem;color:#C62828;margin-top:0.25rem;display:block;">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" class="btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" /></svg>
            Jana & Hantar Pautan
        </button>
    </form>
</div>

<div class="card" style="border: 2px dashed var(--primary-accent);">
    <div style="display: flex; align-items: center; justify-content: space-between;">
        <div>
            <div style="font-size: 0.875rem; font-weight: 600; color: var(--gray-900);">Tambah Ahli Terus</div>
            <div style="font-size: 0.75rem; color: var(--gray-500); margin-top: 2px;">Untuk pengguna tanpa telefon pintar</div>
        </div>
        <button type="button" id="toggleAddBtn" onclick="toggleAddForm()" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-accent) 100%); color: #fff; border: none; border-radius: 10px; padding: 0.5rem 0.875rem; font-family: 'Poppins', sans-serif; font-size: 0.8125rem; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 0.375rem;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Tambah
        </button>
    </div>
</div>

<div id="addFormCard" class="card" style="display: none; border-color: var(--primary-accent);">
    <div class="card-header">Maklumat Ahli Baru</div>
    <form method="POST" action="{{ route('admin.magic-links.add-member') }}">
        @csrf
        <div class="form-group">
            <label class="form-label" for="add_name">Nama Penuh *</label>
            <input type="text" class="form-input" id="add_name" name="name" placeholder="Nama penuh ahli" required>
            @error('name')
            <span style="font-size:0.75rem;color:#C62828;margin-top:0.25rem;display:block;">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="add_ic">No. Kad Pengenalan *</label>
            <input type="text" class="form-input" id="add_ic" name="ic_number" placeholder="12 digit IC" required maxlength="12" inputmode="numeric">
            @error('ic_number')
            <span style="font-size:0.75rem;color:#C62828;margin-top:0.25rem;display:block;">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="add_phone">No. Telefon *</label>
            <input type="tel" class="form-input" id="add_phone" name="phone" placeholder="0123456789" required maxlength="15" inputmode="numeric">
            @error('phone')
            <span style="font-size:0.75rem;color:#C62828;margin-top:0.25rem;display:block;">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="add_email">Emel</label>
            <input type="email" class="form-input" id="add_email" name="email" placeholder="email@contoh.com">
            @error('email')
            <span style="font-size:0.75rem;color:#C62828;margin-top:0.25rem;display:block;">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label class="form-label" for="add_password">Kata Laluan *</label>
            <input type="password" class="form-input" id="add_password" name="password" placeholder="Sekurang-kurangnya 8 aksara" required minlength="8">
            @error('password')
            <span style="font-size:0.75rem;color:#C62828;margin-top:0.25rem;display:block;">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" class="btn-primary" onclick="return confirm('Pastikan maklumat ahli ini betul?')">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            Daftarkan Ahli
        </button>
    </form>
</div>

@if($links->count() > 0)
<div class="card">
    <div class="card-header">Senarai Pautan</div>
    @foreach($links as $link)
    <div class="list-item">
        <div class="list-icon" style="background: {{ $link->isValid() ? '#2E7D32' : ($link->isUsed() ? '#0277BD' : '#F9A825') }};">
            @if($link->isUsed())
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            @elseif($link->isExpired())
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            @else
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" /></svg>
            @endif
        </div>
        <div class="list-content">
            <div class="list-title">{{ $link->phone ?: 'Pautan #' . $link->id }}</div>
            <div class="list-subtitle" style="font-size:0.6875rem;">
                @if($link->usedByMember)Digunakan oleh {{ $link->usedByMember->name }}
                @elseif($link->isExpired())Tamat tempoh
                @elseTamat: {{ $link->expires_at?->format('d/m/Y') }}@endif
            </div>
        </div>
        <div style="display: flex; gap: 4px; align-items: center;">
            @if($link->isValid())
            <a href="https://wa.me/{{ $link->phone }}?text={{ urlencode('Assalamualaikum! Sila daftar sebagai ahli kariah melalui pautan ini: ' . url('/register/' . $link->token) . ' (pautan sah selama 7 hari)') }}" target="_blank" class="btn-whatsapp-sm" title="Hantar WhatsApp">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:14px;height:14px;"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            </a>
            <button class="btn-copy" onclick="copyLink('{{ url('/register/' . $link->token) }}')" title="Salin Pautan">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9.75a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" /></svg>
            </button>
            <form method="POST" action="{{ route('admin.magic-links.delete', $link->id) }}" onsubmit="return confirm('Padam pautan ini?');" style="margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger-sm" title="Padam">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                </button>
            </form>
            @elseif($link->isUsed())
            <span class="badge badge-info" style="font-size:0.625rem;">Digunakan</span>
            @else
            <span class="badge badge-warning" style="font-size:0.625rem;">Tamat</span>
            @endif
        </div>
    </div>
    @endforeach
</div>
@else
<div class="card"><div class="empty-state">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" /></svg>
    <p>Tiada pautan pendaftaran lagi</p>
</div></div>
@endif
@endsection

@push('styles')
<style>
.generated-card { border-color: var(--success); background: #F1F8E9; }
.generated-phone { display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; font-weight: 600; color: var(--gray-900); margin-bottom: 0.5rem; }
.generated-phone svg { width: 18px; height: 18px; color: var(--primary-light); }
.generated-url { font-size: 0.75rem; color: var(--gray-500); background: #fff; padding: 0.5rem 0.75rem; border-radius: 8px; border: 1px solid var(--gray-200); word-break: break-all; }
.btn-whatsapp {
    display: inline-flex; align-items: center; justify-content: center; gap: 0.375rem;
    flex: 1; padding: 0.625rem 0.75rem;
    background: #25D366; color: #fff; border: none; border-radius: 10px;
    font-family: 'Poppins', sans-serif; font-size: 0.8125rem; font-weight: 600;
    text-decoration: none; cursor: pointer; transition: all 0.2s;
}
.btn-whatsapp:active { transform: scale(0.97); opacity: 0.9; }
.btn-copy-lg {
    display: inline-flex; align-items: center; justify-content: center; gap: 0.375rem;
    padding: 0.625rem 0.875rem;
    background: var(--white); color: var(--info); border: 2px solid #E3F2FD; border-radius: 10px;
    font-family: 'Poppins', sans-serif; font-size: 0.8125rem; font-weight: 600;
    cursor: pointer; transition: all 0.2s; white-space: nowrap;
}
.btn-copy-lg:active { transform: scale(0.97); }
.btn-copy-lg svg { width: 16px; height: 16px; }
.btn-whatsapp-sm {
    display: inline-flex; align-items: center; justify-content: center;
    width: 28px; height: 28px; border-radius: 6px;
    background: #E8F5E9; color: #25D366;
    border: none; cursor: pointer; transition: all 0.2s; flex-shrink: 0; text-decoration: none;
}
.btn-whatsapp-sm:active { transform: scale(0.9); }
</style>
@endpush

@push('styles')
<script>
function toggleAddForm() {
    var form = document.getElementById('addFormCard');
    var btn = document.getElementById('toggleAddBtn');
    if (form.style.display === 'none') {
        form.style.display = 'block';
        btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg> Tutup';
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } else {
        form.style.display = 'none';
        btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg> Tambah';
    }
}

function copyGenLink() {
    var url = document.getElementById('genUrl').textContent;
    navigator.clipboard.writeText(url).then(function() {
        showToast('Pautan berjaya disalin!');
    });
}

function copyLink(url) {
    navigator.clipboard.writeText(url).then(function() {
        showToast('Pautan berjaya disalin!');
    });
}

function showToast(msg) {
    var toast = document.createElement('div');
    toast.textContent = msg;
    toast.style.cssText = 'position:fixed;bottom:80px;left:50%;transform:translateX(-50%);background:#1B5E20;color:#fff;padding:0.625rem 1.25rem;border-radius:8px;font-size:0.8125rem;font-weight:500;z-index:9999;box-shadow:0 4px 12px rgba(0,0,0,0.2);';
    document.body.appendChild(toast);
    setTimeout(function() { toast.remove(); }, 2000);
}
</script>
@endpush
