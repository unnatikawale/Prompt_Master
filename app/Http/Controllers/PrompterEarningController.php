<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AiPrompt;

class PrompterEarningController extends Controller
{
    /**
     * Display prompts uploaded by the currently logged-in prompter.
     */
    public function index()
    {
        $prompter = session('prompter');
        if (!$prompter) {
            return redirect()->route('prompter.login')
                ->withErrors(['login' => 'Please log in as a prompter to view your prompts.']);
        }

        $identifiers = array_values(array_filter([
            $prompter->name ?? null,
            $prompter->email ?? null,
        ]));

        $prompts = AiPrompt::when(!empty($identifiers), function ($q) use ($identifiers) {
                $q->whereIn('created_by', $identifiers);
            })
            ->withCount('likes')
            ->latest()
            ->paginate(10);

        return view('prompter.earning', compact('prompts'));
    }
}
