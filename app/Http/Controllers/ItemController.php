<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category');

        // Kalau ada search dan tidak kosong
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('category', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $items = $query->paginate(10);

        // Tambahin ->appends supaya pagination tetap bawa query "search"
        $items->appends($request->only('search'));

        $categories = Category::all();

        return view('items.index', compact('items', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'supplier' => 'nullable|max:255',
            'purchase_date' => 'nullable|date',
            'location' => 'nullable|max:255',
            'barcode' => 'nullable|unique:items,barcode',
            'min_stock' => 'nullable|integer|min:0',
        ]);

        $item = Item::create($validated);

        // Catat transaksi awal jika quantity > 0
        if ($validated['quantity'] > 0) {
            Transaction::create([
                'item_id' => $item->id,
                'quantity_change' => $validated['quantity'],
                'type' => 'in',
                'notes' => 'Initial stock',
                'user_id' => Auth::id(),
            ]);
        }

        return redirect()->route('items.index')->with('success', 'Item created successfully.');
    }

    public function show(Item $item)
    {
        // Load relasi
        $item->load('category', 'transactions.user');
        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        /** @var User|null $user */
        $user = Auth::user();
        
        // Debugging: Log user info - PAKAI Log BUKAN \Log
        Log::info('Edit attempt', [
            'user_id' => $user ? $user->id : 'null',
            'user_role' => $user ? $user->role : 'null',
            'item_id' => $item->id
        ]);

        if (!$user || $user->role !== 'super_admin') {
            Log::warning('Unauthorized edit attempt', [
                'user_id' => $user ? $user->id : 'null',
                'user_role' => $user ? $user->role : 'null'
            ]);
            abort(403, 'Hanya Super Admin yang dapat mengedit barang.');
        }

        $categories = Category::all();
        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        /** @var User|null $user */
        $user = Auth::user();
        
        Log::info('Update attempt', [
            'user_id' => $user ? $user->id : 'null',
            'user_role' => $user ? $user->role : 'null',
            'item_id' => $item->id,
            'data' => $request->all()
        ]);

        if (!$user || $user->role !== 'super_admin') {
            Log::warning('Unauthorized update attempt', [
                'user_id' => $user ? $user->id : 'null',
                'user_role' => $user ? $user->role : 'null'
            ]);
            abort(403, 'Hanya Super Admin yang dapat mengupdate barang.');
        }

        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'supplier' => 'nullable|max:255',
            'purchase_date' => 'nullable|date',
            'location' => 'nullable|max:255',
            'barcode' => 'nullable|unique:items,barcode,' . $item->id,
            'min_stock' => 'nullable|integer|min:0',
            'status' => 'boolean',
        ]);

        $item->update($validated);
        
        Log::info('Item updated successfully', ['item_id' => $item->id]);

        return redirect()->route('items.index')->with('success', 'Item berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Log attempt
        Log::info('Delete attempt', [
            'user_id'    => $user->id ?? 'null',
            'user_email' => $user->email ?? 'null',
            'user_role'  => $user->role ?? 'null'
        ]);

        if ($user->role === 'super_admin') {
            $item->delete();
            return redirect()->route('items.index')
                ->with('success', 'Item berhasil dihapus.');
        }

        // Kalau bukan super admin (misalnya admin)
        return redirect()->route('items.index')
            ->with('error', 'Akses ditolak. Hanya Super Admin yang dapat menghapus item.');
    }

    public function adjustStock(Request $request, Item $item)
    {
        $validated = $request->validate([
            'adjustment' => 'required|integer',
            'notes' => 'nullable|string',
        ]);

        $newQuantity = $item->quantity + $validated['adjustment'];

        if ($newQuantity < 0) {
            return back()->with('error', 'Stock cannot be negative.');
        }

        $item->update(['quantity' => $newQuantity]);

        Transaction::create([
            'item_id' => $item->id,
            'quantity_change' => $validated['adjustment'],
            'type' => $validated['adjustment'] > 0 ? 'in' : 'out',
            'notes' => $validated['notes'] ?? 'Stock adjustment',
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Stock adjusted successfully.');
    }
}