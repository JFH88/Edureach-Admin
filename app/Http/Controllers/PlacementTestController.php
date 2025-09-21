<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PlacementTestController extends Controller
{
    public function view()
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/placement-test');

        if ($response->successful()) {
            $placement_tests = $response->json();

            return view('main.placement_test.view', compact('placement_tests'));
        }

        return view('users.index')->with('error', 'Failed to fetch placement_test');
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

        return view('main.placement_test.create', compact('interests'));
    }

    public function create_create(Request $request)
    {
        $request->validate([
            'question' => 'required|min:3',
            'option_a' => 'required|min:1',
            'option_b' => 'required|min:1',
            'option_c' => 'required|min:1',
            'option_d' => 'required|min:1',
            'correct_answer' => 'required|min:1',
        ]);

        $data = $request->only(['question', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_answer', 'interest_id']);
        $data['interest_id'] = (int) $data['interest_id'];

        $baseApi = config('services.api.base');
        $response = Http::post($baseApi . '/placement-test', $data);

        if ($response->successful()) {
            return back()->with('success', 'Data created successfully!');
        } else {
            return back()->with('error', 'Failed to create data');
        }
    }

    public function update_view($placement_test_id)
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/placement-test/' . $placement_test_id);

        if ($response->successful()) {
            $placement_test = $response->json();

            return view('main.placement_test.update', compact('placement_test'));
        }

        return view('users.index')->with('error', 'Failed to fetch placement_test');
    }

    public function update_update(Request $request, $placement_test_id)
    {
        $request->validate([
            'question' => 'required|min:3',
            'option_a' => 'required|min:1',
            'option_b' => 'required|min:1',
            'option_c' => 'required|min:1',
            'option_d' => 'required|min:1',
            'correct_answer' => 'required|min:1',
        ]);

        $data = $request->only(['question', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_answer', 'subject_id']);

        $baseApi = config('services.api.base');
        $response = Http::put($baseApi . '/placement-test/' . $placement_test_id , $data);

        if ($response->successful()) {
            return back()->with('success', 'Data created successfully!');
        } else {
            return back()->with('error', 'Failed to create data');
        }
    }
}
