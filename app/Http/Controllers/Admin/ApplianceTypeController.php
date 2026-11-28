<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplianceType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplianceTypeController extends Controller
{
    public function index(): View
    {
        $types = ApplianceType::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.appliance_types.index', compact('types'));
    }

    public function create(): View
    {
        return view('admin.appliance_types.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name_fr' => 'required|string|max:191|unique:appliance_types,name_fr',
            'name_en' => 'required|string|max:191|unique:appliance_types,name_en',
        ]);

        $validated['status'] = true;
        $validated['sort_order'] = (int) ApplianceType::max('sort_order') + 1;

        ApplianceType::create($validated);

        return redirect()->route('admin.appliance_types.index')->with('success', 'Appliance type created successfully.');
    }

    public function edit(ApplianceType $applianceType): View
    {
        return view('admin.appliance_types.edit', ['type' => $applianceType]);
    }

    public function update(Request $request, ApplianceType $applianceType): RedirectResponse
    {
        $validated = $request->validate([
            'name_fr' => 'required|string|max:191|unique:appliance_types,name_fr,' . $applianceType->id,
            'name_en' => 'required|string|max:191|unique:appliance_types,name_en,' . $applianceType->id,
        ]);

        $validated['status'] = $request->boolean('status');

        $applianceType->update($validated);

        return redirect()->route('admin.appliance_types.index')->with('success', 'Appliance type updated successfully.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
        ]);

        $count = ApplianceType::whereIn('id', $validated['ids'])->delete();

        return redirect()->route('admin.appliance_types.index')
            ->with('success', $count . ' appliance ' . ($count === 1 ? 'type' : 'types') . ' deleted successfully.');
    }

    public function destroy(ApplianceType $applianceType): RedirectResponse
    {
        $applianceType->delete();

        return redirect()->route('admin.appliance_types.index')->with('success', 'Appliance type deleted successfully.');
    }
}
