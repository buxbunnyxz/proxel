<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Zipcode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ZipcodeController extends Controller
{
    public function index(): View
    {
        $zipcodes = Zipcode::latest()->get();

        return view('admin.zipcodes.index', compact('zipcodes'));
    }

    public function create(): View
    {
        return view('admin.zipcodes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'zip' => 'required|string|max:10|unique:zipcodes,zip',
        ]);

        $validated['status'] = $request->boolean('status', true);

        Zipcode::create($validated);

        return redirect()->route('admin.zipcodes.index')->with('success', 'Zip code created successfully.');
    }

    public function edit(Zipcode $zipcode): View
    {
        return view('admin.zipcodes.edit', compact('zipcode'));
    }

    public function update(Request $request, Zipcode $zipcode): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'zip' => 'required|string|max:10|unique:zipcodes,zip,' . $zipcode->id,
        ]);

        $validated['status'] = $request->boolean('status');

        $zipcode->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['status' => $zipcode->status]);
        }

        return redirect()->route('admin.zipcodes.index')->with('success', 'Zip code updated successfully.');
    }

    public function destroy(Zipcode $zipcode): RedirectResponse
    {
        $zipcode->delete();

        return redirect()->route('admin.zipcodes.index')->with('success', 'Zip code deleted successfully.');
    }

    public function bulkStatus(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:zipcodes,id',
            'status' => 'required|boolean',
        ]);

        Zipcode::whereIn('id', $validated['ids'])->update(['status' => $validated['status']]);

        return response()->json(['status' => (bool) $validated['status']]);
    }
}
