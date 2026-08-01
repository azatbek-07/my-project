<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TrainerController extends Controller
{
    public function index()
    {
        $team = Team::all();
        return view('admin.trainers.index', ['team' => $team]);
    }

    public function show($id)
    {
        $trainer = Team::findOrFail($id);
        return view('admin.trainers.show', compact('trainer'));
    }



    public function create()
    {
        return view('admin.trainers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'experience' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = $request->file('image')->store('trainers', 'public');

        Team::create([
            'name' => $validated['name'],
            'position' => $validated['position'],
            'experience' => $validated['experience'] ?? null,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.trainers')->with('success', 'Trener muvaffaqiyatli qo\'shildi.');
    }


    public function edit($id)
    {
        $trainer = Team::findOrFail($id);
        return view('admin.trainers.edit', compact('trainer'));
    }

    public function update(Request $request, $id)
    {
        $trainer = Team::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'experience' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('trainers', 'public');
            $trainer->image = $imagePath;
        }

        $trainer->name = $validated['name'];
        $trainer->position = $validated['position'];
        $trainer->experience = $validated['experience'];

        $trainer->save();

        return redirect()->route('admin.trainers')
            ->with('success', 'Trener muvaffaqiyatli yangilandi.');
    }

    public function destroy($id)
    {
        $trainer = Team::findOrFail($id);
        $trainer->delete();

        return redirect()->route('admin.trainers')->with('success', 'Trener muvaffaqiyatli o\'chirildi.');
    }
}
