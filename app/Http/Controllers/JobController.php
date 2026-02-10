<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        return Job::where('user_id', auth()->id())->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'company' => 'required',
            'description' => 'required',
        ]);

        Job::create([
            'title' => $request->title,
            'company' => $request->company,
            'description' => $request->description,
            'user_id' => auth()->id(),
        ]);

        return response()->json(['message' => 'Job created']);
    }
}
