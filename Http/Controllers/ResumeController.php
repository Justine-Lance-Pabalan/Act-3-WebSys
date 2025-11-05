<?php
// app/Http/Controllers/ResumeController.php - ENHANCED

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResumeController extends Controller
{
    public function catalog()
    {
        // Get all users who have filled in their resume info
        $users = User::whereNotNull('full_name')
            ->whereNotNull('skills')
            ->latest()
            ->get();
        
        return view('resume.catalog', compact('users'));
    }

    public function show()
    {
        $user = Auth::user();
        return view('resume.show', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('resume.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'skills' => 'nullable|string',
            'education' => 'nullable|string',
            'experience' => 'nullable|string',
        ]);

        $user = Auth::user();
        $user->update($validated);

        return redirect()->route('resume.show')->with('success', 'Resume updated successfully!');
    }

    public function publicResume($id)
    {
        $user = User::findOrFail($id);
        return view('resume.public', compact('user'));
    }
}