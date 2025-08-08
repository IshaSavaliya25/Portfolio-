<?php

// app/Http/Controllers/PortfolioController.php

namespace App\Http\Controllers;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('home', [
            'name' => 'Isha Savaliya',
            'title' => '3rd Year Engineering Student',
            'bio' => 'Passionate developer skilled in Flutter, Laravel, and full-stack projects.',
            'skills' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'Laravel', 'Flutter'],
            'projects' => [
                ['title' => 'Metro Planner', 'desc' => 'Shortest path calculator using Dijkstra’s algorithm.'],
                ['title' => 'Event Manager', 'desc' => 'Laravel-based event system with Android frontend.']
            ]
        ]);
    }
}

