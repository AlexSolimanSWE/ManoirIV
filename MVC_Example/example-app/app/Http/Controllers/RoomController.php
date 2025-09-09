<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::all();
        return view('rooms.index', compact('rooms'));
    }

    public function show($id)
    {
        $room = Room::findOrFail($id);
        return view('rooms.show', compact('room'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image_path' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

       if ($request->hasFile('image')) {
        $file = $request->file('image');
        // Create a unique file name, for example by appending a timestamp
        $filename = time() . '_' . $file->getClientOriginalName();
        // Move the file to the public/assets directory
        $file->move(public_path('assets/places'), $filename);
        
        // Set the image path into your data to be saved
        $validatedData['path'] = $filename;
    }

    
    Room::create($validatedData);

    return redirect()->back()->with('success', 'Lieu ajouté avec succès!');
}

    public function edit($id)
    {
        $room = Room::findOrFail($id);
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image'  => 'required|mimes:jpg,jpeg,png,gif,webp,mp4|max:512000',
            'description' => 'required|string',
        ]);

        $room = Room::findOrFail($id);
        $room->update($request->all());

        return redirect()->route('rooms.index')->with('success', 'Room updated successfully.');
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully.');
    }
}
