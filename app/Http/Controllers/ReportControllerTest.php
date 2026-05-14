<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;
use App\Models\Medicine;


class ReportControllerTest extends Controller
{
    public function index(Request $request){
        $categories = Medicine::select('category')->distinct()->get();

        $query = Medicine::query();
        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by expiration
        if ($request->filled('expiration')) {
            if ($request->expiration === 'expired') {
                $query->where('expiration_date', '<', now());
            } elseif ($request->expiration === 'valid') {
                $query->where('expiration_date', '>=', now());
            }
        }

        // Filter by report type
        if ($request->filled('report_type')) {
            if ($request->report_type === 'available') {
                $query->where('status', true);
            } elseif ($request->report_type === 'expired') {
                $query->where('expiration_date', '<', now());
            } elseif ($request->report_type === 'low_stock') {
                $query->where('quantity', '<=', 10); // adjust threshold as needed
            }
        }
    
        $medicines = $query->get();
        $totalMedicines = $medicines->count();
        $totalQuantity = $medicines->sum('quantity');
        $totalValue = $medicines->sum(fn($m) => $m->price * $m->quantity);
        return view('reports.index', compact('categories', 'medicines','totalMedicines','totalQuantity','totalValue'));
    }
    public function exportPdf(Request $request){
        $categories = Medicine::select('category')->distinct()->get();

        $query = Medicine::query();
        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by expiration
        if ($request->filled('expiration')) {
            if ($request->expiration === 'expired') {
                $query->where('expiration_date', '<', now());
            } elseif ($request->expiration === 'valid') {
                $query->where('expiration_date', '>=', now());
            }
        }

        // Filter by report type
        if ($request->filled('report_type')) {
            if ($request->report_type === 'available') {
                $query->where('status', true);
            } elseif ($request->report_type === 'expired') {
                $query->where('expiration_date', '<', now());
            } elseif ($request->report_type === 'low_stock') {
                $query->where('quantity', '<=', 10); // adjust threshold as needed
            }
        }
    
        $medicines = $query->get();
        $totalMedicines = $medicines->count();
        $totalQuantity = $medicines->sum('quantity');
        $totalValue = $medicines->sum(fn($m) => $m->price * $m->quantity);

        $pdf = Pdf::loadView('reports.pdf', compact('medicines', 'totalMedicines', 'totalQuantity', 'totalValue'));
        return $pdf->download('medicines-report.pdf');
    }
}
