<?php

namespace App\Http\Controllers;

use App\Models\Week;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class WeekController extends Controller
{
    public function showLogin($weekSlug)
    {
        $week = Week::where('slug', $weekSlug)->firstOrFail();
        return view('weeks.login', compact('week'));
    }

    public function authenticate(Request $request, $weekSlug)
    {
        $week = Week::where('slug', $weekSlug)->firstOrFail();
        
        if (Hash::check($request->password, $week->password)) {
            session(['authenticated_week_' . $week->id => true]);
            return redirect()->route('week.camps', $weekSlug);
        }
        
        return back()->withErrors(['password' => 'Onjuist wachtwoord']);
    }

    public function showCamps($weekSlug)
    {
        $week = Week::where('slug', $weekSlug)->with('camps')->firstOrFail();
        return view('weeks.camps', compact('week'));
    }
}