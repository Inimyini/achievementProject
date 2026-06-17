<?php

namespace App\Http\Controllers;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    use ValidatesRequests;
    public function index()
    {
        $users = User::all();
        
        return response()->json($users, 200);
    }

    public function show($id)
    {
        $user = User::findOrFail($id);

        return response()->json($user, 200);
    }

    public function store(Request $request)
    {
        $request->validate($request[], [
        'achievement_name' => 'required',
        'achievement_description' => 'required',
        'image_url' => 'required|ulid',
        ]);
        $user = User::create($request->all());

        return response()->json($user, 201);

    }

    public function delete($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['message' => 'Deleted sucessfully.'], 201);
    }

    public function update($id, Request $request)
    {
        $request->validate($request[], [
        'achievement_name' => 'required',
        'achievement_description' => 'required',
        'image_url' => 'required|ulid',
        ]);
        $user = User::findOrFail($id);
        $user->update($request->all());

        return response()->json($user, 200);
    }
    

    public function award($userid, $achievementid)
    {
        $user = User::findOrFail($userid);
        $user->achievements()->attach($achievementid);
    }

    public function revoke($userid, $achievementid)
    {
        $user = User::findOrFail($userid);
        $user->achievements()->attach($achievementid);
    }
}