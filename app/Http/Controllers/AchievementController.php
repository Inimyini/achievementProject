<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Achievement;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::all();
        
        return response()->json($achievements, 200);
    }

    public function show($id)
    {
        $achievement = Achievement::findOrFail($id);

        return response()->json($achievement, 200);
    }

    public function store(Request $request)
    {
        $request->validate($request[], [
        'achievement_name' => 'required',
        'achievement_description' => 'required',
        'image_url' => 'required|ulid',
        ]);

        $achievement = Achievement::create($request->all());

        return response()->json($achievement, 201);
    }

    public function delete($id)
    {
        $achievement = Achievement::findOrFail($id);
        $achievement->delete($id);

        return response()->json(['message' => 'Deleted sucessfully.'], 201);
    }
    public function update($id, Request $request)
    {
        $request->validate($request[], [
        'achievement_name' => 'required',
        'achievement_description' => 'required',
        'image_url' => 'required|ulid',
        ]);

        $achievement = Achievement::findOrFail($id);
        $achievement->update($request->all());

        return response()->json($achievement, 200);
    }


}
