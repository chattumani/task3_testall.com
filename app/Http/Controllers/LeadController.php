<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        $lead = Lead::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'phone'      => $request->phone,
        ]);

        // get redirect url from request
        $redirectUrl = $request->input('redirect_url');

        // fallback if not sent
        if (!$redirectUrl) {
            $redirectUrl = $request->headers->get('referer');
        }

        if (!$redirectUrl) {
            $redirectUrl = url('/');
        }

        return response()->json([
            'status' => true,
            'message' => 'Saved successfully',
            'redirect_url' => $redirectUrl
        ]);
    }
}