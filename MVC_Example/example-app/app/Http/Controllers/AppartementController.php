<?php

namespace App\Http\Controllers;

use App\Models\Appartement;
use App\Models\Immeuble;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Contrat;
use App\Models\Coproprietaire;

class AppartementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Immeuble $immeuble)
    {
        $appartements = Appartement::where('immeuble_id', $immeuble->id)->get();
        //
        return view('appartements.index', compact('appartements', 'immeuble'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Action non autorisée.');
        }
        $immeubles = Immeuble::all();
    return view('appartements.create', compact('immeubles'));
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Action non autorisée.');
        }
        $request->validate([
            'name' => 'required|string',
            'etage' => 'required|integer',
            'nb_pieces' => 'required|integer',
            'balcon' => 'required|boolean',
            'immeuble_id' => 'required|integer',
            'available' => 'required|boolean',
        ]); 
        $appartement = Appartement::create($request->all());

        return redirect()->route('home')->with('success','');
    }

    /**
     * Display the specified resource.
     */
    public function show(Immeuble $immeuble, Appartement $appartement) 
{
    return view('appartements.show', compact('immeuble', 'appartement'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        if (!Auth::check() || Auth::
            user()->role !== 'admin') {
                abort(403, 'Action non autorisée.');
            }
            $appartement = Appartement::findOrFail($id);
            return view('appartements.edit', compact('appartement'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appartement $appartement)
    {

        if (!Auth::check() || Auth::
            user()->role !== 'admin') {
                abort(403, 'Action non autorisée.');
            }

            $request->validate([
                'name'=> 'required|string',
                'etage'=> 'required|integer',
                'nb_pieces'=> 'required|integer',
                'balcon'=> 'required|boolean',
                'immeuble_id'=> 'required|integer',
                'available'=> 'required|boolean',
                ]);
            $appartement->update($request->all());
            return redirect()->route('appartements.index')->with('success','Appartement modifié avec succès.');
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appartement $appartement)
    {
        //
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'UAction non autorisée.');
        }

        $appartement->delete();
        return redirect()->route('appartements.index')->with('success','');
    }

     /**
     * Postuler en tant que coprop.
     */

    public function apply(Appartement $appartement)
{
    
    $user = Auth::user();

    $coproprietaire = Coproprietaire::firstOrCreate(
        ['nom' => $user->name] 
    );

    if (!$appartement->available) {
        return redirect()->back()->with('error', 'Cet appartement n\'est plus disponible.');
    }

  
    Contrat::create([
        'cpp_id' => $coproprietaire->id, 
        'imm_id' => $appartement->immeuble_id, 
        'app_id' => $appartement->id, 
    ]);


    $appartement->update(['available' => false]);

    return redirect()->route('appartements.show', [$appartement->immeuble_id, $appartement->id])
                     ->with('success', 'Votre candidature a été envoyée avec succès.');
}

    
}
