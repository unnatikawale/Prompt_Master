<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CountryCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CountryCodeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countryCodes = CountryCode::latest()->paginate(10);
        return view('admin.country-code.index', compact('countryCodes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.country-code.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!Session::has('admin')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:country_codes,name',
            'code' => 'required|string|max:10|unique:country_codes,code',
            'iso_code' => 'nullable|string|max:3',
        ]);

        CountryCode::create($validated);

        return redirect()->route('admin.country-codes.index')
            ->with('success', 'Country code created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CountryCode $countryCode)
    {
        if (!Session::has('admin')) {
            return redirect()->route('admin.login');
        }
        
        return view('admin.country-code.edit', compact('countryCode'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CountryCode $countryCode)
    {
        if (!Session::has('admin')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:country_codes,name,' . $countryCode->id,
            'code' => 'required|string|max:10|unique:country_codes,code,' . $countryCode->id,
            'iso_code' => 'nullable|string|max:3',
        ]);

        $countryCode->update($validated);

        return redirect()->route('admin.country-codes.index')
            ->with('success', 'Country code updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CountryCode $countryCode)
    {
        if (!Session::has('admin')) {
            return redirect()->route('admin.login');
        }

        $countryCode->delete();

        return redirect()->route('admin.country-codes.index')
            ->with('success', 'Country code deleted successfully');
    }
}
