<?php
// app/Http/Controllers/ReportController.php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function stockReport(Request $request)
    {
        $query = Item::with('category');
        
        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        // Filter by low stock
        if ($request->has('low_stock') && $request->low_stock == 'true') {
            $query->whereColumn('quantity', '<=', 'min_stock');
        }
        
        // Filter by category
        if ($request->has('category_id') && $request->category_id != 'all') {
            $query->where('category_id', $request->category_id);
        }
        
        $items = $query->orderBy('name')->get();
        $categories = Category::all();
        
        return view('reports.stock', compact('items', 'categories'));
    }

    public function transactionReport(Request $request)
{
    $query = Transaction::with(['item.category', 'user']);
    
    // Filter by date range
    if ($request->has('start_date') && $request->start_date) {
        $query->whereDate('created_at', '>=', $request->start_date);
    }
    
    if ($request->has('end_date') && $request->end_date) {
        $query->whereDate('created_at', '<=', $request->end_date);
    }
    
    // Filter by type
    if ($request->has('type') && $request->type != 'all') {
        $query->where('type', $request->type);
    }
    
    $transactions = $query->orderBy('created_at', 'desc')->paginate(20);
    
    // Calculate totals
    $totalIn = $transactions->where('type', 'in')->sum('quantity_change');
    $totalOut = $transactions->where('type', 'out')->sum('quantity_change');
    $netChange = $totalIn + $totalOut; // Out is already negative
    
    return view('reports.transactions', compact('transactions', 'netChange'));
}
}