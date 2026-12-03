<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_loans_with_debtor_names(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Monthly')
            ->assertSeeText('12')
            ->assertSeeText('30,000.00')
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_guests_can_view_a_loan_with_its_allocated_payments(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);
        $otherLoanId = $this->insertLoan($debtorId);
        $loanScheduleId = $this->insertPaymentSchedule($loanId);
        $otherScheduleId = $this->insertPaymentSchedule($otherLoanId);
        $paymentId = DB::table('payments')->insertGetId([
            'receipt_no' => 8721,
            'paid_at' => '2026-02-15 10:30:00',
            'method' => 'cash',
            'amount' => 150,
            'payor' => 'Ana Reyes',
        ]);
        DB::table('paid_payment_schedules')->insert([
            [
                'payment_id' => $paymentId,
                'payment_schedule_id' => $loanScheduleId,
                'amount' => 70,
                'principal' => 60,
                'interest' => 10,
            ],
            [
                'payment_id' => $paymentId,
                'payment_schedule_id' => $otherScheduleId,
                'amount' => 80,
                'principal' => 70,
                'interest' => 10,
            ],
        ]);

        $this->get(route('loans.show', $loanId))
            ->assertOk()
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Feb 15, 2026')
            ->assertSeeText('8721')
            ->assertSeeText('70.00')
            ->assertDontSeeText('150.00');
    }

    public function test_the_loan_pages_return_not_found_for_a_missing_loan(): void
    {
        $this->get(route('loans.show', 1))->assertNotFound();
    }

    private function insertDebtor(): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => 'Ana',
            'lname' => 'Reyes',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => 'ana@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }

    private function insertLoan(int $debtorId): int
    {
        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'Monthly',
            'principal' => 30000,
            'terms' => 12,
            'interest_rate' => 0.1,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);
    }

    private function insertPaymentSchedule(int $loanId): int
    {
        return DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => '2026-02-15',
            'payable' => 100,
            'principal' => 90,
            'interest' => 10,
        ]);
    }
}
