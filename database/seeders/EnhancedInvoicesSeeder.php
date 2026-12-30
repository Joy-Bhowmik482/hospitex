<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Patient;
use App\Models\User;
use RuntimeException;

class EnhancedInvoicesSeeder extends Seeder
{
    public function run(): void
    {
        $patients = Patient::all();
        $createdBy = User::where('email', 'test@example.com')->value('id');
        if (!$createdBy) {
            throw new RuntimeException('Run the local DatabaseSeeder before seeding invoices.');
        }
        
        $numInvoices = min(50, $patients->count());
        
        for ($i = 0; $i < $numInvoices; $i++) {
            $patient = $patients[$i % $patients->count()];
            $items = [
                ['item_type' => 'Service', 'description' => 'Consultation', 'rate' => 500],
                ['item_type' => 'Lab', 'description' => 'Laboratory tests', 'rate' => 750],
                ['item_type' => 'Pharmacy', 'description' => 'Medication', 'rate' => 300],
            ];
            $subtotal = 0;
            
            foreach ($items as $index => $item) {
                $items[$index]['qty'] = ($i % 3) + 1;
                $items[$index]['subtotal'] = $item['rate'] * $items[$index]['qty'];
                $subtotal += $items[$index]['subtotal'];
            }

            $invoice = Invoice::updateOrCreate([
                'invoice_no' => 'SEED-INV-' . str_pad($i + 1, 5, '0', STR_PAD_LEFT),
            ], [
                'patient_id' => $patient->id,
                'invoice_date' => now()->subDays(($i * 2) % 90)->toDateString(),
                'status' => ['Unpaid', 'Partial', 'Paid', 'Cancelled'][$i % 4],
                'subtotal' => $subtotal,
                'discount' => 0,
                'tax' => 0,
                'net_total' => $subtotal,
                'notes' => 'Medical services rendered',
                'created_by' => $createdBy,
            ]);
            
            foreach ($items as $index => $item) {
                InvoiceItem::updateOrCreate([
                    'invoice_id' => $invoice->id,
                    'ref_id' => 'SEED-ITEM-' . str_pad($index + 1, 2, '0', STR_PAD_LEFT),
                ], [
                    'item_type' => $item['item_type'],
                    'description' => $item['description'],
                    'qty' => $item['qty'],
                    'rate' => $item['rate'],
                    'subtotal' => $item['subtotal'],
                ]);
            }
        }
    }
}
