<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(): View
    {
        $brands = Brand::latest()->get();

        return view('admin.brands.index', compact('brands'));
    }

    public function create(): View
    {
        return view('admin.brands.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191|unique:brands,name',
            'type' => 'required|in:residential,commercial',
        ]);

        $validated['status'] = true;

        Brand::create($validated);

        return redirect()->route('admin.brands.index')->with('success', 'Brand created successfully.');
    }

    public function edit(Brand $brand): View
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191|unique:brands,name,' . $brand->id,
            'type' => 'required|in:residential,commercial',
        ]);

        $validated['status'] = $request->boolean('status');

        $brand->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['status' => $brand->status]);
        }

        return redirect()->route('admin.brands.index')->with('success', 'Brand updated successfully.');
    }

    public function destroy(Request $request, Brand $brand): RedirectResponse|JsonResponse
    {
        $brand->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.brands.index')->with('success', 'Brand deleted successfully.');
    }
}
