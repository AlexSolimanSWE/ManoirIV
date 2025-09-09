<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $places = Place::all(); 
        return view('places.index', compact('places'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        if (!Auth::check() || Auth::user()->role !== 'admin') {
        abort(403, 'Action non autorisée.');

        }
            return view('places.create');
    
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // Validate the inputs including the image file
    $validatedData = $request->validate([
        'name'        => 'required|string',
        'description' => 'required|string',
        'address'     => 'required|string',
       'image'       => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
    ]);

    // Handle the file upload
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        // Create a unique file name, for example by appending a timestamp
        $filename = time() . '_' . $file->getClientOriginalName();
        // Move the file to the public/assets directory
        $file->move(public_path('assets/places'), $filename);
        
        // Set the image path into your data to be saved
        $validatedData['path'] = $filename;
    }

    // Create the new Place record using mass assignment
    Place::create($validatedData);

    return redirect()->back()->with('success', 'Lieu ajouté avec succès!');
}
    /**
     * Display the specified resource.
     */
    public function show(Place $place)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Place $place)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Place $place)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Place $place)
    {
        //
    }
}
