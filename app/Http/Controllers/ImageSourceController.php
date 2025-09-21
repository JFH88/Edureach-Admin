<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ImageSourceController extends Controller
{
    public function view()
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/image-source');

        if ($response->successful()) {
            $image_sources = $response->json();

            return view('main.image_source.view', compact('image_sources'));
        }

        return view('users.index')->with('error', 'Failed to fetch image_source');
    }

    public function create_view()
    {
        return view('main.image_source.create');
    }

    public function create_create(Request $request)
    {
        $request->validate([
            'file' => 'required',
            'folder' => 'required|string'
        ]);

        $response = $this->sendToGinApi($request->file('file'), $request->input('folder'));

        if (!$response->successful()) {
            return back()->with('error', 'Failed to upload image');
        }

        $data = [
            'related_id' => (int) $request->input('related_id'),
            'related_table' => $request->input('folder'),
            'description' => $request->input('description'),
            'file_path_name' => $request->input('folder') . '/' . $request->file('file')->getClientOriginalName(),
        ];

        $baseApi = config('services.api.base');
        $response2 = Http::post($baseApi . '/image-source', $data);

        Log::error('API error:', [
            'status' => $response2->status(),
            'body' => $response2->body()
        ]);

        if ($response2->successful()) {
            return back()->with('success', 'Upload file successfully!');
        } else {
            return back()->with('error', 'Failed to create data');
        }
    }

    private function sendToGinApi($file, $folder)
    {
        $baseApi = config('services.api.base');

        return Http::attach(
            'file',
            fopen($file->getRealPath(), 'r'),
            $file->getClientOriginalName()
        )->post($baseApi . '/upload', [
            'folder' => $folder
        ]);
    }

    public function update_view($image_source_id)
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/image-source/by-id/' . $image_source_id);

        if ($response->successful()) {
            $image_source = $response->json();

            return view('main.image_source.update', compact('image_source'));
        }

        return view('users.index')->with('error', 'Failed to fetch image_source');
    }

    public function update_update(Request $request, $image_source_id)
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/image-source/by-id/' . $image_source_id);
        $data = $response->json();

        $request->validate([
            'file' => 'required',
        ]);

        $response = $this->sendToGinApi($request->file('file'), $data['related_table']);

        if (!$response->successful()) {
            return back()->with('error', 'Failed to upload image');
        }

        $data = [
            'file_path_name' => $data['related_table'] . '/' . $request->file('file')->getClientOriginalName(),
        ];

        $baseApi = config('services.api.base');
        $response2 = Http::put($baseApi . '/image-source/' . $image_source_id , $data);

        Log::error('API error:', [
            'status' => $response2->status(),
            'body' => $response2->body()
        ]);

        if ($response2->successful()) {
            return back()->with('success', 'Upload file successfully!');
        } else {
            return back()->with('error', 'Failed to create data');
        }
    }
}
