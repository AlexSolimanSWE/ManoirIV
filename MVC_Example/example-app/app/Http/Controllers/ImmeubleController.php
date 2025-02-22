<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Immeuble;
use Illuminate\Support\Facades\Auth;

class ImmeubleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $immeubles = Immeuble::all();

        return view('immeubles.index', compact('immeubles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Action non autorisée.');
        }
        return view('immeubles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Action non autorisée.');
        }
        $request->validate([
        'nom' => 'required|string',
        'etages' => 'required|integer',
        'adresse' => 'required|string',
        'population' => 'required|integer',
        'garages' => 'required|integer',
        
        ]);
        Immeuble::create($request->all());

        return redirect()->route('immeubles.index')
                ->with('success','Immeuble ajouté avec succès.');


    }

    /**
     * Display the specified resource.
     */
    public function show(Immeuble $immeuble)
    {
        //

        return view('immeubles.show', compact('immeuble'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Action non autorisée.');
        }
            $immeuble = Immeuble::findOrFail($id);

        //
        return view('immeubles.edit', compact('immeuble'));
    }
    
        
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Immeuble $immeuble)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Action non autorisée.');
        }
        $request->validate([
            'etages' => 'required|integer',
            'adresse' => 'required|string',
            'population' => 'required|integer',
            ]);
        //

        $immeuble ->update($request->all());

        return redirect()->route('immeubles.index')
                ->with('success','Immeuble modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Immeuble $immeuble)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
        abort(403, 'UAction non autorisée.');
    }
        //
        $immeuble ->delete();

        return redirect()->route('immeubles.index')
                ->with('success','Immeuble supprimé avec succès.');
    }
}
