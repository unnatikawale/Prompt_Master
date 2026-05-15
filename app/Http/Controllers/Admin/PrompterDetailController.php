<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PrompterDetail;
use App\Mail\PrompterStatusMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class PrompterDetailController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->input('filter', 'pending');
        
        $query = PrompterDetail::query();
        
        if ($filter === 'approved') {
            $query->where('criteria', 'approved');
        } elseif ($filter === 'rejected') {
            $query->where('criteria', 'rejected');
        } elseif ($filter === 'pending') {
            $query->whereNull('criteria');
        } // 'all' will return all records
        
        $prompters = $query->get();
        
        return view('admin.dashboard', compact('prompters', 'filter'));
    }

    public function approve($id)
    {
        $prompter = PrompterDetail::findOrFail($id);
        
        // Generate a 12-character random password
        $password = \Illuminate\Support\Str::random(12);
        
        // Update prompter with approved status and plain text password
        $prompter->criteria = 'approved';
        $prompter->password = $password; // Store in plain text
        $prompter->save();

        // Send approval email with the generated password
        try {
            Mail::to($prompter->email)->send(new PrompterStatusMail($prompter->email, 'approved', $password));
        } catch (\Exception $e) {
            // Log error but don't break the flow
            \Log::error('Failed to send approval email: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Prompter approved but failed to send email. ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Prompter approved successfully. Login details have been sent to their email.');
    }

    public function reject($id)
    {
        $prompter = PrompterDetail::findOrFail($id);
        $prompter->criteria = 'rejected';
        $prompter->save();

        // Send rejection email
        try {
            Mail::to($prompter->email)->send(new PrompterStatusMail($prompter->email, 'rejected'));
        } catch (\Exception $e) {
            // Log error but don't break the flow
            \Log::error('Failed to send rejection email: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Prompter rejected and notification email sent');
    }
}
