<?php

namespace App\Http\Controllers;

use App\Models\Field;
use App\Models\Farmer;
use Illuminate\Http\Request;

class FieldController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $fields = Field::with('farmer')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhereHas('farmer', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('fields.index', compact('fields', 'search'));
    }

    public function create()
    {
        $farmers = Farmer::all();
        return view('fields.create', compact('farmers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'area' => 'nullable|numeric',
            'farmer_id' => 'nullable|exists:farmers,id',
        ]);

        Field::create($validated);

        return redirect()->route('fields.index')
            ->with('success', 'ÚÙ…Ú©Ù‡ Ù¾Ù‡ Ø¨Ø±ÛŒØ§Ù„ÛŒØªÙˆØ¨ Ø«Ø¨Øª Ø´ÙˆÙ‡!');
    }

    public function show(Field $field)
    {
        $field->load('farmer');
        return view('fields.show', compact('field'));
    }

    public function edit(Field $field)
    {
        $farmers = Farmer::all();
        return view('fields.edit', compact('field', 'farmers'));
    }

    public function update(Request $request, Field $field)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'area' => 'nullable|numeric',
            'farmer_id' => 'nullable|exists:farmers,id',
        ]);

        $field->update($validated);

        return redirect()->route('fields.index')
            ->with('success', 'Ø¯ ÚÙ…Ú©Û Ù…Ø¹Ù„ÙˆÙ…Ø§Øª ØªØ§Ø²Ù‡ Ø´ÙˆÙ„!');
    }

    public function destroy(Field $field)
    {
        $field->delete();

        return redirect()->route('fields.index')
            ->with('success', 'ÚÙ…Ú©Ù‡ Ø­Ø°Ù Ø´ÙˆÙ‡!');
    }
}
