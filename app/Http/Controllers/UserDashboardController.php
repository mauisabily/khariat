<?php

namespace App\Http\Controllers;

use App\Models\Dependent;
use App\Models\MasjidSetting;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            $data['pendingFeesCount'] = $member->fees()->where('status', 'pending')->count();
            $data['pendingFeesAmount'] = (float) $member->fees()->where('status', 'pending')->sum('amount');
            $data['totalPaid'] = (float) $member->payments()->where('status', 'verified')->sum('amount');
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
        $payments = $member ? $member->payments()->with('fee')->latest('payment_date')->get() : collect();

        return view('user.payments', [
            'member' => $member,
            'payments' => $payments,
            'activeMenu' => 'payments',
        ]);
    }
}
