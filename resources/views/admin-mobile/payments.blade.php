@extends('admin-mobile.layout')
@section('title', 'Pembayaran')
@section('header')
<div class="header-row">
    <div>
        <div class="header-title">Pembayaran</div>
        <div class="header-subtitle">{{ $masjid->name ?? '' }}</div>
    </div>
    <div class="header-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
</div>
@endsection
@section('content')
@if(session('success'))
<div class="alert-success" style="background: #E8F5E9; color: #2E7D32; padding: 0.75rem 1rem; border-radius: 12px; font-size: 0.8125rem; font-weight: 500; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
    {{ session('success') }}
</div>
@endif

<div class="card">
    <div class="card-header">Cari Ahli</div>
    <div class="search-wrap">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;color:var(--gray-400);pointer-events:none;"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
        <input type="text" class="form-input" id="searchInput" placeholder="Taip nama ahli..." style="padding-left:2.5rem;" oninput="searchMember()">
    </div>
    <div id="searchResults"></div>
</div>

@if(isset($selectedMember))
<div class="card" style="border-color: var(--primary-accent);">
    <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:1rem;">
        <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#0277BD,#039BE5);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:22px;height:22px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
        </div>
        <div>
            <div style="font-size:1rem;font-weight:600;">{{ $selectedMember->name }}</div>
            <div style="font-size:0.75rem;color:var(--gray-500);">{{ $selectedMember->member_id }} &middot; {{ $selectedMember->phone ?? '-' }}</div>
        </div>
    </div>

    @if($unpaidFees->count() > 0)
    <div style="font-size:0.8125rem;font-weight:600;color:var(--gray-700);margin-bottom:0.75rem;">Yuran Belum Dibayar</div>
    <div id="feeSelectionInfo" style="display:none;padding:0.625rem;background:#E8F5E9;border-radius:10px;margin-bottom:0.75rem;font-size:0.8125rem;color:#2E7D32;font-weight:500;"></div>
    @foreach($unpaidFees as $fee)
    <div class="fee-row" id="fee-{{ $fee->id }}" style="display:flex;align-items:center;gap:0.75rem;padding:0.75rem;border:2px solid var(--gray-200);border-radius:12px;margin-bottom:0.5rem;cursor:pointer;transition:all 0.2s;" onclick="toggleFee({{ $fee->id }}, {{ $fee->amount }}, '{{ $fee->invoice_number }}')">
        <div class="fee-checkbox" id="check-{{ $fee->id }}" style="width:22px;height:22px;border-radius:6px;border:2px solid var(--gray-300);display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:all 0.2s;">
        </div>
        <div style="flex:1;min-width:0;">
            <div style="font-size:0.875rem;font-weight:500;">{{ $fee->invoice_number }}</div>
            <div style="font-size:0.6875rem;color:var(--gray-500);">Tutup: {{ $fee->due_date?->format('d/m/Y') ?? '-' }}</div>
        </div>
        <div style="font-size:0.9375rem;font-weight:700;color:#E65100;">RM {{ number_format($fee->amount, 2) }}</div>
    </div>
    @endforeach

    <div id="paymentSection" style="display:none;margin-top:1rem;padding-top:1rem;border-top:2px solid var(--gray-100);">
        <div style="padding:0.875rem;background:linear-gradient(135deg,#E8F5E9 0%,#C8E6C9 100%);border-radius:12px;margin-bottom:1rem;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.5rem;">
                <div style="font-size:0.75rem;color:#2E7D32;font-weight:500;">Jumlah Dibayar</div>
                <div style="font-size:0.75rem;color:#2E7D32;font-weight:500;"><span id="selectedCount">0</span> bulan</div>
            </div>
            <div style="font-size:1.75rem;font-weight:700;color:#1B5E20;" id="payAmount">RM 0.00</div>
            <div style="font-size:0.6875rem;color:#2E7D32;margin-top:0.375rem;" id="payInvoice"></div>
        </div>

        <div style="font-size:0.8125rem;font-weight:600;color:var(--gray-700);margin-bottom:0.5rem;">Kaedah Pembayaran</div>
        <div style="display:flex;gap:0.5rem;margin-bottom:1rem;">
            <button type="button" class="method-btn active" id="btnCash" onclick="setMethod('cash')">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" /></svg>
                Tunai
            </button>
            <button type="button" class="method-btn" id="btnQR" onclick="setMethod('qr')">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z" /></svg>
                QR Scan
            </button>
        </div>

        <div id="cashSection">
            <form method="POST" action="{{ route('admin.payments.process') }}" id="cashForm">
                @csrf
                <input type="hidden" name="member_id" value="{{ $selectedMember->id }}">
                <input type="hidden" name="fee_ids" id="formFeeIds" value="">
                <input type="hidden" name="amount" id="formAmount" value="">
                <input type="hidden" name="payment_method" value="manual">
                <input type="hidden" name="payment_id" id="formPaymentId" value="">
                <button type="submit" style="background:linear-gradient(135deg,var(--primary) 0%,var(--primary-accent) 100%);color:#fff;border:none;border-radius:12px;padding:0.875rem;width:100%;font-family:'Poppins',sans-serif;font-size:0.9375rem;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:0.5rem;" onclick="return confirm('Pastikan pembayaran ini betul?')">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                    Sahkan Pembayaran Tunai
                </button>
            </form>
        </div>

        <div id="qrSection" style="display:none;">
            @if($qrCodeUrl)
            <div style="text-align:center;padding:1.25rem;background:#fff;border:2px solid var(--gray-200);border-radius:16px;margin-bottom:1rem;">
                <div style="font-size:0.8125rem;font-weight:600;color:var(--gray-700);margin-bottom:0.75rem;">Tunjukkan QR ini kepada ahli</div>
                <img src="{{ $qrCodeUrl }}" style="max-width:250px;width:100%;border-radius:12px;" alt="QR Code Pembayaran">
                @if($setting && $setting->bank_name)
                <div style="margin-top:0.75rem;font-size:0.75rem;color:var(--gray-500);">{{ $setting->bank_name }} &middot; {{ $setting->bank_account_number ?? '' }}</div>
                @endif
            </div>
            @else
            <div style="text-align:center;padding:1.25rem;background:#FFF3E0;border:2px solid #FFB74D;border-radius:16px;margin-bottom:1rem;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:32px;height:32px;color:#E65100;margin-bottom:0.5rem;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" /></svg>
                <div style="font-size:0.875rem;font-weight:600;color:#E65100;">Tiada QR Code</div>
                <div style="font-size:0.75rem;color:#BF360C;">Muat naik QR di Profil terlebih dahulu</div>
            </div>
            @endif

            <div style="display:flex;gap:0.75rem;">
                <form method="POST" action="{{ route('admin.payments.qr-confirm') }}" style="flex:1;" id="qrConfirmForm" onsubmit="return confirm('Sahkan pembayaran ini telah berjaya?')">
                    @csrf
                    <input type="hidden" name="member_id" value="{{ $selectedMember->id }}">
                    <input type="hidden" name="fee_ids" id="qrFeeIds" value="">
                    <input type="hidden" name="amount" id="qrAmount" value="">
                    <input type="hidden" name="payment_id" id="qrPaymentId" value="">
                    <button type="submit" style="width:100%;padding:0.875rem;background:linear-gradient(135deg,#2E7D32,#4CAF50);color:#fff;border:none;border-radius:12px;font-family:'Poppins',sans-serif;font-size:0.9375rem;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:0.5rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        Pembayaran Berjaya
                    </button>
                </form>
                <button type="button" onclick="cancelQR()" style="flex:0 0 auto;padding:0.875rem 1.25rem;background:linear-gradient(135deg,#C62828,#E53935);color:#fff;border:none;border-radius:12px;font-family:'Poppins',sans-serif;font-size:0.9375rem;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:0.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:20px;height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    Batal
                </button>
            </div>
        </div>
    </div>
    @else
    <div style="text-align:center;padding:1.5rem 0;color:var(--gray-400);">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:36px;height:36px;margin-bottom:0.5rem;opacity:0.5;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        <div style="font-size:0.875rem;font-weight:500;">Tiada yuran belum dibayar</div>
    </div>
    @endif
</div>
@endif

<div class="card">
    <div class="card-header">Rekod Pembayaran Terkini</div>
    @if($recentPayments->count() > 0)
    @foreach($recentPayments as $payment)
    <div class="list-item" style="align-items:flex-start;">
        <div class="list-icon" style="background: {{ $payment->status === 'completed' ? '#2E7D32' : ($payment->status === 'pending' ? '#F9A825' : '#C62828') }};">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $payment->status === 'completed' ? 'M4.5 12.75l6 6 9-13.5' : 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z' }}" /></svg>
        </div>
        <div class="list-content">
            <div class="list-title">{{ $payment->member->name ?? 'Ahli' }}</div>
            <div class="list-subtitle">{{ $payment->payment_date?->format('d/m/Y') ?? '-' }}</div>
            <div style="margin-top:0.25rem;">
                @if($payment->payment_method === 'qr_payment')
                <span style="display:inline-flex;align-items:center;gap:0.25rem;padding:0.125rem 0.5rem;background:#E3F2FD;color:#1565C0;border-radius:6px;font-size:0.6875rem;font-weight:600;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:10px;height:10px;"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5z" /></svg>
                    QR Payment
                </span>
                @elseif($payment->payment_method === 'bank_transfer')
                <span style="display:inline-flex;align-items:center;gap:0.25rem;padding:0.125rem 0.5rem;background:#F3E5F5;color:#7B1FA2;border-radius:6px;font-size:0.6875rem;font-weight:600;">
                    Bank Transfer
                </span>
                @elseif($payment->payment_method === 'affanpay')
                <span style="display:inline-flex;align-items:center;gap:0.25rem;padding:0.125rem 0.5rem;background:#FFF3E0;color:#E65100;border-radius:6px;font-size:0.6875rem;font-weight:600;">
                    Online
                </span>
                @else
                <span style="display:inline-flex;align-items:center;gap:0.25rem;padding:0.125rem 0.5rem;background:#F5F5F5;color:#616161;border-radius:6px;font-size:0.6875rem;font-weight:600;">
                    Tunai
                </span>
                @endif
            </div>
        </div>
        <div style="text-align:right;">
            <div class="list-amount" style="color: {{ $payment->status === 'completed' ? '#2E7D32' : '#E65100' }}">RM {{ number_format($payment->amount, 2) }}</div>
            <div style="margin-top:0.25rem;"><span class="badge {{ $payment->status === 'completed' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($payment->status) }}</span></div>
            @if($payment->status === 'completed' && $payment->member?->phone)
            @php
                $phone = $payment->member->phone;
                $phone = preg_replace('/^0/', '60', $phone);
                $phone = preg_replace('/[^0-9]/', '', $phone);
                $waMsg = "━━━━━━━━━━━━━━━━━\n";
                $waMsg .= "🧾 *RESIT PEMBAYARAN*\n";
                $waMsg .= "━━━━━━━━━━━━━━━━━\n\n";
                $waMsg .= "👤 *" . $payment->member->name . "*\n";
                $waMsg .= "📋 No. Resit: *" . $payment->payment_id . "*\n";
                $waMsg .= "📅 Tarikh: " . $payment->payment_date?->format('d/m/Y H:i') . "\n";
                $waMsg .= "💰 Jumlah: *RM " . number_format($payment->amount, 2) . "*\n";
                $waMsg .= "💳 Kaedah: " . ucfirst(str_replace('_', ' ', $payment->payment_method)) . "\n\n";
                $waMsg .= "━━━━━━━━━━━━━━━━━\n";
                $waMsg .= "Terima kasih 🙏";
            @endphp
            <a href="https://wa.me/{{ $phone }}?text={{ urlencode($waMsg) }}" target="_blank" style="display:inline-flex;align-items:center;gap:0.25rem;margin-top:0.375rem;padding:0.25rem 0.5rem;background:#25D366;color:#fff;border-radius:6px;font-size:0.625rem;font-weight:600;text-decoration:none;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" style="width:12px;height:12px;"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Hantar Resit
            </a>
            @endif
            @if($payment->status === 'completed')
            <a href="{{ route('admin.payments.receipt', $payment->payment_id) }}" target="_blank" style="display:inline-flex;align-items:center;gap:0.25rem;margin-top:0.375rem;padding:0.25rem 0.5rem;background:#1565C0;color:#fff;border-radius:6px;font-size:0.625rem;font-weight:600;text-decoration:none;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:12px;height:12px;"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                PDF
            </a>
            @endif
        </div>
    </div>
    @endforeach
    @else
    <div style="text-align:center;padding:1.5rem 0;color:var(--gray-400);font-size:0.875rem;">Tiada rekod pembayaran</div>
    @endif
</div>
@endsection

@push('styles')
<style>
.search-wrap { position: relative; margin-bottom: 0.5rem; }
.search-wrap svg { position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: var(--gray-400); pointer-events: none; }
.form-input { width: 100%; padding: 0.75rem 1rem; border: 2px solid var(--gray-200); border-radius: 12px; font-family: 'Poppins', sans-serif; font-size: 0.875rem; background: var(--white); color: var(--gray-900); }
.form-input:focus { outline: none; border-color: var(--primary-accent); }
.fee-row:hover, .fee-row.selected { border-color: var(--primary-accent) !important; background: #E8F5E9; }
.method-btn {
    flex: 1; display: flex; flex-direction: column; align-items: center; gap: 0.375rem;
    padding: 0.75rem; border: 2px solid var(--gray-200); border-radius: 12px;
    background: var(--white); cursor: pointer; transition: all 0.2s;
    font-family: 'Poppins', sans-serif; font-size: 0.8125rem; font-weight: 500; color: var(--gray-500);
}
.method-btn.active { border-color: var(--primary-accent); background: #E8F5E9; color: var(--primary-light); font-weight: 600; }
.method-btn:active { transform: scale(0.96); }
.method-btn svg { color: inherit; }
.search-result-item {
    display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem;
    border-radius: 10px; cursor: pointer; transition: background 0.2s;
}
.search-result-item:hover { background: var(--gray-100); }
</style>
@endpush

@push('styles')
<script>
var allMembers = {!! $membersJson !!};
var searchTimeout;
var selectedFees = {};

function searchMember() {
    clearTimeout(searchTimeout);
    var q = document.getElementById('searchInput').value.toLowerCase().trim();
    var results = document.getElementById('searchResults');
    if (q.length < 2) { results.innerHTML = ''; return; }
    searchTimeout = setTimeout(function() {
        var found = allMembers.filter(function(m) {
            return m.name.toLowerCase().indexOf(q) > -1 || m.member_id.toLowerCase().indexOf(q) > -1;
        }).slice(0, 10);
        if (found.length === 0) {
            results.innerHTML = '<div style="text-align:center;padding:1rem;color:var(--gray-400);font-size:0.8125rem;">Tiada ahli dijumpai</div>';
        } else {
            results.innerHTML = found.map(function(m) {
                return '<a href="{{ url("/admin-mobile/pembayaran/ahli") }}/' + m.id + '" class="search-result-item">' +
                    '<div style="width:36px;height:36px;border-radius:10px;background:#0277BD;display:flex;align-items:center;justify-content:center;flex-shrink:0;">' +
                    '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;height:18px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg></div>' +
                    '<div><div style="font-size:0.875rem;font-weight:500;">' + m.name + '</div>' +
                    '<div style="font-size:0.6875rem;color:var(--gray-500);">' + m.member_id + '</div></div></a>';
            }).join('');
        }
    }, 300);
}

function toggleFee(feeId, amount, invoice) {
    if (selectedFees[feeId]) {
        delete selectedFees[feeId];
        document.getElementById('fee-' + feeId).style.borderColor = 'var(--gray-200)';
        document.getElementById('fee-' + feeId).style.background = 'transparent';
        document.getElementById('check-' + feeId).style.borderColor = 'var(--gray-300)';
        document.getElementById('check-' + feeId).innerHTML = '';
    } else {
        selectedFees[feeId] = { amount: amount, invoice: invoice };
        document.getElementById('fee-' + feeId).style.borderColor = 'var(--primary-accent)';
        document.getElementById('fee-' + feeId).style.background = '#E8F5E9';
        document.getElementById('check-' + feeId).style.borderColor = 'var(--primary-accent)';
        document.getElementById('check-' + feeId).style.background = 'var(--primary-accent)';
        document.getElementById('check-' + feeId).innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="white" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>';
    }
    updatePaymentSummary();
}

function setMethod(method) {
    document.getElementById('btnCash').classList.toggle('active', method === 'cash');
    document.getElementById('btnQR').classList.toggle('active', method === 'qr');
    document.getElementById('cashSection').style.display = method === 'cash' ? 'block' : 'none';
    document.getElementById('qrSection').style.display = method === 'qr' ? 'block' : 'none';
}

function cancelQR() {
    setMethod('cash');
}

function updatePaymentSummary() {
    var keys = Object.keys(selectedFees);
    var total = 0;
    var invoices = [];
    keys.forEach(function(id) {
        total += parseFloat(selectedFees[id].amount);
        invoices.push(selectedFees[id].invoice);
    });

    var section = document.getElementById('paymentSection');
    var info = document.getElementById('feeSelectionInfo');

    if (keys.length > 0) {
        section.style.display = 'block';
        info.style.display = 'block';
        info.textContent = keys.length + ' bulan dipilih';
        document.getElementById('payAmount').textContent = 'RM ' + total.toFixed(2);
        document.getElementById('selectedCount').textContent = keys.length;
        
        var invoiceText = '';
        if (invoices.length <= 3) {
            invoiceText = invoices.join(', ');
        } else {
            invoiceText = invoices.slice(0, 3).join(', ') + ' +' + (invoices.length - 3) + ' lagi';
        }
        document.getElementById('payInvoice').textContent = invoiceText;
        
        var feeIds = keys.join(',');
        var payId = 'PAY-' + Date.now();

        document.getElementById('formFeeIds').value = feeIds;
        document.getElementById('formAmount').value = total;
        document.getElementById('formPaymentId').value = payId;

        document.getElementById('qrFeeIds').value = feeIds;
        document.getElementById('qrAmount').value = total;
        document.getElementById('qrPaymentId').value = payId;
    } else {
        section.style.display = 'none';
        info.style.display = 'none';
    }
}
</script>
@endpush
