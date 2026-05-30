<?php

namespace App\Http\Controllers;

use App\Models\Dependent;
use App\Models\Expense;
use App\Models\MagicLink;
use App\Models\MasjidSetting;
use App\Models\Member;
use App\Models\Payment;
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
            $data['totalRevenue'] = (float) Payment::whereIn('member_id', $memberIds)->where('status', 'verified')->sum('amount');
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
        $payments = collect();
        if ($masjid) {
            $memberIds = $masjid->members()->pluck('id');
            $payments = Payment::whereIn('member_id', $memberIds)
                ->with('member')
                ->latest('payment_date')
                ->get();
        }

        return view('admin-mobile.payments', [
            'user' => $user,
            'masjid' => $masjid,
            'payments' => $payments,
            'activeMenu' => 'payments',
        ]);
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

        return view('admin-mobile.profile', [
            'user' => $user,
            'masjid' => $masjid,
            'activeMenu' => 'profile',
        ]);
    }
}
