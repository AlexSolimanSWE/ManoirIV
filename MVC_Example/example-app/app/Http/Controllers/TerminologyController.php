<?php

namespace App\Http\Controllers;

use App\Models\Terminologie;
use Illuminate\Http\Request;

class TerminologyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $terminologies = Terminologie::all();
        return view('terminology.index', compact('terminologies'));
        //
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
    public function show(Terminologie $terminologie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Terminologie $terminologie)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Terminologie $terminologie)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Terminologie $terminologie)
    {
        //
    }
}
