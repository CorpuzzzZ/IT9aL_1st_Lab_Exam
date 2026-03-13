<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    /**
     * Display all characters
     */
    public function index()
    {
        $characters = Character::latest()->get();

        return view('characters.index', compact('characters'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('characters.create');
    }

    /**
     * Store new character
     */
    public function store(Request $request)
    {
        // VALIDATION
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'category' => 'required|string|max:255',
        ]);

        try {

            Character::create($validated);

            return redirect()
                ->route('characters.index')
                ->with('success', 'Character added successfully!');

        } catch (\Exception $e) {

            return back()
                ->with('error', 'Failed to add character.')
                ->withInput();
        }
    }

    /**
     * Show edit form
     */
    public function edit(Character $character)
    {
        return view('characters.edit', compact('character'));
    }

    /**
     * Update character
     */
    public function update(Request $request, Character $character)
    {
        // VALIDATION
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'category' => 'required|string|max:255',
        ]);

        try {

            $character->update($validated);

            return redirect()
                ->route('characters.index')
                ->with('success', 'Character updated successfully!');

        } catch (\Exception $e) {

            return back()
                ->with('error', 'Update failed.')
                ->withInput();
        }
    }

    /**
     * Delete character
     */
    public function destroy(Character $character)
    {
        try {

            $character->delete();

            return redirect()
                ->route('characters.index')
                ->with('success', 'Character deleted successfully!');

        } catch (\Exception $e) {

            return redirect()
                ->route('characters.index')
                ->with('error', 'Delete failed.');
        }
    }
}