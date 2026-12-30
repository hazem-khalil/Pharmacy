<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    /**
     * Display the incoming/outgoing movement history.
     */
    public function index(Request $request)
    {
        $type = $request->string('type')->toString();
        $search = $request->string('search')->toString();

        $movements = StockMovement::query()
            ->with(['medicine', 'batch'])
            ->when(in_array($type, ['in', 'out'], true), fn ($query) => $query->where('type', $type))
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('medicine', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhere('reference', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('movements.index', compact('movements', 'type', 'search'));
    }

    /**
     * Show the form for selling (outgoing) a medicine.
     */
    public function createSell()
    {
        $medicines = Medicine::with(['batches' => fn ($query) => $query->where('quantity', '>', 0)->orderBy('expiry_date')])
            ->orderBy('name')
            ->get();

        return view('movements.sell', compact('medicines'));
    }

    /**
     * Sell a medicine: deduct the quantity from stock.
     */
    public function storeSell(Request $request)
    {
        $data = $request->validate([
            'medicine_id' => ['required', 'exists:medicines,id'],
            'batch_id' => ['nullable', 'exists:batches,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $medicine = Medicine::findOrFail($data['medicine_id']);
        $medicine->sell(
            $data['quantity'],
            $data['batch_id'] ?? null,
            isset($data['unit_price']) ? (float) $data['unit_price'] : null,
        );

        return redirect()->route('movements.index')
            ->with('success', __('app.flash.sold', ['quantity' => $data['quantity'], 'name' => $medicine->name]));
    }

    /**
     * Show the form for receiving/importing a package into stock.
     */
    public function createReceive(Request $request)
    {
        $medicines = Medicine::orderBy('name')->get();
        $selectedMedicine = $request->integer('medicine_id') ?: null;

        return view('movements.receive', compact('medicines', 'selectedMedicine'));
    }

    /**
     * Receive a package: add the quantity to stock (creating the batch if new).
     */
    public function storeReceive(Request $request)
    {
        $data = $request->validate([
            'medicine_id' => ['required', 'exists:medicines,id'],
            'batch_number' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'expiry_date' => ['required', 'date'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $medicine = Medicine::findOrFail($data['medicine_id']);
        $medicine->receiveBatch(
            $data['batch_number'],
            $data['quantity'],
            $data['expiry_date'],
            isset($data['purchase_price']) ? (float) $data['purchase_price'] : null,
        );

        return redirect()->route('movements.index')
            ->with('success', __('app.flash.received', ['quantity' => $data['quantity'], 'batch' => $data['batch_number']]));
    }
}
