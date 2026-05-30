<?php

namespace App\Http\Controllers;

use App\Models\Dependent;
use App\Models\MagicLink;
use App\Models\Member;
use App\Models\User;
use App\Services\KutipanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
    public function show($token)
    {
        $magicLink = MagicLink::where('token', $token)->first();

        if (!$magicLink || !$magicLink->isValid()) {
            $error = 'Pautan ini tidak sah atau telah digunakan.';
            return view('auth.register-link', [
                'token' => $token,
                'error' => $error,
            ]);
        }

        return view('auth.register-link', [
            'token' => $token,
            'magicLink' => $magicLink,
            'masjid' => $magicLink->masjid,
        ]);
    }

    public function register(Request $request, $token)
    {
        $magicLink = MagicLink::where('token', $token)->first();

        if (!$magicLink || !$magicLink->isValid()) {
            return view('auth.register-link', [
                'token' => $token,
                'error' => 'Pautan ini tidak sah atau telah digunakan.',
            ]);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'ic_number' => 'required|string|size:12|unique:members,ic_number',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:15',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $masjid = $magicLink->masjid;
        $memberId = strtoupper(substr($masjid->name, 0, 3)) . '-' . str_pad(Member::where('masjid_id', $masjid->id)->count() + 1, 4, '0', STR_PAD_LEFT);

        $member = Member::create([
            'masjid_id' => $masjid->id,
            'member_id' => $memberId,
            'name' => $request->name,
            'ic_number' => $request->ic_number,
            'email' => $request->email,
            'phone' => $request->phone,
            'status' => 'active',
            'registration_date' => now(),
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'masjid_id' => $masjid->id,
            'member_id' => $member->id,
        ]);

        $magicLink->update([
            'used_at' => now(),
            'used_by_member_id' => $member->id,
        ]);

        try {
            $kutipan = new KutipanService($member);
            $kutipan->generateMonthlyFees();
        } catch (\Exception $e) {
        }

        return view('auth.register-link', [
            'token' => $token,
            'registered' => true,
        ]);
    }
}
