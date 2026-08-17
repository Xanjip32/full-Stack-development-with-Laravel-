<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\DokanRegistrationNotification;
use App\Models\Dokan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Sudam\SudamSweetAlert\Facades\SudamSweetAlert;

class DokanController extends Controller
{
    //
    public function index()
    {
        return view('frontend.dokan_registration');
    }

public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:dokans,email',
            'dokan_name' => 'required|string|max:255',
            'contact' => 'required|string|max:20',
            'pan_no' => 'required|string|max:20|unique:dokans,pan_no',
            'terms' => 'required|accepted',
        ]);

        $dokan = Dokan::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'dokan_name' => $validated['dokan_name'],
            'contact' => $validated['contact'],
            'pan_no' => $validated['pan_no'],
            'status' => 'pending',
        ]);

        Mail::to("xanjip24@gmail.com")->send(new DokanRegistrationNotification($dokan));
        SudamSweetAlert::toast('success', 'Request Sent!');

        return redirect()->route('dokan.index');
    }

}
