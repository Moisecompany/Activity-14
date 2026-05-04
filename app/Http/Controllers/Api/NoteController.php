<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    // GET: List all notes
    public function index()
    {
        return response()->json(Note::all(), 200);
    }

    // POST: Create a new note
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'body' => 'required|string',
            'classification' => 'required|string|max:100',
        ]);

        $note = Note::create($validated);
        return response()->json($note, 201);
    }

    // GET: Show a specific note
    public function show(string $id)
    {
        $note = Note::findOrFail($id);
        return response()->json($note, 200);
    }

    // PUT/PATCH: Edit an existing note (Open to anyone)
    public function update(Request $request, string $id)
    {
        $note = Note::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'author' => 'sometimes|required|string|max:255',
            'body' => 'sometimes|required|string',
            'classification' => 'sometimes|required|string|max:100',
        ]);

        $note->update($validated);
        return response()->json($note, 200);
    }

    // DELETE: Remove a note
    public function destroy(string $id)
    {
        $note = Note::findOrFail($id);
        $note->delete();
        return response()->json(['message' => 'Note deleted successfully'], 200);
    }
}