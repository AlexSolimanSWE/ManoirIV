<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FileController extends Controller
{


    public function mainIndex()
    {

        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour voir les fichiers.');
        }
        
        return view('files.index'); 
    }
    /**
     * Display a listing of the resource.
     */
    public function index($category)
    {

        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour voir les fichiers.');
        }
   
        $files = File::where('category', $category)->get();

        if (view()->exists("files.$category.index")) {
            return view("files.$category.index", compact('files', 'category'));
        } else {
            return abort(404, "View not found: files.$category.index");
        }
    }

    
    /**
     * Search for files across all categories.
     */
    public function search(Request $request)
{

    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Vous devez être connecté pour voir les fichiers.');
    }
    $query = $request->input('query');
    $category = $request->input('category', 'Tous'); // Default to 'Tous'

    $searchResults = File::when(!empty($query), function ($queryBuilder) use ($query) {
            return $queryBuilder->where('title', 'LIKE', "%$query%");
        })
        ->when($category !== 'Tous', function ($queryBuilder) use ($category) {
            return $queryBuilder->where('category', $category);
        })
        ->get();

    return view('files.search_results', compact('searchResults', 'query', 'category'));
}
    public function upload(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'category' => 'required|string|max:255',
        'file' => 'required|mimes:pdf|max:20480', // Max 20MB
    ]);

    $file = $request->file('file');
    $binaryData = file_get_contents($file->getRealPath());

    File::create([
        'title' => $request->title,
        'category' => $request->category,
        'file_data' => $binaryData,
    ]);

    return back()->with('success', 'Fichier téléchargé avec succès.');
}
public function viewFile($id)
{
    $file = File::findOrFail($id);

    return response($file->file_data)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="'.$file->title.'.pdf"');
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
    public function show(File $file)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(File $file)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, File $file)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(File $file)
    {
        //
    }
}
