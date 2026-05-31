<?php

namespace App\Http\Controllers;

use App\Models\Dependent;
use App\Models\Expense;
use App\Models\Fee;
use App\Models\MagicLink;
use App\Models\MasjidSetting;
use App\Models\Member;
use App\Models\Payment;
use App\Services\KutipanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminMobileController extends Controller
{
    private function getMasjid()
    {
        return Auth::user()->masjid;
    }

    public function index()
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();
        $members = $masjid ? $masjid->members : collect();

        $data = [
            'user' => $user,
            'masjid' => $masjid,
            'totalMembers' => $members->count(),
            'activeMembers' => $members->where('status', 'active')->count(),
            'deceasedMembers' => $members->where('status', 'deceased')->count(),
            'totalDependents' => 0,
            'pendingPayments' => 0,
            'totalRevenue' => 0,
            'totalExpenses' => 0,
            'recentPayments' => collect(),
            'recentMembers' => collect(),
            'activeMenu' => 'home',
        ];

        if ($masjid) {
            $memberIds = $members->pluck('id');
            $data['totalDependents'] = Dependent::whereIn('member_id', $memberIds)->where('approval_status', 'approved')->where('status', 'active')->count();
            $data['pendingPayments'] = Payment::whereIn('member_id', $memberIds)->where('status', 'pending')->count();
            $data['totalRevenue'] = (float) Payment::whereIn('member_id', $memberIds)->where('status', 'completed')->sum('amount');
            $data['totalExpenses'] = (float) Expense::where('masjid_id', $masjid->id)->sum('amount');
            $data['recentPayments'] = Payment::whereIn('member_id', $memberIds)
                ->with('member')
                ->latest('payment_date')
                ->limit(5)
                ->get();
            $data['recentMembers'] = $members->sortByDesc('created_at')->take(5);
        }

        return view('admin-mobile.dashboard', $data);
    }

    public function members()
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();
        $members = $masjid ? $masjid->members()->latest()->get() : collect();

        return view('admin-mobile.members', [
            'user' => $user,
            'masjid' => $masjid,
            'members' => $members,
            'activeMenu' => 'members',
        ]);
    }

    public function memberDependents($memberId)
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();

        $member = Member::where('id', $memberId)
            ->where('masjid_id', $masjid->id)
            ->firstOrFail();

        $dependents = Dependent::where('member_id', $member->id)
            ->latest()
            ->get();

        return view('admin-mobile.member-dependents', [
            'user' => $user,
            'masjid' => $masjid,
            'member' => $member,
            'dependents' => $dependents,
            'activeMenu' => 'members',
        ]);
    }

    public function approveDependent($id)
    {
        $masjid = $this->getMasjid();

        $dependent = Dependent::where('id', $id)
            ->whereHas('member', function ($q) use ($masjid) {
                $q->where('masjid_id', $masjid->id);
            })
            ->firstOrFail();

        $dependent->update(['approval_status' => 'approved']);

        return redirect()->back()->with('success', 'Tanggungan ' . $dependent->name . ' berjaya diluluskan.');
    }

    public function rejectDependent($id)
    {
        $masjid = $this->getMasjid();

        $dependent = Dependent::where('id', $id)
            ->whereHas('member', function ($q) use ($masjid) {
                $q->where('masjid_id', $masjid->id);
            })
            ->firstOrFail();

        $dependent->update(['approval_status' => 'rejected']);

        return redirect()->back()->with('success', 'Tanggungan ' . $dependent->name . ' telah ditolak.');
    }

    public function payments()
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();
        $members = collect();
        $recentPayments = collect();

        if ($masjid) {
            $memberIds = $masjid->members()->pluck('id');
            $members = $masjid->members()->select('id', 'name', 'member_id', 'phone')->get();
            $recentPayments = Payment::whereIn('member_id', $memberIds)
                ->with('member')
                ->latest('payment_date')
                ->limit(10)
                ->get();
        }

        $setting = MasjidSetting::where('masjid_id', $masjid?->id)->first();
        $qrCodeUrl = ($setting && $setting->qr_code_path) ? \Storage::disk('public')->url($setting->qr_code_path) : null;

        return view('admin-mobile.payments', [
            'user' => $user,
            'masjid' => $masjid,
            'members' => $members,
            'recentPayments' => $recentPayments,
            'membersJson' => $members->toJson(),
            'setting' => $setting,
            'qrCodeUrl' => $qrCodeUrl,
            'activeMenu' => 'payments',
        ]);
    }

    public function paymentsSearch($memberId)
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();

        $member = Member::where('id', $memberId)
            ->where('masjid_id', $masjid->id)
            ->firstOrFail();

        $unpaidFees = Fee::where('member_id', $member->id)
            ->where('status', 'unpaid')
            ->get();

        $recentPayments = Payment::where('member_id', $member->id)
            ->with('member')
            ->latest('payment_date')
            ->limit(10)
            ->get();

        $setting = MasjidSetting::where('masjid_id', $masjid->id)->first();
        $qrCodeUrl = ($setting && $setting->qr_code_path) ? \Storage::disk('public')->url($setting->qr_code_path) : null;

        return view('admin-mobile.payments', [
            'user' => $user,
            'masjid' => $masjid,
            'members' => $masjid->members()->select('id', 'name', 'member_id', 'phone')->get(),
            'selectedMember' => $member,
            'unpaidFees' => $unpaidFees,
            'recentPayments' => $recentPayments,
            'membersJson' => $masjid->members()->select('id', 'name', 'member_id')->get()->toJson(),
            'setting' => $setting,
            'qrCodeUrl' => $qrCodeUrl,
            'activeMenu' => 'payments',
        ]);
    }

    public function processPayment(Request $request)
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();

        $request->validate([
            'member_id' => 'required|exists:members,id',
            'fee_ids' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:manual,bank_transfer',
            'payment_id' => 'required|string',
        ]);

        $feeIds = array_map('intval', explode(',', $request->fee_ids));
        $member = Member::find($request->member_id);

        $payment = Payment::create([
            'payment_id' => $request->payment_id,
            'member_id' => $request->member_id,
            'fee_id' => null,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method === 'bank_transfer' ? 'bank_transfer' : 'manual',
            'payment_date' => now(),
            'status' => 'completed',
            'verified_by' => $user->id,
            'verified_at' => now(),
            'notes' => 'Pembayaran ' . count($feeIds) . ' bulan',
        ]);

        foreach ($feeIds as $feeId) {
            $fee = Fee::where('id', $feeId)
                ->where('member_id', $request->member_id)
                ->first();

            if ($fee) {
                $fee->update([
                    'status' => 'paid',
                    'paid_amount' => $fee->amount,
                    'paid_date' => now(),
                ]);
            }
        }

        return redirect()->route('admin.payments')->with('success', 'Pembayaran RM ' . number_format($request->amount, 2) . ' untuk ' . ($member->name ?? 'ahli') . ' berjaya direkodkan.');
    }

    public function confirmQrPayment(Request $request)
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();

        $request->validate([
            'member_id' => 'required|exists:members,id',
            'fee_ids' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
            'payment_id' => 'required|string',
        ]);

        $feeIds = array_map('intval', explode(',', $request->fee_ids));
        $member = Member::find($request->member_id);

        $payment = Payment::create([
            'payment_id' => $request->payment_id,
            'member_id' => $request->member_id,
            'fee_id' => null,
            'amount' => $request->amount,
            'payment_method' => 'qr_payment',
            'payment_date' => now(),
            'status' => 'completed',
            'verified_by' => $user->id,
            'verified_at' => now(),
            'notes' => 'Pembayaran QR - ' . count($feeIds) . ' bulan',
        ]);

        foreach ($feeIds as $feeId) {
            $fee = Fee::where('id', $feeId)
                ->where('member_id', $request->member_id)
                ->first();

            if ($fee) {
                $fee->update([
                    'status' => 'paid',
                    'paid_amount' => $fee->amount,
                    'paid_date' => now(),
                ]);
            }
        }

        return redirect()->route('admin.payments')->with('success', 'Pembayaran QR RM ' . number_format($request->amount, 2) . ' untuk ' . ($member->name ?? 'ahli') . ' berjaya direkodkan.');
    }

    public function showQR($memberId, $feeId)
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();

        $member = Member::where('id', $memberId)
            ->where('masjid_id', $masjid->id)
            ->firstOrFail();

        $fee = Fee::where('id', $feeId)
            ->where('member_id', $member->id)
            ->firstOrFail();

        return view('admin-mobile.payment-qr', [
            'user' => $user,
            'masjid' => $masjid,
            'member' => $member,
            'fee' => $fee,
            'activeMenu' => 'payments',
        ]);
    }

    public function downloadReceipt($paymentId)
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();

        $payment = Payment::where('payment_id', $paymentId)
            ->where('member_id', '!=', null)
            ->firstOrFail();

        $member = $payment->member;
        if ($member && $member->masjid_id !== $masjid->id) {
            abort(403);
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.receipt', [
            'payment' => $payment,
            'masjid' => $masjid,
        ]);

        $pdf->setPaper('a5', 'portrait');

        return $pdf->download('resit-' . $payment->payment_id . '.pdf');
    }

    public function magicLinks()
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();
        $links = collect();
        if ($masjid) {
            $links = MagicLink::where('masjid_id', $masjid->id)
                ->with('usedByMember')
                ->latest()
                ->get();
        }

        return view('admin-mobile.magic-links', [
            'user' => $user,
            'masjid' => $masjid,
            'links' => $links,
            'activeMenu' => 'create',
        ]);
    }

    public function storeMagicLink(Request $request)
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();

        $request->validate([
            'phone' => 'required|string|max:15',
        ]);

        $phone = preg_replace('/[^0-9]/', '', $request->phone);
        if (str_starts_with($phone, '0')) {
            $phone = '60' . substr($phone, 1);
        }

        $link = MagicLink::create([
            'masjid_id' => $masjid->id,
            'created_by' => $user->id,
            'phone' => $phone,
            'expires_at' => now()->addDays(7),
        ]);

        return redirect()->route('admin.magic-links')->with('generated', [
            'url' => url('/register/' . $link->token),
            'phone' => $phone,
            'token' => $link->token,
        ]);
    }

    public function deleteMagicLink($id)
    {
        $masjid = $this->getMasjid();

        $link = MagicLink::where('id', $id)
            ->where('masjid_id', $masjid->id)
            ->firstOrFail();

        $link->delete();

        return redirect()->route('admin.magic-links')->with('success', 'Pautan pendaftaran berjaya dipadam.');
    }

    public function addMemberDirect(Request $request)
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();

        $request->validate([
            'name' => 'required|string|max:255',
            'ic_number' => 'required|string|size:12|unique:members,ic_number',
            'phone' => 'required|string|max:15',
            'email' => 'nullable|email|max:255',
            'password' => 'required|string|min:8',
        ]);

        $phone = preg_replace('/[^0-9]/', '', $request->phone);
        if (str_starts_with($phone, '0')) {
            $phone = '60' . substr($phone, 1);
        }

        $memberId = strtoupper(substr($masjid->name, 0, 3)) . '-' . str_pad(Member::where('masjid_id', $masjid->id)->count() + 1, 4, '0', STR_PAD_LEFT);

        $member = Member::create([
            'masjid_id' => $masjid->id,
            'member_id' => $memberId,
            'name' => $request->name,
            'ic_number' => $request->ic_number,
            'email' => $request->email,
            'phone' => $phone,
            'status' => 'active',
            'registration_date' => now(),
        ]);

        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'masjid_id' => $masjid->id,
            'member_id' => $member->id,
        ]);

        try {
            $kutipan = new KutipanService($member);
            $kutipan->generateMonthlyFees();
        } catch (\Exception $e) {
        }

        return redirect()->route('admin.magic-links')->with('success', 'Ahli berjaya ditambah: ' . $request->name);
    }

    public function kewanganSettings()
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();
        $setting = MasjidSetting::firstOrCreate(['masjid_id' => $masjid->id]);

        return view('admin-mobile.kewangan-settings', [
            'user' => $user,
            'masjid' => $masjid,
            'setting' => $setting,
            'activeMenu' => 'home',
        ]);
    }

    public function saveKewanganSettings(Request $request)
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();

        $request->validate([
            'collection_amount' => 'required|numeric|min:0',
            'collection_frequency' => 'required|in:monthly,quarterly,yearly',
        ]);

        MasjidSetting::updateOrCreate(
            ['masjid_id' => $masjid->id],
            [
                'collection_amount' => $request->collection_amount,
                'collection_frequency' => $request->collection_frequency,
            ]
        );

        return redirect()->route('admin.kewangan-settings')->with('success', 'Tetapan kewangan berjaya dikemaskini.');
    }

    public function tanggunganSettings()
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();
        $setting = MasjidSetting::firstOrCreate(['masjid_id' => $masjid->id]);

        return view('admin-mobile.tanggungan-settings', [
            'user' => $user,
            'masjid' => $masjid,
            'setting' => $setting,
            'activeMenu' => 'home',
        ]);
    }

    public function saveTanggunganSettings(Request $request)
    {
        $masjid = $this->getMasjid();

        MasjidSetting::updateOrCreate(
            ['masjid_id' => $masjid->id],
            [
                'dep_spouse' => $request->has('dep_spouse'),
                'dep_child' => $request->has('dep_child'),
                'dep_child_max_age' => $request->input('dep_child_max_age', 18),
                'dep_child_unmarried_only' => $request->has('dep_child_unmarried_only'),
                'dep_parent' => $request->has('dep_parent'),
                'dep_sibling' => $request->has('dep_sibling'),
            ]
        );

        return redirect()->route('admin.tanggungan-settings')->with('success', 'Tetapan tanggungan berjaya dikemaskini.');
    }

    public function profile()
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();
        $setting = $masjid ? MasjidSetting::where('masjid_id', $masjid->id)->first() : null;

        return view('admin-mobile.profile', [
            'user' => $user,
            'masjid' => $masjid,
            'setting' => $setting,
            'activeMenu' => 'profile',
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $masjid = $this->getMasjid();

        if (!$masjid) {
            return redirect()->route('admin.profile')->with('error', 'Masjid tidak dijumpai.');
        }

        $setting = MasjidSetting::firstOrCreate(['masjid_id' => $masjid->id]);

        $request->validate([
            'qr_code' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'bank_header' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_account_name' => 'nullable|string|max:200',
        ]);

        $data = [
            'bank_name' => $request->bank_name,
            'bank_account_number' => $request->bank_account_number,
            'bank_account_name' => $request->bank_account_name,
            'is_verified' => false,
            'rejection_reason' => null,
        ];

        if ($request->hasFile('qr_code')) {
            if ($setting->qr_code_path && \Storage::disk('public')->exists($setting->qr_code_path)) {
                \Storage::disk('public')->delete($setting->qr_code_path);
            }
            $data['qr_code_path'] = $request->file('qr_code')->store('qr-codes', 'public');
        }

        if ($request->hasFile('bank_header')) {
            if ($setting->bank_header_path && \Storage::disk('public')->exists($setting->bank_header_path)) {
                \Storage::disk('public')->delete($setting->bank_header_path);
            }
            $data['bank_header_path'] = $request->file('bank_header')->store('bank-headers', 'public');
        }

        $setting->update($data);

        return redirect()->route('admin.profile')->with('success', 'Maklumat pembayaran berjaya dikemaskini. Menunggu pengesahan Superadmin.');
    }

    public function changePassword()
    {
        $user = Auth::user();

        return view('admin-mobile.change-password', [
            'action' => route('admin.change-password.update'),
            'backUrl' => route('admin.profile'),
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
            return redirect()->route('admin.change-password')->with('error', 'Kata laluan semasa tidak betul.');
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.profile')->with('success', 'Kata laluan berjaya ditukar.');
    }
}
