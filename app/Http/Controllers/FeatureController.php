<?php

namespace App\Http\Controllers;

use App\Models\Feature;
use App\Models\Module;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['feature'] = Feature::with('module')->get();
        // return $data;
        return view('feature.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $data['module'] = Module::all();
        $data['module_id'] = $request->module_id ?? 'x';
        return view('feature.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Feature::create([
            'module_id' => $request->module_id,
            'name' => $request->name,
            'desc' => $request->desc,
        ]);
        return redirect(route('feature.index'))->with('sukses','berhasil tambah data fitur ' . $request->name);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
