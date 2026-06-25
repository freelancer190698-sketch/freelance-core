<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Query;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;

class QueryController extends Controller
{
    /**
     * Store a newly created query in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'project_type' => 'required|string|max:255',
            'message' => 'required|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,txt,zip,png,jpg,jpeg|max:10240', // 10MB Max
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('requirements', 'public');
            $filePath = '/storage/' . $path;
        }

        Query::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'project_type' => $validated['project_type'],
            'message' => $validated['message'],
            'file_path' => $filePath,
        ]);

        return redirect()->back()->with('success', 'Your inquiry has been submitted successfully! We will contact you soon.');
    }

    /**
     * Display a listing of the queries for the admin panel.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        
        $query = Query::query();

        if ($status && in_array($status, ['pending', 'contacted', 'in_progress', 'completed'])) {
            $query->where('status', $status);
        }

        $queries = $query->orderBy('created_at', 'desc')->get();
        
        $stats = [
            'total' => Query::count(),
            'pending' => Query::where('status', 'pending')->count(),
            'contacted' => Query::where('status', 'contacted')->count(),
            'in_progress' => Query::where('status', 'in_progress')->count(),
            'completed' => Query::where('status', 'completed')->count(),
        ];

        return Inertia::render('Dashboard', [
            'queries' => $queries,
            'stats' => $stats,
            'statusFilter' => $status,
        ]);
    }

    /**
     * Update the specified query status or notes in storage.
     */
    public function update(Request $request, Query $query)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:pending,contacted,in_progress,completed',
            'admin_notes' => 'nullable|string',
        ]);

        $query->update($validated);

        return redirect()->back()->with('success', 'Query updated successfully.');
    }

    /**
     * Remove the specified query from storage.
     */
    public function destroy(Query $query)
    {
        // Delete the file if it exists
        if ($query->file_path) {
            $relativePath = str_replace('/storage/', '', $query->file_path);
            Storage::disk('public')->delete($relativePath);
        }

        $query->delete();

        return redirect()->back()->with('success', 'Query deleted successfully.');
    }
}
