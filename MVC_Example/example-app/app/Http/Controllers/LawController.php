<?php

namespace App\Http\Controllers;

use App\Models\Law;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class LawController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour voir les fichiers.');
        }
   
        $laws = Law::all();
        return view('laws.index', compact('laws'));
        //
    }

    public function viewLaw($id)
{
    $law = Law::findOrFail($id);

    return response($law->file_data)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="'.$law->title.'.pdf"');
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Law $law)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Law $law)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Law $law)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Law $law)
    {
        //
    }
}
