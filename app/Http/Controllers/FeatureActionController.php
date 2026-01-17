<?php

namespace App\Http\Controllers;

use App\Models\Feature;
use App\Models\FeatureAction;
use Illuminate\Http\Request;

class FeatureActionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['featureAction'] = FeatureAction::with('feature')->get();
        return view('feature_action.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $data['feature'] = Feature::with('module')->get()
            ->groupBy(function($q){
                return $q->module->name;
            });
        // return $data;
        $data['feature_id'] = $request->feature_id ?? 'x';
        return view('feature_action.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // return $request->all();
        FeatureAction::create([
            'feature_id' => $request->feature_id,
            'name' => $request->name,
            'desc' => $request->desc,
            'manual_book' => $request->manualBook,
        ]);
        return redirect(route('featureaction.index'))->with('sukses','berhasil tambah data fitur ' . $request->name);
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
