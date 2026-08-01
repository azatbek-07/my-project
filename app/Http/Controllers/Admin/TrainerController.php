<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TrainerController extends Controller
{
    public function index()
    {
        return view('admin.trainers.index');
    }

    public function show()
    {
        $team = Team::all();
        return view('admin.trainers.index', ['team' => $team]);
    }
}
