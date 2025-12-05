<?php

namespace App\Http\Controllers;

use App\Models\PokemonSet;
use Illuminate\Http\Request;

class PokemonSetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sets = PokemonSet::all();

        return view('pokemon_sets.index', compact('sets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('pokemon_sets.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'release_year' => 'nullable|integer',
        ]);

        PokemonSet::create($request->only(['name', 'release_year']));

        return redirect()->route('pokemon_sets.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(PokemonSet $pokemonSet)
    {
        return view('pokemon_sets.show', compact('pokemonSet'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PokemonSet $pokemonSet)
    {
        return view('pokemon_sets.edit', compact('pokemonSet'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PokemonSet $pokemonSet)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'release_year' => 'nullable|integer',
        ]);

        $pokemonSet->update($request->only(['name', 'release_year']));

        return redirect()->route('pokemon_sets.show', $pokemonSet);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PokemonSet $pokemonSet)
    {
        $pokemonSet->delete();

        return redirect()->route('pokemon_sets.index');
    }
}
