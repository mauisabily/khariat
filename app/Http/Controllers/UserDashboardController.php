<?php

namespace App\Http\Controllers;

use App\Models\Dependent;
use App\Models\Fee;
use App\Models\MasjidSetting;
use App\Models\Member;
use App\Models\Payment;
use App\Services\AffanPayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserDashboardController extends Controller
{
    private function getMember()
    {
        $user = Auth::user();
        return Member::where('email', $user->email)->first();
    }

    private function checkChildExpiry()
    {
        $member = $this->getMember();
        if (!$member) return;

        $setting = MasjidSetting::where('masjid_id', $member->masjid_id)->first();
        if (!$setting || !$setting->dep_child) return;

        $maxAge = $setting->dep_child_max_age;

        $member->dependents()
            ->where('relationship', 'child')
            ->where('approval_status', 'approved')
            ->where('status', 'active')
            ->whereNotNull('date_of_birth')
            ->get()
            ->filter(function ($dep) use ($maxAge) {
                return $dep->date_of_birth->age >= $maxAge;
            })
            ->each(function ($dep) {
                $dep->update([
                    'approval_status' => 'expired',
                    'status' => 'inactive',
                    'notes' => 'Tamat tempoh tanggungan (melepasi had umur ' . now()->year . ')',
                ]);
            });
    }

    public function index()
    {
        $user = Auth::user();
        $member = $this->getMember();
        $this->checkChildExpiry();

        $data = [
            'user' => $user,
            'member' => $member,
            'masjid' => $member?->masjid,
            'dependentsCount' => 0,
            'pendingFeesCount' => 0,
            'pendingFeesAmount' => 0,
            'totalPaid' => 0,
            'recentPayments' => collect(),
            'activeMenu' => 'home',
        ];

        if ($member) {
            $data['dependentsCount'] = $member->dependents()->where('approval_status', 'approved')->where('status', 'active')->count();
            $data['pendingFeesCount'] = $member->fees()->where('status', 'unpaid')->count();
            $data['pendingFeesAmount'] = (float) $member->fees()->where('status', 'unpaid')->sum('amount');
            $data['totalPaid'] = (float) $member->payments()->where('status', 'completed')->sum('amount');
            $data['recentPayments'] = $member->payments()
                ->with('fee')
                ->latest('payment_date')
                ->limit(5)
                ->get();
        }

        return view('user.dashboard', $data);
    }

    public function profile()
    {
        $user = Auth::user();
        $member = $this->getMember();

        return view('user.profile', [
            'user' => $user,
            'member' => $member,
            'masjid' => $member?->masjid,
            'activeMenu' => 'profile',
        ]);
    }

    public function dependents()
    {
        $member = $this->getMember();
        $this->checkChildExpiry();

        $dependents = $member ? $member->dependents()->latest()->get() : collect();

        $setting = null;
        if ($member) {
            $setting = MasjidSetting::where('masjid_id', $member->masjid_id)->first();
        }

        return view('user.dependents', [
            'member' => $member,
            'dependents' => $dependents,
            'setting' => $setting,
            'activeMenu' => 'dependents',
        ]);
    }

    public function storeDependent(Request $request)
    {
        $member = $this->getMember();
        if (!$member) {
            return redirect()->route('user.dependents')->with('error', 'Akaun ahli tidak dijumpai.');
        }

        $setting = MasjidSetting::where('masjid_id', $member->masjid_id)->first();

        $request->validate([
            'name' => 'required|string|max:255',
            'ic_number' => 'required|string|size:12',
            'relationship' => 'required|in:spouse,child,parent,sibling',
            'date_of_birth' => 'nullable|date|before:today',
        ]);

        $exists = Dependent::where('member_id', $member->id)
            ->where('ic_number', $request->ic_number)
            ->whereNull('deleted_at')
            ->exists();

        if ($exists) {
            return redirect()->route('user.dependents')->with('error', 'Tanggungan dengan nombor IC ini telah pun didaftarkan.');
        }

        if ($request->relationship === 'spouse' && $setting && !$setting->dep_spouse) {
            return redirect()->route('user.dependents')->with('error', 'Tanggungan pasangan tidak dibenarkan oleh kariah ini.');
        }

        if ($request->relationship === 'child' && $setting && !$setting->dep_child) {
            return redirect()->route('user.dependents')->with('error', 'Tanggungan anak tidak dibenarkan oleh kariah ini.');
        }

        if ($request->relationship === 'parent' && $setting && !$setting->dep_parent) {
            return redirect()->route('user.dependents')->with('error', 'Tanggungan ibu/bapa tidak dibenarkan oleh kariah ini.');
        }

        if ($request->relationship === 'sibling' && $setting && !$setting->dep_sibling) {
            return redirect()->route('user.dependents')->with('error', 'Tanggungan adik/beradik tidak dibenarkan oleh kariah ini.');
        }

        if ($request->relationship === 'child' && $request->date_of_birth && $setting) {
            $age = \Carbon\Carbon::parse($request->date_of_birth)->age;
            if ($age > $setting->dep_child_max_age) {
                return redirect()->route('user.dependents')->with('error', 'Anak telah melepasi had umur tanggungan (' . $setting->dep_child_max_age . ' tahun).');
            }
        }

        Dependent::create([
            'member_id' => $member->id,
            'name' => $request->name,
            'ic_number' => $request->ic_number,
            'relationship' => $request->relationship,
            'date_of_birth' => $request->date_of_birth,
            'status' => 'active',
            'approval_status' => 'pending',
        ]);

        return redirect()->route('user.dependents')->with('success', 'Permohonan tanggungan berjaya dihantar. Menunggu kelulusan admin.');
    }

    public function payments()
    {
        $member = $this->getMember();

        $unpaidFees = collect();
        $verifiedPayments = collect();
        $pendingPayments = collect();

        if ($member) {
            $unpaidFees = Fee::where('member_id', $member->id)
                ->where('status', 'unpaid')
                ->get();

            $verifiedPayments = $member->payments()
                ->with('fee')
                ->where('status', 'completed')
                ->latest('payment_date')
                ->get();

            $pendingPayments = $member->payments()
                ->with('fee')
                ->where('status', 'pending')
                ->latest('payment_date')
                ->get();
        }

        return view('user.payments', [
            'member' => $member,
            'unpaidFees' => $unpaidFees,
            'verifiedPayments' => $verifiedPayments,
            'pendingPayments' => $pendingPayments,
            'activeMenu' => 'payments',
        ]);
    }

    public function payOnline(Request $request)
    {
        $member = $this->getMember();
        if (!$member) {
            return redirect()->route('user.payments')->with('error', 'Akaun ahli tidak dijumpai.');
        }

        $feeIds = array_map('intval', explode(',', $request->fee_ids));
        $totalAmount = (float) $request->amount;

        $fees = Fee::whereIn('id', $feeIds)
            ->where('member_id', $member->id)
            ->where('status', 'unpaid')
            ->get();

        if ($fees->isEmpty()) {
            return redirect()->route('user.payments')->with('error', 'Tiada yuran dipilih untuk dibayar.');
        }

        $invoiceNumbers = $fees->pluck('invoice_number')->implode(', ');

        $affanpay = new AffanPayService();

        $bill = $affanpay->createBill([
            'name' => 'Yuran Kariah - ' . $invoiceNumbers,
            'description' => 'Pembayaran yuran untuk ' . $member->name . ' (' . $fees->count() . ' bulan)',
            'amount' => number_format($totalAmount, 2, '.', ''),
            'customer_name' => $member->name,
            'customer_email' => $member->email ?? $member->name . '@khairat.local',
            'customer_phone' => $member->phone ?? '',
            'external_ref' => 'PAY-' . $member->id . '-' . time(),
            'redirect_url' => config('services.affanpay.redirect_url', url('/user/pembayaran')),
            'callback_url' => config('services.affanpay.callback_url', url('/api/payment/affanpay/callback')),
        ]);

        if ($bill && isset($bill['url'])) {
            $payment = Payment::create([
                'payment_id' => $bill['external_ref'] ?? 'AFF-' . time(),
                'member_id' => $member->id,
                'fee_id' => null,
                'amount' => $totalAmount,
                'payment_method' => 'affanpay',
                'payment_date' => now(),
                'status' => 'pending',
                'reference_number' => $bill['id'] ?? null,
                'notes' => 'Pembayaran ' . $fees->count() . ' bulan: ' . $invoiceNumbers,
            ]);

            foreach ($fees as $fee) {
                $fee->update([
                    'status' => 'paid',
                    'paid_amount' => $fee->amount,
                    'paid_date' => now(),
                ]);
            }

            return redirect($bill['url']);
        }

        return redirect()->route('user.payments')->with('error', 'Gagal menjana bil pembayaran. Sila cuba lagi.');
    }

    public function paymentCallback(Request $request)
    {
        $billId = $request->query('bill_id') ?? $request->input('bill_id');

        if (!$billId) {
            return response()->json(['error' => 'No bill_id provided'], 400);
        }

        $affanpay = new AffanPayService();
        $result = $affanpay->requery($billId);

        if (!$result || !isset($result['data']['payments'])) {
            return response()->json(['error' => 'Unable to requery payment'], 400);
        }

        foreach ($result['data']['payments'] as $payment) {
            if (($payment['status_code'] ?? 0) == 1) {
                $existingPayment = Payment::where('reference_number', $billId)
                    ->where('status', 'pending')
                    ->first();

                if ($existingPayment) {
                    $existingPayment->update([
                        'status' => 'completed',
                        'gateway_response' => $payment,
                    ]);

                    $fee = Fee::find($existingPayment->fee_id);
                    if ($fee) {
                        $fee->update([
                            'status' => 'completed',
                            'paid_amount' => $existingPayment->amount,
                            'paid_date' => now(),
                        ]);
                    }
                }
            }
        }

        return response()->json(['success' => true]);
    }

    public function changePassword()
    {
        $user = Auth::user();

        return view('user.change-password', [
            'action' => route('user.change-password.update'),
            'backUrl' => route('user.profile'),
            'activeMenu' => 'profile',
        ]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->route('user.change-password')->with('error', 'Kata laluan semasa tidak betul.');
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('user.profile')->with('success', 'Kata laluan berjaya ditukar.');
    }
}
