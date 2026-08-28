<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyValue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyValueController extends Controller
{
    public function index(): View
    {
        $companyValues = CompanyValue::ordered()->paginate(10);

        return view('admin.company-values.index', compact('companyValues'));
    }

    public function create(): View
    {
        return view('admin.company-values.create');
    }

    public function store(Request $request): RedirectResponse
    {
        CompanyValue::create($this->validateData($request));

        return redirect()->route('admin.company-values.index')->with('success', 'Nilai perusahaan berhasil ditambahkan.');
    }

    public function edit(CompanyValue $companyValue): View
    {
        return view('admin.company-values.edit', compact('companyValue'));
    }

    public function update(Request $request, CompanyValue $companyValue): RedirectResponse
    {
        $companyValue->update($this->validateData($request));

        return redirect()->route('admin.company-values.index')->with('success', 'Nilai perusahaan berhasil diperbarui.');
    }

    public function destroy(CompanyValue $companyValue): RedirectResponse
    {
        $companyValue->delete();

        return redirect()->route('admin.company-values.index')->with('success', 'Nilai perusahaan berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'color' => ['required', 'in:gold,navy,teal'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
