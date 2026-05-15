<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PrompterPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PrompterPaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = PrompterPayment::latest()->paginate(15);
        return view('admin.payments.index', compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.payments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'amount' => 'required|numeric',
            'status' => 'required|in:pending,completed,failed',
            'payment_date' => 'required|date',
        ]);

        PrompterPayment::create($validated);

        Session::flash('success', 'Payment added successfully!');
        return redirect()->route('admin.prompter-payments.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $payment = PrompterPayment::findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $payment = PrompterPayment::findOrFail($id);
        return view('admin.payments.edit', compact('payment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $payment = PrompterPayment::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'amount' => 'required|numeric',
            'status' => 'required|in:pending,completed,failed',
            'payment_date' => 'required|date',
        ]);

        $payment->update($validated);

        Session::flash('success', 'Payment updated successfully!');
        return redirect()->route('admin.prompter-payments.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $payment = PrompterPayment::findOrFail($id);
        $payment->delete();
        
        Session::flash('success', 'Payment deleted successfully!');
        return redirect()->route('admin.prompter-payments.index');
    }
}
