<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class InterestController extends Controller
{
    public function view()
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/interest');

        if ($response->successful()) {
            $interests = $response->json();

            return view('main.interest.view', compact('interests'));
        }

        return view('users.index')->with('error', 'Failed to fetch interest');
    }

    public function create_view()
    {
        return view('main.interest.create');
    }

    public function create_create(Request $request)
    {
        $request->validate([
            'interest_name' => 'required|min:5',
            'description' => 'required|min:5',
        ]);

        $data = $request->only(['interest_name', 'description']);

        $baseApi = config('services.api.base');
        $response = Http::post($baseApi . '/interest', $data);

        if ($response->successful()) {
            return back()->with('success', 'Data created successfully!');
        } else {
            return back()->with('error', 'Failed to create data');
        }
    }

    public function update_view($interest_id)
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/interest/' . $interest_id);

        if ($response->successful()) {
            $interest = $response->json();

            return view('main.interest.update', compact('interest'));
        }

        return view('users.index')->with('error', 'Failed to fetch interest');
    }

    public function update_update(Request $request, $interest_id)
    {
        $request->validate([
            'description' => 'required|min:5',
        ]);

        $data = $request->only(['description']);

        $baseApi = config('services.api.base');
        $response = Http::put($baseApi . '/interest/' . $interest_id , $data);

        if ($response->successful()) {
            return back()->with('success', 'Data created successfully!');
        } else {
            return back()->with('error', 'Failed to create data');
        }
    }
}
