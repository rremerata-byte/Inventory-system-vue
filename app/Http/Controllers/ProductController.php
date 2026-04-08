<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Search by product name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->orderBy('name')->paginate(15);
        $products->appends($request->only(['search', 'category']));

        if ($request->wantsJson()) {
            return response()->json($products);
        }

        $categories = Category::all();
        $view = auth()->user()?->role === 'admin'
            ? 'admin.products.index'
            : 'user.products.index';

        return view($view, compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:products',
            'price' => 'required|numeric|min:0',
            'unit_cost' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product = Product::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Product Created',
            'details' => "Product '{$product->name}' created",
            'color_class' => 'badge-success'
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Product created successfully',
                'data' => $product->load('category')
            ], 201);
        }

        return redirect()->route('products.index')->with('success', 'Product created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product, Request $request)
    {
        if ($request->wantsJson()) {
            return response()->json($product->load('category'));
        }

        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $this->authorize('admin');
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $this->authorize('admin');

        $validated = $request->validate([
            'name' => 'required|unique:products,name,' . $product->id,
            'price' => 'required|numeric|min:0',
            'unit_cost' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        $oldName = $product->name;
        $product->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Product Updated',
            'details' => "Product '{$oldName}' updated",
            'color_class' => 'badge-info'
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Product updated successfully',
                'data' => $product->load('category')
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product, Request $request)
    {
        $this->authorize('admin');

        $name = $product->name;
        $product->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Product Deleted',
            'details' => "Product '{$name}' deleted",
            'color_class' => 'badge-danger'
        ]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Product deleted successfully']);
        }

        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }

    /**
     * Add stock to product (API endpoint)
     */
    public function addStock(Request $request)
    {
        $this->authorize('admin');

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $product->increment('stock', $validated['quantity']);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Stock Added',
            'details' => "Added {$validated['quantity']} to '{$product->name}'",
            'color_class' => 'badge-success'
        ]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Stock updated successfully', 'data' => $product->fresh()]);
        }

        return redirect()->route('products.index')->with('success', 'Stock updated successfully!');
    }

    /**
     * Authorize admin actions
     */
    private function authorize($role)
    {
        if (auth()->user()->role !== $role) {
            abort(403, 'Unauthorized action.');
        }
    }
}
