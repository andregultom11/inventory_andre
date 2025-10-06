<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();
        $lowStockItems = Item::whereColumn('quantity', '<=', 'min_stock')->count();
        $totalCategories = Category::count();
        
        $recentTransactions = Transaction::with('item')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        $lowStockItemsList = Item::whereColumn('quantity', '<=', 'min_stock')
            ->orderBy('quantity', 'asc')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalItems', 
            'lowStockItems', 
            'totalCategories',
            'recentTransactions',
            'lowStockItemsList'
        ));
    }
}