<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LearningMaterialController extends Controller
{
    public function view()
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/learning-material');

        if ($response->successful()) {
            $learning_materials = $response->json();

            return view('main.learning_material.view', compact('learning_materials'));
        }

        return view('users.index')->with('error', 'Failed to fetch learning_material');
    }

    public function create_view()
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/subject');

        if ($response->successful()) {
            $subjects = $response->json();
        } else {
            $subjects = [];
        }

        return view('main.learning_material.create', compact('subjects'));
    }

    public function create_create(Request $request)
    {
        $request->validate([
            'content' => 'required|min:10',
        ]);

        $data = $request->only(['content', 'subject_id']);
        $data['subject_id'] = (int) $data['subject_id'];

        $baseApi = config('services.api.base');
        $response = Http::post($baseApi . '/learning-material', $data);

        if ($response->successful()) {
            return back()->with('success', 'Data created successfully!');
        } else {
            return back()->with('error', 'Failed to create data');
        }
    }

    public function update_view($learning_material_id)
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/learning-material/' . $learning_material_id);

        if ($response->successful()) {
            $learning_material = $response->json();

            return view('main.learning_material.update', compact('learning_material'));
        }

        return view('users.index')->with('error', 'Failed to fetch subject');
    }

    public function update_update(Request $request, $learning_material_id)
    {
        $request->validate([
            'content' => 'required|min:10',
        ]);

        $data = $request->only(['content']);

        $baseApi = config('services.api.base');
        $response = Http::put($baseApi . '/learning-material/' . $learning_material_id , $data);

        if ($response->successful()) {
            return back()->with('success', 'Data created successfully!');
        } else {
            return back()->with('error', 'Failed to create data');
        }
    }
}
