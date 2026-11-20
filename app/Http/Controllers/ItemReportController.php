<?php

namespace App\Http\Controllers;

use App\Models\ItemReport;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class ItemReportController extends Controller
{
    // Display all item reports
    public function index()
    {
        $itemReports = ItemReport::with(['user', 'category'])->get();

        return view('item_reports.index', compact('itemReports'));
    }

    // Display create form
    public function create()
    {
        $categories = Category::all();

        return view('item_reports.create', compact('categories'));
    }

    // Store new item report
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'item_name' => 'required|string|max:255',
            'description' => 'required|string',
            'report_type' => 'required|in:Lost,Found',
            'location' => 'required|string',
            'date_reported' => 'required|date',
            'image' => 'nullable|string',
        ]);

        // Temporary user assignment until login is integrated
        $validated['user_id'] = User::firstOrFail()->id;
        $validated['status'] = 'Open';

        ItemReport::create($validated);

        return redirect(
    'https://didactic-couscous-4qj7gg7xwgqph7rpw-8000.app.github.dev/item-reports'
)->with('success', 'Item report created successfully.');

    }

    // Display one item report
    public function show($id)
    {
        $itemReport = ItemReport::with(['user', 'category'])
            ->findOrFail($id);

        return view('item_reports.show', compact('itemReport'));
    }

    // Display edit form
    public function edit($id)
    {
        $itemReport = ItemReport::findOrFail($id);
        $categories = Category::all();

        return view('item_reports.edit', compact('itemReport', 'categories'));
    }

    // Update item report
    public function update(Request $request, $id)
    {
        $itemReport = ItemReport::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'item_name' => 'required|string|max:255',
            'description' => 'required|string',
            'report_type' => 'required|in:Lost,Found',
            'location' => 'required|string',
            'date_reported' => 'required|date',
            'image' => 'nullable|string',
            'status' => 'required|string',
        ]);

        $itemReport->update($validated);

        return redirect(
    'https://didactic-couscous-4qj7gg7xwgqph7rpw-8000.app.github.dev/item-reports'
)->with('success', 'Item report updated successfully.');

    }

    // Delete item report
    public function destroy($id)
    {
        $itemReport = ItemReport::findOrFail($id);

        $itemReport->delete();

       return redirect(
    'https://didactic-couscous-4qj7gg7xwgqph7rpw-8000.app.github.dev/item-reports'
)->with('success', 'Item report deleted successfully.');
    }
}

