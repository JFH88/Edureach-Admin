<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ImageController extends Controller
{
    public function view()
    {
        return view('test-upload');
    }

    public function uploadToGin(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
            'folder' => 'required|string'
        ]);

        $response = $this->sendToGinApi($request->file('file'), $request->input('folder'));

        return response()->json([
            'response_from_gin' => $response->body(),
            'status' => $response->status()
        ]);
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
}
