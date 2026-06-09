<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function storePublic(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company_name' => 'nullable|string|max:255',
            'service_interest' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        Lead::create($validated);

        return redirect()->back()->with('success', 'Terima kasih, ' . $validated['name'] . '. Pesan Anda telah kami terima dan akan segera kami tindaklanjuti.');
    }

    public function index()
    {
        $leads = Lead::latest()->get();
        return view('admin.leads.index', compact('leads'));
    }

    public function updateStatus(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,contacted,closed'
        ]);

        $lead->update(['status' => $validated['status']]);

        return redirect()->route('admin.leads.index')->with('success', 'Status prospek berhasil diperbarui.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();
        return redirect()->route('admin.leads.index')->with('success', 'Data prospek berhasil dihapus.');
    }
}
