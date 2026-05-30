<?php

namespace Database\Seeders;

use App\Models\Masjid;
use App\Models\User;
use App\Models\Member;
use App\Models\Dependent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $superadmin = User::firstOrCreate(
            ['email' => 'superadmin@demo.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('Pass1234'),
                'role' => 'superadmin',
            ]
        );

        $masjid = Masjid::firstOrCreate(
            ['name' => 'Masjid Jamek Bandar'],
            [
                'address' => 'Jalan Masjid, Bandar Baru',
                'phone' => '03-12345678',
                'email' => 'masjidjamek@demo.com',
                'city' => 'Kuala Lumpur',
                'state' => 'Wilayah Persekutuan',
                'postcode' => '50000',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@demo.com'],
            [
                'name' => 'Admin Masjid',
                'password' => Hash::make('Pass1234'),
                'role' => 'admin',
                'masjid_id' => $masjid->id,
            ]
        );

        $member = Member::firstOrCreate(
            ['member_id' => 'KRT-2026-00001'],
            [
                'masjid_id' => $masjid->id,
                'name' => 'Ahmad Bin Ismail',
                'ic_number' => '800101145678',
                'email' => 'user001@demo.com',
                'phone' => '012-3456789',
                'address' => '123, Taman Bahagia, Jalan Raya',
                'postcode' => '50000',
                'city' => 'Kuala Lumpur',
                'state' => 'Wilayah Persekutuan',
                'status' => 'active',
                'registration_date' => now(),
            ]
        );

        $user = User::firstOrCreate(
            ['email' => 'user001@demo.com'],
            [
                'name' => 'Ahmad Bin Ismail',
                'password' => Hash::make('Pass1234'),
                'role' => 'user',
                'masjid_id' => $masjid->id,
                'member_id' => $member->id,
            ]
        );

        if (!$user->member_id) {
            $user->update(['member_id' => $member->id]);
        }

        $this->createDependents($member);

        $this->command?->info('Database seeded successfully!');
    }

    private function createDependents(Member $member): void
    {
        Dependent::firstOrCreate(
            ['ic_number' => '850101145678'],
            [
                'member_id' => $member->id,
                'name' => 'Siti Aminah',
                'relationship' => 'spouse',
                'ic_number' => '850101145678',
                'phone' => '012-9876543',
                'status' => 'active',
                'date_of_birth' => '1985-01-01',
            ]
        );

        Dependent::firstOrCreate(
            ['ic_number' => '150101145678'],
            [
                'member_id' => $member->id,
                'name' => 'Ali Ahmad',
                'relationship' => 'child',
                'ic_number' => '150101145678',
                'phone' => null,
                'status' => 'active',
                'date_of_birth' => '2015-01-01',
            ]
        );
    }
}
