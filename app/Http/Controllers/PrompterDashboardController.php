<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrompterDashboardController extends Controller
{
    /**
     * Display the prompter dashboard.
     */
    public function index(Request $request)
    {
        // You can pass data to the view here if needed
        return view('prompter.prompterdashboard');
    }
}
