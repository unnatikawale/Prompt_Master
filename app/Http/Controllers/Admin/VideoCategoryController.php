<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VideoCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class VideoCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $videoCategories = VideoCategory::with('creator')->latest()->paginate(10);
        return view('admin.video-categories.index', compact('videoCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.video-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!Session::has('admin')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:video_categories,title',
            'caption' => 'nullable|string',
            'iframe_code' => 'required|string',
        ]);

        $admin = Session::get('admin');
        $validated['created_by'] = is_array($admin) ? $admin['id'] : $admin->id;
        $validated['slug'] = Str::slug($validated['title']);

        VideoCategory::create($validated);

        return redirect()->route('admin.video-categories.index')
            ->with('success', 'Video category created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VideoCategory $videoCategory)
    {
        if (!Session::has('admin')) {
            return redirect()->route('admin.login');
        }
        
        return view('admin.video-categories.edit', compact('videoCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VideoCategory $videoCategory)
    {
        if (!Session::has('admin')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:video_categories,title,' . $videoCategory->id,
            'caption' => 'nullable|string',
            'iframe_code' => 'required|string',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        $videoCategory->update($validated);

        return redirect()->route('admin.video-categories.index')
            ->with('success', 'Video category updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VideoCategory $videoCategory)
    {
        if (!Session::has('admin')) {
            return redirect()->route('admin.login');
        }

        $videoCategory->delete();

        return redirect()->route('admin.video-categories.index')
            ->with('success', 'Video category deleted successfully');
    }
}
