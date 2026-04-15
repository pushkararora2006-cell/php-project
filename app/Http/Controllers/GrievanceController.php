<?php

namespace App\Http\Controllers;

use App\Models\Grievance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class GrievanceController extends Controller
{
    public function index(Request $request)
    {
        $grievances = $request->user()
            ->grievances()
            ->latest()
            ->paginate(10);

        return view('grievances.index', compact('grievances'));
    }

    public function create()
    {
        $categories = [
            'Academic',
            'Hostel',
            'Transport',
            'Library',
            'Fees',
            'Other',
        ];

        return view('grievances.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $categories = [
            'Academic',
            'Hostel',
            'Transport',
            'Library',
            'Fees',
            'Other',
        ];

        $validated = $request->validate([
            'category' => ['required', Rule::in($categories)],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png,pdf'],
        ]);

        $filePath = null;

        if ($request->hasFile('attachment')) {
            $filePath = $request->file('attachment')->store('grievances', 'public');
        }

        $grievance = Grievance::create([
            'user_id' => $request->user()->id,
            'category' => $validated['category'],
            'description' => $validated['description'],
            'file_path' => $filePath,
            'status' => 'Pending',
        ]);

        return redirect()->route('grievances.show', $grievance);
    }

    public function show(Request $request, Grievance $grievance)
    {
        abort_unless($grievance->user_id === $request->user()->id, 403);

        return view('grievances.show', compact('grievance'));
    }

    public function destroy(Request $request, Grievance $grievance)
    {
        abort_unless($grievance->user_id === $request->user()->id, 403);

        if ($grievance->file_path) {
            Storage::disk('public')->delete($grievance->file_path);
        }

        $grievance->delete();

        return redirect()->route('grievances.index');
    }
}

