<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Application $application)
    {
        abort_unless($application->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'text'   => 'required|string|min:5',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $application->review()->create([
            'user_id' => $request->user()->id,
            'text'    => $data['text'],
            'rating'  => $data['rating'],
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Отзыв сохранён.');
    }
}