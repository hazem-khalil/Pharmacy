<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MedicineController extends Controller
{
    /**
     * Display a listing of the medicines.
     */
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();

        $medicines = Medicine::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('generic_name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            })
            ->withSum('batches', 'quantity')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('medicines.index', compact('medicines', 'search'));
    }

    /**
     * Show the form for creating a new medicine.
     */
    public function create()
    {
        return view('medicines.create');
    }

    /**
     * Store a newly created medicine.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        Medicine::create($data);

        return redirect()->route('medicines.index')
            ->with('success', __('app.flash.medicine_added'));
    }

    /**
     * Display the specified medicine with its batches.
     */
    public function show(Medicine $medicine)
    {
        $medicine->load(['batches' => fn ($query) => $query->orderBy('expiry_date')]);

        return view('medicines.show', compact('medicine'));
    }

    /**
     * Show the form for editing the specified medicine.
     */
    public function edit(Medicine $medicine)
    {
        return view('medicines.edit', compact('medicine'));
    }

    /**
     * Update the specified medicine.
     */
    public function update(Request $request, Medicine $medicine)
    {
        $data = $this->validated($request, $medicine);

        $medicine->update($data);

        return redirect()->route('medicines.index')
            ->with('success', __('app.flash.medicine_updated'));
    }

    /**
     * Remove the specified medicine (and its batches).
     */
    public function destroy(Medicine $medicine)
    {
        $medicine->delete();

        return redirect()->route('medicines.index')
            ->with('success', __('app.flash.medicine_deleted'));
    }

    /**
     * Validate the incoming request for store/update.
     */
    private function validated(Request $request, ?Medicine $medicine = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'generic_name' => ['nullable', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'barcode' => ['nullable', 'string', 'max:255', Rule::unique('medicines', 'barcode')->ignore($medicine)],
            'unit' => ['required', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:0'],
            'reorder_level' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
