<?php

namespace App\Services;

use App\Models\Fee;
use App\Models\FeeStructure;
use App\Models\Member;
use App\Models\MasjidSetting;
use Carbon\Carbon;

class KutipanService
{
    private Member $member;
    private MasjidSetting $setting;
    private int $year;

    public function __construct(Member $member)
    {
        $this->member = $member;
        $this->setting = MasjidSetting::where('masjid_id', $member->masjid_id)->firstOrFail();
        $this->year = $member->registration_date->year;
    }

    public function determineStartMonth(): int
    {
        $regDate = $this->member->registration_date->copy();
        $nextFirst = $regDate->copy()->startOfMonth()->addMonth();
        $daysUntilNextFirst = $regDate->diffInDays($nextFirst, false);

        if ($daysUntilNextFirst <= 7 && $daysUntilNextFirst > 0) {
            return $nextFirst->month;
        }

        return $regDate->month;
    }

    public function generateMonthlyFees(): array
    {
        $startMonth = $this->determineStartMonth();
        $amount = (float) $this->setting->collection_amount;

        if ($amount <= 0) {
            return [];
        }

        $feeStructure = $this->getOrCreateFeeStructure();
        $fees = [];

        for ($month = $startMonth; $month <= 12; $month++) {
            $exists = Fee::where('member_id', $this->member->id)
                ->where('year', $this->year)
                ->where('month', $month)
                ->exists();

            if ($exists) {
                continue;
            }

            $invoiceNumber = $this->generateInvoiceNumber($month);
            $dueDate = Carbon::createFromDate($this->year, $month, 1)->endOfMonth();

            $fees[] = Fee::create([
                'member_id' => $this->member->id,
                'fee_structure_id' => $feeStructure->id,
                'invoice_number' => $invoiceNumber,
                'amount' => $amount,
                'due_date' => $dueDate,
                'status' => 'unpaid',
                'year' => $this->year,
                'month' => $month,
            ]);
        }

        return $fees;
    }

    private function getOrCreateFeeStructure(): FeeStructure
    {
        $feeStructure = FeeStructure::where('masjid_id', $this->member->masjid_id)
            ->where('type', 'monthly')
            ->where('is_active', true)
            ->first();

        if (!$feeStructure) {
            $feeStructure = FeeStructure::create([
                'masjid_id' => $this->member->masjid_id,
                'name' => 'Yuran Bulanan Kariah',
                'type' => 'monthly',
                'amount' => $this->setting->collection_amount,
                'description' => 'Yuran kutipan bulanan ahli kariah',
                'is_active' => true,
                'valid_from' => now()->startOfYear(),
                'valid_until' => now()->endOfYear(),
            ]);
        }

        return $feeStructure;
    }

    private function generateInvoiceNumber(int $month): string
    {
        $prefix = strtoupper(substr($this->member->masjid->name ?? 'MSJ', 0, 3));
        $memberCode = $this->member->member_id;
        $monthStr = str_pad($month, 2, '0', STR_PAD_LEFT);

        return "{$prefix}-{$memberCode}-{$this->year}{$monthStr}";
    }

    public static function getMonthlyFeesForYear(Member $member, ?int $year = null): array
    {
        $year = $year ?? now()->year;

        return Fee::where('member_id', $member->id)
            ->where('year', $year)
            ->whereNotNull('month')
            ->orderBy('month')
            ->get()
            ->toArray();
    }

    public static function getNextUnpaidFee(Member $member): ?Fee
    {
        return Fee::where('member_id', $member->id)
            ->where('status', 'unpaid')
            ->whereNotNull('month')
            ->where('year', now()->year)
            ->orderBy('month')
            ->first();
    }
}
