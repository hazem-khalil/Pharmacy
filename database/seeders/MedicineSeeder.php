<?php

namespace Database\Seeders;

use App\Models\Medicine;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    /**
     * Seed sample medicines and their stock batches.
     */
    public function run(): void
    {
        $medicines = [
            [
                'name' => 'Paracetamol 500mg',
                'barcode' => '8901234567890',
                'generic_name' => 'Paracetamol',
                'brand' => 'Panadol',
                'category' => 'Analgesic',
                'unit' => 'strip',
                'price' => 12.50,
                'reorder_level' => 50,
                'description' => 'Pain reliever and fever reducer.',
                'batches' => [
                    ['batch_number' => 'PCM-A01', 'quantity' => 120, 'expiry_date' => '+8 months', 'purchase_price' => 7.00],
                    ['batch_number' => 'PCM-A02', 'quantity' => 30, 'expiry_date' => '+20 days', 'purchase_price' => 7.10],
                ],
            ],
            [
                'name' => 'Amoxicillin 500mg',
                'barcode' => '8901234567891',
                'generic_name' => 'Amoxicillin',
                'brand' => 'Amoxil',
                'category' => 'Antibiotic',
                'unit' => 'capsule',
                'price' => 25.00,
                'reorder_level' => 40,
                'description' => 'Broad-spectrum penicillin antibiotic.',
                'batches' => [
                    ['batch_number' => 'AMX-B11', 'quantity' => 200, 'expiry_date' => '+14 months', 'purchase_price' => 15.00],
                ],
            ],
            [
                'name' => 'Vitamin C 1000mg',
                'barcode' => '8901234567892',
                'generic_name' => 'Ascorbic Acid',
                'brand' => 'Redoxon',
                'category' => 'Vitamin',
                'unit' => 'tablet',
                'price' => 18.75,
                'reorder_level' => 25,
                'description' => 'Immune support supplement.',
                'batches' => [
                    ['batch_number' => 'VTC-C05', 'quantity' => 15, 'expiry_date' => '+10 months', 'purchase_price' => 9.50],
                ],
            ],
            [
                'name' => 'Ibuprofen 400mg',
                'barcode' => '8901234567893',
                'generic_name' => 'Ibuprofen',
                'brand' => 'Brufen',
                'category' => 'Analgesic',
                'unit' => 'strip',
                'price' => 14.00,
                'reorder_level' => 30,
                'description' => 'Non-steroidal anti-inflammatory drug.',
                'batches' => [
                    ['batch_number' => 'IBU-D20', 'quantity' => 0, 'expiry_date' => '-10 days', 'purchase_price' => 8.00],
                ],
            ],
        ];

        foreach ($medicines as $data) {
            $batches = $data['batches'];
            unset($data['batches']);

            $medicine = Medicine::create($data);

            foreach ($batches as $batch) {
                $created = $medicine->batches()->create([
                    'batch_number' => $batch['batch_number'],
                    'quantity' => $batch['quantity'],
                    'expiry_date' => now()->modify($batch['expiry_date']),
                    'purchase_price' => $batch['purchase_price'],
                ]);

                if ($created->quantity > 0) {
                    $created->stockMovements()->create([
                        'medicine_id' => $medicine->id,
                        'type' => 'in',
                        'quantity' => $created->quantity,
                        'unit_price' => $created->purchase_price,
                        'reference' => $created->batch_number,
                    ]);
                }
            }
        }
    }
}
