<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SubjectController extends Controller
{
    public function view()
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/subject');

        if ($response->successful()) {
            $subjects = $response->json();

            return view('main.subject.view', compact('subjects'));
        }

        return view('users.index')->with('error', 'Failed to fetch subject');
    }

    public function create_view()
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/interest');

        if ($response->successful()) {
            $interests = $response->json();
        } else {
            $interests = [];
        }

        return view('main.subject.create', compact('interests'));
    }

    public function create_create(Request $request)
    {
        $request->validate([
            'subject_name' => 'required|min:5',
            'description' => 'required|min:5',
        ]);

        $data = $request->only(['subject_name', 'description', 'interest_id', 'prerequisite_id']);
        $data['prerequisite_id'] = 0;
        $data['interest_id'] = (int) $data['interest_id'];

        $baseApi = config('services.api.base');
        $response = Http::post($baseApi . '/subject', $data);

        if ($response->successful()) {
            return back()->with('success', 'Data created successfully!');
        } else {
            return back()->with('error', 'Failed to create data');
        }
    }

    public function update_view($subject_id)
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/subject/' . $subject_id);

        if ($response->successful()) {
            $subject = $response->json();

            return view('main.subject.update', compact('subject'));
        }

        return view('users.index')->with('error', 'Failed to fetch subject');
    }

    public function update_update(Request $request, $subject_id)
    {
        $request->validate([
            'description' => 'required|min:5',
        ]);

        $data = $request->only(['description']);

        $baseApi = config('services.api.base');
        $response = Http::put($baseApi . '/subject/' . $subject_id , $data);

        if ($response->successful()) {
            return back()->with('success', 'Data created successfully!');
        } else {
            return back()->with('error', 'Failed to create data');
        }
    }
}
