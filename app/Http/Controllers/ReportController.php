<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;
use App\Models\Medicine;


class ReportController extends Controller
{
    public function index(Request $request)
    {
        $categories = Medicine::query()->distinct()->get();
        $query = Medicine::query();

        // filter by category
        if ($request->filled('category_filter')){
            $query->where('category', $request->category_filter);
        }
        
        // filter by expirtion status
        if ($request->filled('expiration_filter')){
            if($request->expiration_filter == 'expired'){
                $query->where('expiration_date', '<=',  now());
            }elseif($request->expiration_filter == 'valid'){
                $query->where('expiration_date', '>',  now());
            }
        }

        // filter by expirtion status
        if ($request->filled('report_type')){
            if($request->report_type == 'available'){
                $query->where('status', true);
            }elseif($request->report_type == 'expired'){
                $query->where('expiration_date', '<=',  now());
            }elseif($request->report_type == 'lowStock'){
                $query->where('quantity', '<=', 10);
            }
        }

        $medicines = $query->get();
        $totalMedicine = $medicines->count();
        $totalQuantity = $medicines->sum('quantity');
        $totalValue = $medicines->sum(fn($m) => $m->price * $m->quantity);
        return view('reports.index', compact('categories', 'medicines'));
    }
    // export to pdf
    public function exportPdf(Request $request)
    {
        $categories = Medicine::query()->distinct()->get();
        $query = Medicine::query();

        // filter by category
        if ($request->filled('category_filter')){
            $query->where('category', $request->category_filter);
        }
        
        // filter by expirtion status
        if ($request->filled('expiration_filter')){
            if($request->expiration_filter == 'expired'){
                $query->where('expiration_date', '<=',  now());
            }elseif($request->expiration_filter == 'valid'){
                $query->where('expiration_date', '>',  now());
            }
        }

        // filter by expirtion status
        if ($request->filled('report_type')){
            if($request->report_type == 'available'){
                $query->where('status', true);
            }elseif($request->report_type == 'expired'){
                $query->where('expiration_date', '<=',  now());
            }elseif($request->report_type == 'lowStock'){
                $query->where('quantity', '<=', 10);
            }
        }

        $medicines = $query->get();
        $totalMedicine = $medicines->count();
        $totalQuantity = $medicines->sum('quantity');
        $totalValue = $medicines->sum(fn($m) => $m->price * $m->quantity);

        $pdf = Pdf::loadView('reports.pdf', compact('categories', 'medicines'));
        return $pdf->download('reports.pdf');
    }
}
