<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Models\AiPrompt;
use App\Models\AppliedPrompt;
use App\Models\PromptLike;
use Illuminate\Http\Request;

class PromptController extends Controller
{
    public function index()
    {
        $prompts = AiPrompt::latest()->paginate(10);
        $categories = \App\Models\Category::all();
        $levels = \App\Models\Level::all();
        return view('admin.prompt', compact('prompts', 'categories', 'levels'));
    }

    public function displayPrompts()
    {
        $prompts = AiPrompt::with('creator')->latest()->paginate(10);

        // Get the current user's ID from session or auth
        $userId = null;
        if (auth()->check()) {
            $userId = auth()->id();
        } elseif (session('admin')) {
            $userId = session('admin')['id'] ?? null;
        } elseif (session('prompter')) {
            $userId = session('prompter')['id'] ?? null;
        }

        // If we have a user ID, get their liked prompt IDs
        $likedPromptIds = [];
        if ($userId) {
            $likedPromptIds = PromptLike::where('user_id', $userId)
                ->pluck('prompt_id')
                ->toArray();
        }

        // Add is_liked property to each prompt
        $prompts->getCollection()->transform(function ($prompt) use ($likedPromptIds) {
            $prompt->is_liked = in_array($prompt->id, $likedPromptIds);
            return $prompt;
        });

        return view('admin.displayprompts', compact('prompts'));
    }

    public function store(Request $request)
    {
        try {
            // Debug: Log incoming request data
            \Log::info('Incoming request data:', [
                'input' => $request->except(['_token', 'output_image']),
                'has_file' => $request->hasFile('output_image')
            ]);

            // Debug: Log session data
            \Log::info('Session data:', [
                'admin' => session('admin'),
                'session_id' => session()->getId(),
                'session_data' => session()->all()
            ]);

            // Start database transaction
            \DB::beginTransaction();

            // Basic validation for required fields
            $validated = $request->validate([
                'input_text' => 'required|string|max:5000',
                'output_text' => 'nullable|string|max:5000',
                'level' => 'required|string|in:beginner,intermediate,expert'
            ]);

            // Additional fields that might be in the request
            $additionalFields = [
                'process' => $request->input('process'),
                'category' => $request->input('category'),
                'level' => strtolower($request->input('level'))
            ];

            $validated = array_merge($validated, array_filter($additionalFields));

            // Handle file upload
            $imagePath = null;
            if ($request->hasFile('output_image')) {
                try {
                    $imagePath = $request->file('output_image')->store('prompt_images', 'public');
                    \Log::info('File uploaded successfully', ['path' => $imagePath]);
                } catch (\Exception $e) {
                    \Log::error('File upload failed: ' . $e->getMessage());
                    throw new \Exception('Failed to upload image: ' . $e->getMessage());
                }
            }

            // Get the admin's ID from session
            $adminId = session('admin.id');
            $createdByName = 'System'; // Default name

            if ($adminId) {
                $admin = \App\Models\AdminDetail::find($adminId);
                if ($admin) {
                    $createdByName = $admin->name;
                }
            } else {
                // Fallback to first admin or default to 1 if no admin found
                $admin = \App\Models\AdminDetail::first();
                if ($admin) {
                    $createdByName = $admin->name;
                    $adminId = $admin->id;
                }
                \Log::warning('No admin ID in session, using default', ['created_by' => $createdByName]);
            }

            // Log the data we're about to save
            \Log::info('Preparing to save prompt with data:', [
                'validated' => $validated,
                'created_by' => $createdByName,
                'has_image' => $request->hasFile('output_image')
            ]);

            // Prepare the data for creating the prompt
            $promptData = [
                'input_text' => $validated['input_text'],
                'output_text' => $validated['output_text'] ?? null,
                'created_by' => $createdByName,
                'price' => 0, // Default to 0 if not provided
            ];

            // Add optional fields if they exist in the request
            $optionalFields = ['process', 'category', 'level'];
            foreach ($optionalFields as $field) {
                if (isset($validated[$field])) {
                    $promptData[$field] = $validated[$field];
                }
            }

            // Add image path if file was uploaded
            if ($imagePath) {
                $promptData['output_image'] = $imagePath;
            }

            // Log the final data being saved
            \Log::info('Saving prompt with data:', $promptData);

            \Log::info('Attempting to create prompt with data:', $promptData);

            // Remove pricing_type if it exists in the data
            if (isset($promptData['pricing_type'])) {
                unset($promptData['pricing_type']);
            }

            // Create the prompt
            $prompt = AiPrompt::create($promptData);
            \Log::info('Prompt created successfully', ['prompt_id' => $prompt->id]);

            // Commit the transaction
            \DB::commit();

            return redirect()->route('admin.prompt.index')
                ->with('success', 'Prompt created successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors
            \Log::error('Validation error creating prompt', ['errors' => $e->errors()]);
            return back()
                ->withErrors($e->validator)
                ->withInput();

        } catch (\Exception $e) {
            // Rollback the transaction on error
            try {
                if (\DB::connection()->getPdo()) {
                    \DB::rollBack();
                }
            } catch (\Exception $dbEx) {
                // If we can't rollback, log the error
                \Log::error('Failed to rollback transaction: ' . $dbEx->getMessage());
            }

            $errorMessage = 'Error creating prompt: ' . $e->getMessage();
            \Log::error($errorMessage, [
                'exception' => get_class($e),
                'trace' => $e->getTraceAsString(),
                'request' => $request->except(['_token', 'output_image'])
            ]);

            return back()
                ->withInput()
                ->with('error', $errorMessage);
        }
    }

    /**
     * Display a listing of applied prompts.
     *
     * @return \Illuminate\View\View
     */
    public function appliedPrompts()
    {
        $appliedPrompts = AppliedPrompt::latest()->paginate(10);
        $levels = \App\Models\Level::all();

        // Ensure images are properly formatted with full URLs
        $appliedPrompts->getCollection()->transform(function ($prompt) {
            if (!empty($prompt->images)) {
                $images = is_array($prompt->images) ? $prompt->images : json_decode($prompt->images, true);
                $images = array_map(function ($image) {
                    // If it's already a full URL, use as is
                    if (filter_var($image, FILTER_VALIDATE_URL)) {
                        return $image;
                    }
                    // Otherwise, generate the full URL
                    return asset('storage/' . ltrim($image, '/'));
                }, $images);
                $prompt->images = $images;
            }
            return $prompt;
        });

        return view('admin.promptinglist', compact('appliedPrompts', 'levels'));
    }

    /**
     * Approve the specified prompt.
     *
     * @param  \App\Models\AppliedPrompt  $prompt
     * @return \Illuminate\Http\Response
     */
    public function approve(Request $request, AppliedPrompt $prompt)
    {
        $request->validate([
            'level' => 'required|string|max:255',
        ]);

        // Process images
        $storedImages = [];
        if (!empty($prompt->images)) {
            $images = is_array($prompt->images) ? $prompt->images : json_decode($prompt->images, true);

            foreach ($images as $image) {
                if (Storage::disk('public')->exists($image)) {
                    // Create a new path in the prompts directory
                    $newPath = str_replace('prompter_outputs', 'prompts', $image);

                    // Ensure the directory exists
                    Storage::disk('public')->makeDirectory(dirname($newPath));

                    // Copy the file to the new location
                    Storage::disk('public')->copy($image, $newPath);

                    $storedImages[] = $newPath;
                } else if (Storage::disk('public')->exists('app/' . $image)) {
                    // Handle case where path is stored with app/ prefix
                    $newPath = 'prompts/' . basename($image);
                    Storage::disk('public')->copy('app/' . $image, $newPath);
                    $storedImages[] = $newPath;
                } else {
                    // If file doesn't exist, keep the original path
                    $storedImages[] = $image;
                }
            }
        }

        // Create a new prompt in the ai_prompts table
        AiPrompt::create([
            'input_text' => $prompt->input_text,
            'output_text' => $prompt->output_text,
            'process' => $prompt->process, // Add the process field
            'category' => $prompt->category,
            'price' => $prompt->price,
            'level' => $request->level,
            'created_by' => $prompt->created_by ?? (auth()->user() ? auth()->user()->name : 'System'),
            'images' => $storedImages,
        ]);

        // Update the status of the applied prompt
        $prompt->update(['status' => 'approved']);

        return redirect()->route('admin.promptinglist')
            ->with('success', 'Prompt approved and published successfully.');
    }

    /**
     * Reject the specified prompt.
     *
     * @param  \App\Models\AppliedPrompt  $prompt
     * @return \Illuminate\Http\Response
     */
    public function reject(AppliedPrompt $prompt)
    {
        $prompt->update(['status' => 'rejected']);

        return redirect()->route('admin.promptinglist')
            ->with('success', 'Prompt rejected successfully.');
    }

    public function like($id)
    {
        $promptId = $id;
        $userId = auth()->id() ?? (session('admin') ? session('admin')['id'] : (session('prompter') ? session('prompter')['id'] : null));

        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $like = PromptLike::firstOrCreate(
            ['prompt_id' => $promptId, 'user_id' => $userId],
            ['prompt_id' => $promptId, 'user_id' => $userId]
        );

        return response()->json([
            'success' => true,
            'liked' => true,
            'message' => 'Prompt liked successfully'
        ]);
    }

    public function unlike($id)
    {
        $promptId = $id;
        $userId = auth()->id() ?? (session('admin') ? session('admin')['id'] : (session('prompter') ? session('prompter')['id'] : null));

        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $like = PromptLike::where('prompt_id', $promptId)
            ->where('user_id', $userId)
            ->first();

        if ($like) {
            $like->delete();
            return response()->json([
                'success' => true,
                'liked' => false,
                'message' => 'Prompt unliked successfully'
            ]);
        }

        return response()->json(['error' => 'Like not found'], 404);
    }
}
