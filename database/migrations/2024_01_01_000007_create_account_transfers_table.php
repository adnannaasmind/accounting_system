<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('account_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('from_account_id')->constrained('accounts')->onDelete('restrict');
            $table->foreignId('to_account_id')->constrained('accounts')->onDelete('restrict');
            $table->foreignId('debit_entry_id')->nullable()->constrained('ledger_entries')->onDelete('set null');
            $table->foreignId('credit_entry_id')->nullable()->constrained('ledger_entries')->onDelete('set null');
            $table->decimal('amount', 15, 2);
            $table->text('description')->nullable();
            $table->date('transfer_date');
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            $table->index(['company_id', 'transfer_date']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_transfers');
    }
};
