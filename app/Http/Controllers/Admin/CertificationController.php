<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificationController extends Controller
{
    public function index(): View
    {
        $certifications = Certification::ordered()->paginate(12);

        return view('admin.certifications.index', compact('certifications'));
    }

    public function create(): View
    {
        return view('admin.certifications.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        if ($request->hasFile('image_file')) {
            $validated['image'] = Media::store($request->file('image_file'), 'certifications');
        }

        Certification::create($validated);

        return redirect()->route('admin.certifications.index')->with('success', 'Sertifikat/penghargaan berhasil ditambahkan.');
    }

    public function edit(Certification $certification): View
    {
        return view('admin.certifications.edit', compact('certification'));
    }

    public function update(Request $request, Certification $certification): RedirectResponse
    {
        $validated = $this->validateData($request);

        if ($request->hasFile('image_file')) {
            Media::delete($certification->image);
            $validated['image'] = Media::store($request->file('image_file'), 'certifications');
        }

        $certification->update($validated);

        return redirect()->route('admin.certifications.index')->with('success', 'Sertifikat/penghargaan berhasil diperbarui.');
    }

    public function destroy(Certification $certification): RedirectResponse
    {
        Media::delete($certification->image);

        $certification->delete();

        return redirect()->route('admin.certifications.index')->with('success', 'Sertifikat/penghargaan berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'issuer' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'string', 'max:10'],
            'type' => ['required', 'in:certification,award'],
            'image' => ['nullable', 'string', 'max:2048'],
            'image_file' => ['nullable', 'image', 'max:2048'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ], [], ['image_file' => 'file gambar']) + ['is_active' => $request->boolean('is_active')];
    }
}
