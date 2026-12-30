<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Medicine;
use Illuminate\Http\Request;

class ScannerController extends Controller
{
    /**
     * Show the camera scanning page.
     */
    public function index()
    {
        return view('scanner.index');
    }

    /**
     * Resolve a scanned code to a medicine and, when possible, a batch.
     * Matches a batch number first, then a medicine barcode.
     */
    public function lookup(Request $request)
    {
        $code = trim($request->string('code')->toString());

        if ($code === '') {
            return response()->json(['found' => false, 'message' => __('app.scanner.no_code')]);
        }

        $batch = Batch::with('medicine')->where('batch_number', $code)->first();

        if ($batch) {
            return response()->json([
                'found' => true,
                'matched' => 'batch',
                'code' => $code,
                'medicine' => $this->medicinePayload($batch->medicine),
                'batch' => [
                    'id' => $batch->id,
                    'batch_number' => $batch->batch_number,
                    'quantity' => $batch->quantity,
                    'expiry_date' => $batch->expiry_date->format('Y-m-d'),
                ],
            ]);
        }

        $medicine = Medicine::where('barcode', $code)->first();

        if ($medicine) {
            return response()->json([
                'found' => true,
                'matched' => 'medicine',
                'code' => $code,
                'medicine' => $this->medicinePayload($medicine),
                'batch' => null,
            ]);
        }

        return response()->json([
            'found' => false,
            'code' => $code,
            'message' => __('app.scanner.nothing_matches', ['code' => $code]),
        ]);
    }

    /**
     * Reduce stock for the scanned medicine (sell).
     */
    public function sell(Request $request)
    {
        $data = $request->validate([
            'medicine_id' => ['required', 'exists:medicines,id'],
            'batch_id' => ['nullable', 'exists:batches,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $medicine = Medicine::findOrFail($data['medicine_id']);
        $medicine->sell($data['quantity'], $data['batch_id'] ?? null);

        return response()->json([
            'ok' => true,
            'message' => __('app.scanner.reduced', ['quantity' => $data['quantity'], 'name' => $medicine->name]),
            'stock' => $medicine->totalStock(),
        ]);
    }

    /**
     * Add stock for the scanned medicine (receive).
     */
    public function receive(Request $request)
    {
        $data = $request->validate([
            'medicine_id' => ['required', 'exists:medicines,id'],
            'batch_number' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'expiry_date' => ['required', 'date'],
        ]);

        $medicine = Medicine::findOrFail($data['medicine_id']);
        $batch = $medicine->receiveBatch($data['batch_number'], $data['quantity'], $data['expiry_date']);

        return response()->json([
            'ok' => true,
            'message' => __('app.scanner.added', ['quantity' => $data['quantity'], 'name' => $medicine->name, 'batch' => $batch->batch_number]),
            'stock' => $medicine->totalStock(),
            'batch_id' => $batch->id,
            'batch_quantity' => $batch->quantity,
        ]);
    }

    /**
     * Shape a medicine for the scanner JSON responses.
     */
    private function medicinePayload(Medicine $medicine): array
    {
        return [
            'id' => $medicine->id,
            'name' => $medicine->name,
            'unit' => $medicine->unit,
            'price' => (float) $medicine->price,
            'stock' => $medicine->totalStock(),
        ];
    }
}
