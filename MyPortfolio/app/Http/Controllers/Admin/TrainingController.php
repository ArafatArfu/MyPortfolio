<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index()
    {
        $trainings = Training::ordered()->get();
        return view('admin.training.index', compact('trainings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'certificate_url' => 'nullable|string|max:255',
            'completion_date' => 'nullable|date',
            'description' => 'nullable|string',
            'skills' => 'nullable|array',
            'duration' => 'nullable|integer',
            'sort_order' => 'nullable|integer',
        ]);

        Training::create($validated);

        return redirect()->back()->with('success', 'Training added successfully!');
    }

    public function update(Request $request, Training $training)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'certificate_url' => 'nullable|string|max:255',
            'completion_date' => 'nullable|date',
            'description' => 'nullable|string',
            'skills' => 'nullable|array',
            'duration' => 'nullable|integer',
            'sort_order' => 'nullable|integer',
        ]);

        $training->update($validated);

        return redirect()->back()->with('success', 'Training updated successfully!');
    }

    public function destroy(Training $training)
    {
        $training->delete();
        return redirect()->back()->with('success', 'Training deleted successfully!');
    }
}
