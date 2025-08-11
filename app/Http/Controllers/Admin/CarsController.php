<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cars;
use App\Models\CarsType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarsController extends Controller
{
    public function index()
    {
        $cars = Cars::with('type')->latest()->get();
        $types = CarsType::all(); // untuk dropdown tipe mobil
        return view('admin.cars.index', compact('cars', 'types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'nullable|string|max:255',
            'brand'         => 'nullable|string|max:255',
            'cars_type_id'  => 'nullable|exists:cars_types,id',
            'price'         => 'nullable|numeric',
            'year'          => 'nullable|digits:4|integer',
            'description'   => 'nullable|string',
            'status'        => 'nullable|in:available,rented,maintenance',
            'images.*'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'name', 'brand', 'cars_type_id', 'price', 'year', 'description', 'status'
        ]);

        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $images[] = $image->store('cars', 'public');
            }
        }

        $data['images'] = $images;

        Cars::create($data);

        return redirect()->back()->with('success', 'Mobil berhasil ditambahkan.');
    }

    public function update(Request $request, Cars $car)
    {
        $request->validate([
            'name'          => 'nullable|string|max:255',
            'brand'         => 'nullable|string|max:255',
            'cars_type_id'  => 'nullable|exists:cars_types,id',
            'price'         => 'nullable|numeric',
            'year'          => 'nullable|digits:4|integer',
            'description'   => 'nullable|string',
            'status'        => 'nullable|in:available,rented,maintenance',
            'images.*'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'name', 'brand', 'cars_type_id', 'price', 'year', 'description', 'status'
        ]);

        if ($request->hasFile('images')) {
            // Hapus semua gambar lama
            if ($car->images && is_array($car->images)) {
                foreach ($car->images as $img) {
                    Storage::disk('public')->delete($img);
                }
            }

            $newImages = [];
            foreach ($request->file('images') as $image) {
                $newImages[] = $image->store('cars', 'public');
            }
            $data['images'] = $newImages;
        }

        $car->update($data);

        return redirect()->back()->with('success', 'Mobil berhasil diperbarui.');
    }

    public function destroy(Cars $car)
    {
        if ($car->images && is_array($car->images)) {
            foreach ($car->images as $img) {
                Storage::disk('public')->delete($img);
            }
        }

        $car->delete();

        return redirect()->back()->with('success', 'Mobil berhasil dihapus.');
    }
}
