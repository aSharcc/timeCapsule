<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Capsule;
use Illuminate\Support\Facades\Auth;

class CapsuleController extends Controller
{
    public function store(Request $request) {
        $validated = $request->validate([
            "title"=> "required|string|max:255",
            "body"=> "required|string|max:5000",
            "open_date"=> "required|date|after:today",
        ]);

        Capsule::create([
            "owner_id"=> Auth::id(),
            "title"=> $validated["title"],
            "body"=> $validated["body"],
            "open_date"=> $validated["open_date"],
            "status"=> "sealed",
        ]);

        return redirect()->route("dashboard")->with("success","Time capsule created successfully !!");
    }

    public function index() {
        $capsules = Capsule::where("owner_id", Auth::id())->orderBy("open_date", "asc")->get();
        return view("capsules.index", compact("capsules"));
    }
}
