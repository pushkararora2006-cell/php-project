<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grievance;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GrievanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Grievance::query()->with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $grievances = $query->paginate(15)->withQueryString();

        $categories = Grievance::query()->select('category')->distinct()->orderBy('category')->pluck('category');
        $statuses = collect(['Pending', 'In Progress', 'Resolved']);

        return view('admin.grievances.index', compact('grievances', 'categories', 'statuses'));
    }

    public function edit(Grievance $grievance)
    {
        $statuses = ['Pending', 'In Progress', 'Resolved'];

        $grievance->load('user');

        return view('admin.grievances.edit', compact('grievance', 'statuses'));
    }

    public function update(Request $request, Grievance $grievance)
    {
        $statuses = ['Pending', 'In Progress', 'Resolved'];

        $validated = $request->validate([
            'status' => ['required', Rule::in($statuses)],
            'admin_response' => ['nullable', 'string', 'max:5000'],
        ]);

        $grievance->update($validated);

        return redirect()->route('admin.grievances.index');
    }
}

