<?php

namespace Database\Seeders;

use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DailyCollectionSampleSeeder extends Seeder
{
    private const EMAIL = 'jose.matalo@sample.test';

    public function run(): void
    {
        if (DB::table('debtors')->where('email', self::EMAIL)->exists()) {
            $this->command?->info('Sample data is already present.');

            return;
        }

        DB::transaction(function (): void {
            $paidAt = CarbonImmutable::today('Asia/Manila')->setTime(9, 5, 55)->toDateTimeString();
            $now = now();

            $debtorId = DB::table('debtors')->insertGetId([
                'fname' => 'Jose',
                'lname' => 'Matalo',
                'barangay' => 'Poblacion',
                'town' => 'Dauis',
                'province' => 'Bohol',
                'email' => self::EMAIL,
                'cell_no' => '09171234567',
                'reference' => 'Maria Matalo',
                'reference_no' => '09179876543',
                'occupation' => 'Market vendor',
                'credit_limit' => 30000,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $loanId = DB::table('loans')->insertGetId([
                'debtor_id' => $debtorId,
                'type' => 'monthly',
                'principal' => 6000,
                'terms' => 3,
                'interest_rate' => 10,
                'start_date' => '2026-05-05',
                'end_date' => '2026-08-05',
                'status' => 'approved',
                'release_date' => '2026-05-05',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Each schedule is 2,100 payable; the last has 1,300 left after a 800 payment.
            $schedules = [
                ['date' => '2026-06-05', 'balance' => 0],
                ['date' => '2026-07-05', 'balance' => 0],
                ['date' => '2026-08-05', 'balance' => 1300],
            ];
            $scheduleIds = [];

            foreach ($schedules as $schedule) {
                $scheduleIds[] = DB::table('payment_schedules')->insertGetId([
                    'loan_id' => $loanId,
                    'date' => $schedule['date'],
                    'payable' => 2100,
                    'principal' => 2000,
                    'interest' => 100,
                    'balance' => $schedule['balance'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $paymentId = DB::table('payments')->insertGetId([
                'receipt_no' => 900000001,
                'paid_at' => $paidAt,
                'method' => 'cash',
                'amount' => 5000,
                'payor' => 'Jose Matalo',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $allocations = [
                ['amount' => 2100, 'principal' => 2000, 'interest' => 100],
                ['amount' => 2100, 'principal' => 2000, 'interest' => 100],
                ['amount' => 800, 'principal' => 700, 'interest' => 100],
            ];

            foreach ($allocations as $index => $allocation) {
                DB::table('paid_payment_schedules')->insert([
                    'payment_id' => $paymentId,
                    'payment_schedule_id' => $scheduleIds[$index],
                    ...$allocation,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        $this->command?->info('Sample daily collection data added for today.');
    }
}