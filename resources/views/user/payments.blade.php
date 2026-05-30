@extends('user.layout')
@section('title', 'Pembayaran')
@section('header')
<div class="header-row">
    <div>
        <div class="header-title">Pembayaran</div>
        <div class="header-subtitle">{{ $member->name ?? '' }}</div>
    </div>
    <div class="header-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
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

@if($unpaidFees->count() > 0)
<div class="card" style="border-color: #FFE082;">
    <div class="card-header" style="color:#E65100;">Yuran Belum Dibayar ({{ $unpaidFees->count() }})</div>
    <div id="feeSelectionInfo" style="display:none;padding:0.625rem;background:#E8F5E9;border-radius:10px;margin-bottom:0.75rem;font-size:0.8125rem;color:#2E7D32;font-weight:500;"></div>
    @foreach($unpaidFees as $fee)
    <div class="user-fee-row" id="fee-{{ $fee->id }}" style="padding:0.875rem;border:2px solid var(--gray-200);border-radius:12px;margin-bottom:0.5rem;cursor:pointer;transition:all 0.2s;" onclick="toggleFee({{ $fee->id }}, {{ $fee->amount }}, '{{ $fee->invoice_number }}')">
        <div style="display:flex;align-items:center;gap:0.75rem;">
            <div class="fee-checkbox" id="check-{{ $fee->id }}" style="width:22px;height:22px;border-radius:6px;border:2px solid var(--gray-300);display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:all 0.2s;"></div>
            <div style="flex:1;">
                <div style="font-size:0.875rem;font-weight:600;">{{ $fee->invoice_number }}</div>
                <div style="font-size:0.6875rem;color:var(--gray-500);">Tutup: {{ $fee->due_date?->format('d/m/Y') ?? '-' }}</div>
            </div>
            <div style="font-size:1.125rem;font-weight:700;color:#E65100;">RM {{ number_format($fee->amount, 2) }}</div>
        </div>
    </div>
    @endforeach

    <div id="paymentSection" style="display:none;margin-top:1rem;">
        <div style="padding:0.875rem;background:linear-gradient(135deg,#E8F5E9 0%,#C8E6C9 100%);border-radius:12px;margin-bottom:0.75rem;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.5rem;">
                <div style="font-size:0.75rem;color:#2E7D32;font-weight:500;">Jumlah Dibayar</div>
                <div style="font-size:0.75rem;color:#2E7D32;font-weight:500;"><span id="selectedCount">0</span> bulan</div>
            </div>
            <div style="font-size:1.5rem;font-weight:700;color:#1B5E20;" id="payAmount">RM 0.00</div>
            <div style="font-size:0.6875rem;color:#2E7D32;margin-top:0.375rem;" id="payInvoice"></div>
        </div>

        <form method="POST" action="{{ route('user.payments.pay-online') }}" style="margin:0;" onsubmit="return confirm('Bayar RM ' + document.getElementById('payAmount').textContent.replace('RM ', '') + ' sekarang?')">
            @csrf
            <input type="hidden" name="fee_ids" id="formFeeIds" value="">
            <input type="hidden" name="amount" id="formAmount" value="">
            <button type="submit" style="display:flex;align-items:center;justify-content:center;gap:0.375rem;width:100%;padding:0.625rem;background:linear-gradient(135deg,#0D3B12 0%,#4CAF50 100%);color:#fff;border:none;border-radius:10px;font-family:'Poppins',sans-serif;font-size:0.8125rem;font-weight:600;cursor:pointer;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" /></svg>
                Bayar Sekarang
            </button>
        </form>
    </div>
</div>
@else
<div class="card">
    <div class="empty-state" style="text-align:center;padding:2rem 1rem;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:48px;height:48px;margin-bottom:0.75rem;color:var(--gray-300);"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        <div style="font-size:0.9375rem;font-weight:500;color:var(--gray-700);">Tiada yuran belum dibayar</div>
        <div style="font-size:0.75rem;color:var(--gray-400);margin-top:0.25rem;">Semua yuran telah diselesaikan</div>
    </div>
</div>
@endif

@if($verifiedPayments->count() > 0)
<div class="card">
    <div class="card-header">Sejarah Pembayaran</div>
    @foreach($verifiedPayments as $payment)
    <div class="list-item" style="align-items:flex-start;">
        <div class="list-icon" style="background: #2E7D32;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
        </div>
        <div class="list-content">
            <div class="list-title">{{ $payment->fee->invoice_number ?? 'Yuran' }}</div>
            <div class="list-subtitle">{{ $payment->payment_date?->format('d/m/Y') ?? '-' }}</div>
            <div style="margin-top:0.25rem;">
                @if($payment->payment_method === 'qr_payment')
                <span style="display:inline-flex;align-items:center;gap:0.25rem;padding:0.125rem 0.5rem;background:#E3F2FD;color:#1565C0;border-radius:6px;font-size:0.6875rem;font-weight:600;">QR Payment</span>
                @elseif($payment->payment_method === 'bank_transfer')
                <span style="display:inline-flex;align-items:center;gap:0.25rem;padding:0.125rem 0.5rem;background:#F3E5F5;color:#7B1FA2;border-radius:6px;font-size:0.6875rem;font-weight:600;">Bank Transfer</span>
                @elseif($payment->payment_method === 'affanpay')
                <span style="display:inline-flex;align-items:center;gap:0.25rem;padding:0.125rem 0.5rem;background:#FFF3E0;color:#E65100;border-radius:6px;font-size:0.6875rem;font-weight:600;">Online</span>
                @else
                <span style="display:inline-flex;align-items:center;gap:0.25rem;padding:0.125rem 0.5rem;background:#F5F5F5;color:#616161;border-radius:6px;font-size:0.6875rem;font-weight:600;">Tunai</span>
                @endif
            </div>
        </div>
        <div>
            <div class="list-amount" style="color: #2E7D32;">RM {{ number_format($payment->amount, 2) }}</div>
            <div style="text-align:right;"><span class="badge badge-success">Dibayar</span></div>
        </div>
    </div>
    @endforeach
</div>
@endif

@if($pendingPayments->count() > 0)
<div class="card">
    <div class="card-header">Menunggu Pengesahan</div>
    @foreach($pendingPayments as $payment)
    <div class="list-item">
        <div class="list-icon" style="background: #F9A825;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;color:#fff;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        </div>
        <div class="list-content">
            <div class="list-title">{{ $payment->fee->invoice_number ?? 'Yuran' }}</div>
            <div class="list-subtitle">{{ $payment->payment_date?->format('d/m/Y') ?? '-' }} &middot; {{ ucfirst($payment->payment_method ?? '-') }}</div>
        </div>
        <div>
            <div class="list-amount" style="color: #E65100;">RM {{ number_format($payment->amount, 2) }}</div>
            <div style="text-align:right;"><span class="badge badge-warning">Menunggu</span></div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection

@push('scripts')
<script>
var selectedFees = {};

function toggleFee(feeId, amount, invoice) {
    if (selectedFees[feeId]) {
        delete selectedFees[feeId];
        document.getElementById('fee-' + feeId).style.borderColor = 'var(--gray-200)';
        document.getElementById('fee-' + feeId).style.background = 'transparent';
        document.getElementById('check-' + feeId).style.borderColor = 'var(--gray-300)';
        document.getElementById('check-' + feeId).style.background = 'transparent';
        document.getElementById('check-' + feeId).innerHTML = '';
    } else {
        selectedFees[feeId] = { amount: amount, invoice: invoice };
        document.getElementById('fee-' + feeId).style.borderColor = '#4CAF50';
        document.getElementById('fee-' + feeId).style.background = '#E8F5E9';
        document.getElementById('check-' + feeId).style.borderColor = '#4CAF50';
        document.getElementById('check-' + feeId).style.background = '#4CAF50';
        document.getElementById('check-' + feeId).innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="white" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>';
    }
    updatePaymentSummary();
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
        
        document.getElementById('formFeeIds').value = keys.join(',');
        document.getElementById('formAmount').value = total;
    } else {
        section.style.display = 'none';
        info.style.display = 'none';
    }
}
</script>
@endpush
