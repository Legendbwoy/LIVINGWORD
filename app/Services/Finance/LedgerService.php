<?php

namespace App\Services\Finance;

use App\Models\Account;
use App\Models\AuditLog;
use App\Models\FinancialCategory;
use App\Models\JournalEntry;
use App\Models\JournalLine;
use App\Models\Payment;
use App\Models\Receipt;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LedgerService
{
    /**
     * Record a giving/income payment in minor units (pesewas) awaiting verification/approval.
     */
    public function recordPayment(array $data, ?User $actor = null): Payment
    {
        return DB::transaction(function () use ($data, $actor) {
            $reference = 'LWM-PAY-' . strtoupper(Str::random(10));

            $payment = Payment::create([
                'reference' => $reference,
                'member_id' => $data['member_id'] ?? null,
                'donor_name' => $data['donor_name'] ?? null,
                'amount_minor' => (int) $data['amount_minor'],
                'currency' => $data['currency'] ?? 'GHS',
                'payment_method' => $data['payment_method'],
                'category_id' => $data['category_id'],
                'provider_reference' => $data['provider_reference'] ?? null,
                'payment_status' => 'completed',
                'verification_status' => 'unverified',
                'received_at' => $data['received_at'] ?? now(),
                'created_by' => $actor?->id ?? auth()->id(),
            ]);

            AuditLog::record('finance.payment_recorded', $payment, [
                'amount_minor' => $payment->amount_minor,
                'method' => $payment->payment_method,
            ]);

            return $payment;
        });
    }

    /**
     * Dual-control approval: posts a balanced double-entry journal entry and issues an official receipt.
     */
    public function approveAndPost(Payment $payment, User $approver): Payment
    {
        return DB::transaction(function () use ($payment, $approver) {
            if ($payment->verification_status === 'approved' && $payment->journal_entry_id) {
                return $payment;
            }

            $cashAccount = Account::where('account_code', '1000')->firstOrFail();
            $category = FinancialCategory::findOrFail($payment->category_id);
            $creditAccount = $category->defaultAccount ?? Account::where('account_code', '4000')->firstOrFail();

            $entry = JournalEntry::create([
                'reference' => 'JE-' . strtoupper(Str::random(8)),
                'transaction_date' => ($payment->received_at ?? now())->toDateString(),
                'description' => "Giving ({$category->name}) - {$payment->reference}",
                'status' => 'posted',
                'created_by' => $payment->created_by ?? $approver->id,
                'approved_by' => $approver->id,
                'posted_at' => now(),
            ]);

            // Debit Cash/Bank Asset
            JournalLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $cashAccount->id,
                'debit_minor' => $payment->amount_minor,
                'credit_minor' => 0,
            ]);

            // Credit Income Account
            JournalLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $creditAccount->id,
                'debit_minor' => 0,
                'credit_minor' => $payment->amount_minor,
            ]);

            $payment->update([
                'verification_status' => 'approved',
                'approved_by' => $approver->id,
                'journal_entry_id' => $entry->id,
            ]);

            $issuedTo = $payment->member?->full_name ?? $payment->donor_name ?? 'Ministry Donor';

            Receipt::firstOrCreate(
                ['payment_id' => $payment->id],
                [
                    'receipt_number' => 'RCT-' . now('Africa/Accra')->format('Ymd') . '-' . str_pad((string) $payment->id, 5, '0', STR_PAD_LEFT),
                    'issued_at' => now(),
                    'issued_to' => $issuedTo,
                    'delivery_status' => 'issued',
                ]
            );

            AuditLog::record('finance.payment_approved', $payment, [
                'journal_entry_id' => $entry->id,
                'approved_by' => $approver->id,
            ]);

            return $payment->fresh(['receipt', 'journalEntry.lines']);
        });
    }
}
