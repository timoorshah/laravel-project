<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use Illuminate\Http\Request;

class CropController extends Controller
{
    // Ø¯ Ù…Ø­ØµÙˆÙ„Ø§ØªÙˆ Ù„ÛØ³ØªØŒ Search Ø§Ùˆ Pagination
    public function index(Request $request)
    {
        $search = $request->input('search');

        $crops = Crop::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%")
                    ->orWhere('season', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('crops.index', compact('crops', 'search'));
    }

    // Ø¯ Ù†ÙˆÙŠ Ù…Ø­ØµÙˆÙ„ ÙÙˆØ±Ù…
    public function create()
    {
        return view('crops.create');
    }

    // Ø¯ Ù…Ø­ØµÙˆÙ„ Ø«Ø¨ØªÙˆÙ„
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'season' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        Crop::create($validated);

        return redirect()->route('crops.index')
            ->with('success', 'Ù…Ø­ØµÙˆÙ„ Ù¾Ù‡ Ø¨Ø±ÛŒØ§Ù„ÛŒØªÙˆØ¨ Ø«Ø¨Øª Ø´Ùˆ!');
    }

    // Ø¯ ÛŒÙˆÙ‡ Ù…Ø­ØµÙˆÙ„ Ù…Ø¹Ù„ÙˆÙ…Ø§Øª
    public function show(Crop $crop)
    {
        return view('crops.show', compact('crop'));
    }

    // Ø¯ Ù…Ø­ØµÙˆÙ„ Ø¯ Ø³Ù…ÙˆÙ† ÙÙˆØ±Ù…
    public function edit(Crop $crop)
    {
        return view('crops.edit', compact('crop'));
    }

    // Ø¯ Ù…Ø­ØµÙˆÙ„ Ù…Ø¹Ù„ÙˆÙ…Ø§Øª ØªØ§Ø²Ù‡ Ú©ÙˆÙ„
    public function update(Request $request, Crop $crop)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'season' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $crop->update($validated);

        return redirect()->route('crops.index')
            ->with('success', 'Ø¯ Ù…Ø­ØµÙˆÙ„ Ù…Ø¹Ù„ÙˆÙ…Ø§Øª ØªØ§Ø²Ù‡ Ø´ÙˆÙ„!');
    }

    // Ø¯ Ù…Ø­ØµÙˆÙ„ Ø­Ø°Ù Ú©ÙˆÙ„
    public function destroy(Crop $crop)
    {
        $crop->delete();

        return redirect()->route('crops.index')
            ->with('success', 'Ù…Ø­ØµÙˆÙ„ Ø­Ø°Ù Ø´Ùˆ!');
    }
}
