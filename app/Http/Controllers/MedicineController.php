<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

use Barryvdh\DomPDF\Facade\Pdf;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $medicines = Medicine::all();
        return view('medicines.index', compact('medicines'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('medicines.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'medicine_name' => 'required',
            'generic_name' => 'required',
            'category' => 'required',
            'quantity' => 'required',
            'expiration_date' => 'required',
            'price' => 'required',
            'status' => 'required',
        ]);
        Medicine::create($request->all());
        return redirect()->route('medicines.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Medicine $medicine)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medicine $medicine)
    {
        return view('medicines.edit', compact('medicine'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Medicine $medicine)
    {
        $request->validate([
            'medicine_name' => 'required',
            'generic_name' => 'required',
            'category' => 'required',
            'quantity' => 'required',
            'expiration_date' => 'required',
            'price' => 'required',
            'status' => 'required',
        ]);
        $medicine->update($request->all());
        return redirect()->route('medicines.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicine $medicine)
    {
        $medicine->update();
        return redirect()->route('medicines.index');
    }

    public function exportPdf(){
        $medicines = Medicine::all();
        $pdf = Pdf::loadView('medicines.pdf', compact('medicines'));
        return $pdf->download('medicines.pdf');
    }
}
