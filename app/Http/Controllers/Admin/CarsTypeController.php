<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarsType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarsTypeController extends Controller
{
    public function index()
    {
        $types = CarsType::latest()->get();
        return view('admin.carstype.index', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('name');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('carstype', 'public');
        }

        CarsType::create($data);

        return redirect()->back()->with('success', 'Tipe mobil berhasil ditambahkan.');
    }

    public function update(Request $request, CarsType $carstype)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('name');

        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($carstype->image) {
                Storage::disk('public')->delete($carstype->image);
            }

            $data['image'] = $request->file('image')->store('carstype', 'public');
        }

        $carstype->update($data);

        return redirect()->back()->with('success', 'Tipe mobil berhasil diperbarui.');
    }

    public function destroy(CarsType $carstype)
    {
        if ($carstype->image) {
            Storage::disk('public')->delete($carstype->image);
        }

        $carstype->delete();

        return redirect()->back()->with('success', 'Tipe mobil berhasil dihapus.');
    }
}
