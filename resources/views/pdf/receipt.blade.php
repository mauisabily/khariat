<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: sans-serif; font-size: 12px; color: #333; padding: 20px; }
        .receipt { max-width: 400px; margin: 0 auto; border: 2px dashed #1B5E20; padding: 20px; border-radius: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1B5E20; padding-bottom: 15px; }
        .header h1 { font-size: 18px; color: #1B5E20; margin-bottom: 5px; }
        .header p { font-size: 11px; color: #666; }
        .badge { display: inline-block; background: #1B5E20; color: #fff; padding: 4px 12px; border-radius: 20px; font-size: 10px; font-weight: bold; margin-top: 8px; }
        .row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dashed #e0e0e0; }
        .row:last-child { border-bottom: none; }
        .label { font-weight: 600; color: #555; }
        .value { font-weight: 600; color: #1B5E20; }
        .total { background: #E8F5E9; padding: 12px; border-radius: 8px; margin: 15px 0; text-align: center; }
        .total .amount { font-size: 24px; font-weight: 700; color: #1B5E20; }
        .footer { text-align: center; margin-top: 15px; padding-top: 15px; border-top: 2px solid #1B5E20; font-size: 10px; color: #888; }
        .watermark { text-align: center; margin-top: 10px; font-size: 9px; color: #aaa; }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <h1>{{ $masjid->name ?? 'MASJID' }}</h1>
            <p>{{ $masjid->address ?? '' }}</p>
            <p>{{ $masjid->phone ?? '' }} {{ $masjid->email ? '| ' . $masjid->email : '' }}</p>
            <div class="badge">RESIT RASMI</div>
        </div>

        <div class="row">
            <span class="label">No. Resit</span>
            <span class="value">{{ $payment->payment_id }}</span>
        </div>
        <div class="row">
            <span class="label">Nama Ahli</span>
            <span class="value">{{ $payment->member->name ?? '-' }}</span>
        </div>
        <div class="row">
            <span class="label">No. Ahli</span>
            <span class="value">{{ $payment->member->member_id ?? '-' }}</span>
        </div>
        <div class="row">
            <span class="label">Tarikh Bayar</span>
            <span class="value">{{ $payment->payment_date?->format('d/m/Y H:i') ?? '-' }}</span>
        </div>
        <div class="row">
            <span class="label">Kaedah</span>
            <span class="value">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</span>
        </div>
        <div class="row">
            <span class="label">Status</span>
            <span class="value" style="color: {{ $payment->status === 'completed' ? '#1B5E20' : '#E65100' }}">{{ ucfirst($payment->status) }}</span>
        </div>

        <div class="total">
            <div style="font-size:11px;color:#666;margin-bottom:4px;">JUMLAH DIBAYAR</div>
            <div class="amount">RM {{ number_format($payment->amount, 2) }}</div>
        </div>

        @if($payment->notes)
        <div style="font-size:10px;color:#888;text-align:center;margin-bottom:10px;">{{ $payment->notes }}</div>
        @endif

        <div class="footer">
            <p>Resit ini dijana secara automatik oleh sistem e-Kariah</p>
            <p>{{ now()->format('d/m/Y H:i:s') }}</p>
        </div>

        <div class="watermark">
            <p>e-Kariah Management System v1.0</p>
        </div>
    </div>
</body>
</html>
