<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add department column and ensure schema is consistent
     */
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Add department column if it doesn't exist
            if (!Schema::hasColumn('invoices', 'department')) {
                $table->string('department')->nullable()->after('notes');
            }

            // Add indexes for better query performance
            if (!Schema::hasColumn('invoices', 'status')) {
                // Column already exists, just add index
            } else {
                // No need to modify the column itself, just ensure indexes exist
            }
        });

        // Add indexes for frequently queried columns
        Schema::table('invoices', function (Blueprint $table) {
            // Check if indexes exist before adding
            $indexNames = collect(Schema::getIndexes('invoices'))->pluck('name')->all();

            if (!in_array('invoices_status_index', $indexNames)) {
                $table->index('status');
            }
            if (!in_array('invoices_invoice_date_index', $indexNames)) {
                $table->index('invoice_date');
            }
            if (!in_array('invoices_patient_id_index', $indexNames)) {
                $table->index('patient_id');
            }
        });
    }

    /**
     * Revert the changes
     */
    public function down(): void
    {
        $indexNames = collect(Schema::getIndexes('invoices'))->pluck('name')->all();

        Schema::table('invoices', function (Blueprint $table) use ($indexNames) {
            if (Schema::hasColumn('invoices', 'department')) {
                $table->dropColumn('department');
            }

            foreach (['invoices_status_index', 'invoices_invoice_date_index', 'invoices_patient_id_index'] as $indexName) {
                if (in_array($indexName, $indexNames, true)) {
                    $table->dropIndex($indexName);
                }
            }
        });
    }
};
