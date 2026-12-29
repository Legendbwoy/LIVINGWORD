<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prayer_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submitted_by_member_id')->constrained('members')->cascadeOnDelete();
            $table->string('title', 180);
            $table->text('description');
            $table->string('request_type', 40)->default('personal'); // general, personal, family, counselling, testimony, follow_up
            $table->string('confidentiality', 30)->default('private')->index(); // private, public
            $table->boolean('publication_consent')->default(false);
            $table->string('status', 30)->default('open')->index(); // open, assigned, praying, closed, archived
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('submitted_at');
            $table->dateTime('closed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('prayer_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prayer_request_id')->constrained('prayer_requests')->cascadeOnDelete();
            $table->foreignId('assigned_to_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('assigned_at');
            $table->timestamps();
        });

        Schema::create('prayer_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prayer_request_id')->constrained('prayer_requests')->cascadeOnDelete();
            $table->foreignId('updated_by')->constrained('users')->cascadeOnDelete();
            $table->string('update_type', 40)->default('follow_up'); // follow_up, counselling_note, status_change
            $table->text('notes');
            $table->timestamps();
        });

        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('account_code', 20)->unique();
            $table->string('account_name', 120);
            $table->string('account_type', 30); // asset, liability, equity, income, expense
            $table->string('status', 20)->default('active');
            $table->timestamps();
        });

        Schema::create('financial_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 130)->unique();
            $table->string('type', 20)->default('income'); // income, expense
            $table->foreignId('default_account_id')->nullable()->constrained('accounts')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 60)->unique();
            $table->date('transaction_date')->index();
            $table->string('description');
            $table->string('status', 30)->default('pending')->index(); // pending, posted, reversed
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('posted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('journal_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_entry_id')->constrained('journal_entries')->cascadeOnDelete();
            $table->foreignId('account_id')->constrained('accounts')->cascadeOnDelete();
            $table->bigInteger('debit_minor')->default(0);
            $table->bigInteger('credit_minor')->default(0);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 60)->unique();
            $table->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
            $table->string('donor_name', 150)->nullable();
            $table->bigInteger('amount_minor');
            $table->string('currency', 10)->default('GHS');
            $table->string('payment_method', 40); // cash, bank_transfer, mobile_money, paystack
            $table->foreignId('category_id')->constrained('financial_categories')->cascadeOnDelete();
            $table->string('provider_reference', 120)->nullable()->unique();
            $table->string('payment_status', 30)->default('pending')->index(); // pending, completed, failed, reversed
            $table->string('verification_status', 30)->default('unverified')->index(); // unverified, verified, approved
            $table->timestamp('received_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->cascadeOnDelete();
            $table->string('receipt_number', 60)->unique();
            $table->dateTime('issued_at');
            $table->string('issued_to', 150);
            $table->string('delivery_status', 30)->default('issued');
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 120)->index();
            $table->string('auditable_type')->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['auditable_type', 'auditable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('receipts');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('journal_lines');
        Schema::dropIfExists('journal_entries');
        Schema::dropIfExists('financial_categories');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('prayer_updates');
        Schema::dropIfExists('prayer_assignments');
        Schema::dropIfExists('prayer_requests');
    }
};
