<?php

namespace App\Http\Controllers;
use App\Models\category;
use App\Models\Stationary;
use Illuminate\Http\Request;

class StationaryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // eager-load category to avoid N+1 and ensure relation is available
        $stationary = Stationary::with('category')->get();
        $categories = category::all();
        return view('stationary.index', compact('stationary', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = category::all();
        return view('stationary.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $Stationary = Stationary::create($request->all());
        return redirect()->route('Stationary.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Stationary $Stationary)
    {
        // show a single stationary item
        return view('stationary.show', compact('Stationary'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stationary $Stationary)
    {
         $Stationary = Stationary::find($Stationary->id);
        $categories = category::all();
        return view('stationary.edit', compact('Stationary', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Stationary $Stationary)
    {
        $Stationary->update($request->all());
        return redirect()->route('Stationary.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stationary $Stationary)
    {
        $Stationary->delete();
        return redirect()->route('Stationary.index');
    }
}
