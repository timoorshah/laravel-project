<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Jobs\SendFarmerNotificationJob;
use Illuminate\Http\Request;

class FarmerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $farmers = Farmer::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('farmers.index', compact('farmers', 'search'));
    }

    public function create()
    {
        return view('farmers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
        ]);

        Farmer::create($validated);

        SendFarmerNotificationJob::dispatch();

        return redirect()->route('farmers.index')
            ->with('success', 'Ú©Ø±ÙˆÙ†Ø¯Ú«Ø± Ù¾Ù‡ Ø¨Ø±ÛŒØ§Ù„ÛŒØªÙˆØ¨ Ø«Ø¨Øª Ø´Ùˆ.');
    }

    public function show(Farmer $farmer)
    {
        return view('farmers.show', compact('farmer'));
    }

    public function edit(Farmer $farmer)
    {
        return view('farmers.edit', compact('farmer'));
    }

    public function update(Request $request, Farmer $farmer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
        ]);

        $farmer->update($validated);

        return redirect()->route('farmers.index')
            ->with('success', 'Ø¯ Ú©Ø±ÙˆÙ†Ø¯Ú«Ø± Ù…Ø¹Ù„ÙˆÙ…Ø§Øª ØªØ§Ø²Ù‡ Ø´ÙˆÙ„.');
    }

    public function destroy(Farmer $farmer)
    {
        $farmer->delete();

        return redirect()->route('farmers.index')
            ->with('success', 'Ú©Ø±ÙˆÙ†Ø¯Ú«Ø± Ø­Ø°Ù Ø´Ùˆ.');
    }
}
