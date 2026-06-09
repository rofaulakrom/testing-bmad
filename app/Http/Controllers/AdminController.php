<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Lead;
use App\Models\Portfolio;

class AdminController extends Controller
{
    public function index()
    {
        $leads = Lead::orderBy('created_at', 'desc')->get();
        $portfoliosCount = Portfolio::count();
        return view('dashboard', compact('leads', 'portfoliosCount'));
    }
}
