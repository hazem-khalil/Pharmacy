<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Medicine;
use Illuminate\Http\Request;

class BatchController extends Controller
{
    /**
     * Display a listing of the batches.
     */
    public function index(Request $request)
    {
        $filter = $request->string('filter')->toString();

        $batches = Batch::query()
            ->with('medicine')
            ->when($filter === 'expired', fn ($query) => $query->expired())
            ->when($filter === 'expiring', fn ($query) => $query->expiringSoon())
            ->orderBy('expiry_date')
            ->paginate(15)
            ->withQueryString();

        return view('batches.index', compact('batches', 'filter'));
    }

    /**
     * Show the form for creating a new batch.
     */
    public function create(Request $request)
    {
        $medicines = Medicine::orderBy('name')->get();
        $selectedMedicine = $request->integer('medicine_id') ?: null;

        return view('batches.create', compact('medicines', 'selectedMedicine'));
    }

    /**
     * Store a newly created batch.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        Batch::create($data);

        return redirect()->route('batches.index')
            ->with('success', __('app.flash.batch_added'));
    }

    /**
     * Show the form for editing the specified batch.
     */
    public function edit(Batch $batch)
    {
        $medicines = Medicine::orderBy('name')->get();

        return view('batches.edit', compact('batch', 'medicines'));
    }

    /**
     * Update the specified batch.
     */
    public function update(Request $request, Batch $batch)
    {
        $data = $this->validated($request);

        $batch->update($data);

        return redirect()->route('batches.index')
            ->with('success', __('app.flash.batch_updated'));
    }

    /**
     * Remove the specified batch.
     */
    public function destroy(Batch $batch)
    {
        $batch->delete();

        return redirect()->route('batches.index')
            ->with('success', __('app.flash.batch_deleted'));
    }

    /**
     * Validate the incoming request for store/update.
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'medicine_id' => ['required', 'exists:medicines,id'],
            'batch_number' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:0'],
            'expiry_date' => ['required', 'date'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
        ]);
    }
}
