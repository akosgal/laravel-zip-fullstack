<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\County;
use Illuminate\Http\Request;

class CountyController extends Controller
{
    public function index()
    {
        $counties = County::orderBy('name')->paginate(20);
        return view('admin.counties.index', compact('counties'));
    }

    public function create()
    {
        return view('admin.counties.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:counties,name'],
        ]);

        // Make sure to actually create and assign to $county
        $county = County::create($data);

        return redirect()
            ->route('admin.counties.index')
            ->with('status', "County '{$county->name}' created.");
    }

    public function destroy(County $county)
    {
        // $county here is provided by route model binding and IS defined
        if ($county->cities()->exists()) {
            return back()->withErrors("Cannot delete '{$county->name}' because it has cities.");
        }

        $county->delete();

        return back()->with('status', "County '{$county->name}' deleted.");
    }
}