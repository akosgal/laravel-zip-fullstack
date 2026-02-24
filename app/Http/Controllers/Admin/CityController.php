<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\County;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        // Define ONLY $cities; do not pass a non-existent $city.
        $cities = City::with('county')->orderBy('name')->paginate(25);
        return view('admin.cities.index', compact('cities'));
    }

    public function create()
    {
        $counties = County::orderBy('name')->get();
        return view('admin.cities.create', compact('counties'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'postal_code' => ['required', 'string', 'max:10'],
            'name'        => ['required', 'string', 'max:255'],
            'county_id'   => ['required', 'exists:counties,id'],
        ]);

        // Actually create the city and assign it to $city here.
        $city = City::create($data);

        return redirect()
            ->route('admin.cities.index')
            ->with('status', "City '{$city->name}' created.");
    }

    public function destroy(City $city) // Route model binding provides a valid $city here
    {
        $name = $city->name;
        $city->delete();

        return back()->with('status', "City '{$name}' deleted.");
    }
}