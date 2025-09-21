<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class QuizController extends Controller
{
    public function view()
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/quiz');

        if ($response->successful()) {
            $quizs = $response->json();

            return view('main.quiz.view', compact('quizs'));
        }

        return view('users.index')->with('error', 'Failed to fetch quiz');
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
        return view('main.quiz.create', compact('subjects'));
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

        $data = $request->only(['question', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_answer', 'subject_id']);
        $data['subject_id'] = (int) $data['subject_id'];

        $baseApi = config('services.api.base');
        $response = Http::post($baseApi . '/quiz', $data);

        if ($response->successful()) {
            return back()->with('success', 'Data created successfully!');
        } else {
            return back()->with('error', 'Failed to create data');
        }
    }

    public function update_view($quiz_id)
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/quiz/' . $quiz_id);

        if ($response->successful()) {
            $quiz = $response->json();

            return view('main.quiz.update', compact('quiz'));
        }

        return view('users.index')->with('error', 'Failed to fetch quiz');
    }

    public function update_update(Request $request, $quiz_id)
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
        $response = Http::put($baseApi . '/quiz/' . $quiz_id , $data);

        if ($response->successful()) {
            return back()->with('success', 'Data created successfully!');
        } else {
            return back()->with('error', 'Failed to create data');
        }
    }
}
