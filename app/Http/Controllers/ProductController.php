<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Product::class);
        $products = Product::with('inventory')->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $this->authorize('create', Product::class);
        return view('products.create');
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $this->authorize('create', Product::class);
        try {
            $product = Product::create($request->validated());
            \App\Models\Inventory::create(['product_id' => $product->id, 'quantity' => 0]);
            return redirect()->route('products.index')->with('success', 'Product created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function edit(Product $product)
    {
        $this->authorize('update', $product);
        return view('products.edit', compact('product'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);
        try {
            $product->update($request->validated());
            return redirect()->route('products.index')->with('success', 'Product updated!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);
        try {
            // Check if inventory exists and delete if needed
            $inventory = $product->inventory;
            if ($inventory) {
                $inventory->delete();
            }
            $product->delete();
            return redirect()->route('products.index')->with('success', 'Product deleted!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}