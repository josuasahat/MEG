<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advantage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdvantageController extends Controller
{
    public function index(): View
    {
        $advantages = Advantage::ordered()->paginate(10);

        return view('admin.advantages.index', compact('advantages'));
    }

    public function create(): View
    {
        return view('admin.advantages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Advantage::create($this->validateData($request));

        return redirect()->route('admin.advantages.index')->with('success', 'Keunggulan berhasil ditambahkan.');
    }

    public function edit(Advantage $advantage): View
    {
        return view('admin.advantages.edit', compact('advantage'));
    }

    public function update(Request $request, Advantage $advantage): RedirectResponse
    {
        $advantage->update($this->validateData($request));

        return redirect()->route('admin.advantages.index')->with('success', 'Keunggulan berhasil diperbarui.');
    }

    public function destroy(Advantage $advantage): RedirectResponse
    {
        $advantage->delete();

        return redirect()->route('admin.advantages.index')->with('success', 'Keunggulan berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'text' => ['required', 'string', 'max:255'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
