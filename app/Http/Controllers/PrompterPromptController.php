<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\AppliedPrompt;

class PrompterPromptController extends Controller
{
    /**
     * Show the prompter prompt apply form.
     */
    public function create()
    {
        $categories = \App\Models\Category::orderBy('name')->pluck('name', 'id');
        return view('prompter.applyprompt', compact('categories'));
    }

    /**
     * Store a new prompt submission from prompter.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'input_text' => ['required', 'string'],
            'output_text' => ['nullable', 'string'],
            'process' => ['nullable', 'string'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'category_id' => ['nullable', 'exists:categories,id'],
            // pricing fields removed from the form; keep optional if sent
            'pricing_type' => ['nullable', 'in:free,paid'],
            'price' => ['nullable', 'numeric', 'min:0'],
        ]);

        // If pricing fields are omitted, let database defaults apply

        $storedFiles = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                if ($file->isValid()) {
                    $storedFiles[] = $file->store('public/prompter_outputs');
                }
            }
        }

        // Determine creator name from prompter session
        $prompter = session('prompter');
        $creatorName = $prompter->name ?? $prompter->email ?? null;

        // Persist prompt content to DB
        $promptData = [
            'input_text' => $validated['input_text'],
            'output_text' => $validated['output_text'] ?? null,
            'process' => $validated['process'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'images' => $storedFiles,
            'created_by' => $creatorName,
            'price' => $validated['price'] ?? 0.00,
            'pricing_type' => $validated['pricing_type'] ?? 'free',
        ];
        
        // For backward compatibility, also set the category name
        if (!empty($validated['category_id'])) {
            $category = \App\Models\Category::find($validated['category_id']);
            if ($category) {
                $promptData['category'] = $category->name;
            }
        }

        $applied = AppliedPrompt::create($promptData);

        return back()->with('success', 'Prompt saved successfully.' . (count($storedFiles) ? ' Uploaded ' . count($storedFiles) . ' image(s).' : ''));
    }

    /**
     * List prompts uploaded by the currently logged-in prompter.
     */
    public function myPrompts()
    {
        $prompter = session('prompter');
        if (!$prompter) {
            return redirect()->route('prompter.login')->withErrors(['login' => 'Please log in as a prompter to view your prompts.']);
        }

        // Some records store creator as name, some as email; match both to be safe
        $identifiers = array_values(array_filter([
            $prompter->name ?? null,
            $prompter->email ?? null,
        ]));

        $prompts = \App\Models\AiPrompt::when(!empty($identifiers), function ($q) use ($identifiers) {
                $q->whereIn('created_by', $identifiers);
            })
            ->latest()
            ->paginate(10);

        return view('prompter.earning', compact('prompts'));
    }
}
