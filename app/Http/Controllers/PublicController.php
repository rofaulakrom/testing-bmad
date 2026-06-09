<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Lead;

class PublicController extends Controller
{
    public function index()
    {
        $services = \App\Models\Service::take(3)->get();
        $portfolios = \App\Models\Portfolio::take(3)->get();
        return view('welcome', compact('services', 'portfolios'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        $services = \App\Models\Service::all();
        return view('pages.services', compact('services'));
    }

    public function submitLead(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company_name' => 'nullable|string|max:255',
            'message' => 'required|string'
        ]);

        Lead::create($validated);

        return back()->with('success', 'Terima kasih, ' . $validated['name'] . '. Pesan Anda telah kami terima. Tim ahli kami akan segera menghubungi Anda.');
    }
}
