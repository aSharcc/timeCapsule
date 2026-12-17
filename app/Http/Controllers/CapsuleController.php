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
            "open_date"=> "required|date",
        ]);

        Capsule::create([
            "owner_id"=> Auth::id(),
            "title"=> $validated["title"],
            "body"=> $validated["body"],
            "open_date"=> $validated["open_date"],
            "status"=> "sealed",
            "unlock_notified_at"=> null,
        ]);

        return redirect()->route("capsules.index")->with("success","Time capsule created successfully !!");
    }

    public function index() {
        $capsules = Capsule::where("owner_id", Auth::id())->orderBy("open_date", "asc")->get();
        return view("capsules.index", compact("capsules"));
    }

    public function unlock(Request   $request, Capsule $capsule) {
        abort_unless((int) $capsule->owner_id === (int) Auth::id(), 403);

        if ($capsule->status === "sealed" && $capsule->open_date <= now()->toDateString()) {
            $capsule->update([
                "status" => "unlocked",
            ]);

            return redirect()->route("capsules.view", $capsule)->with("success","Capsule Unlocked");
        }

        return back()->withErrors('Capsule cannot be unlocked yet.');
    }

    public function view(Capsule $capsule) {
        abort_unless((int) $capsule->owner_id === (int) Auth::id(), 403);

        if ($capsule->status === "sealed" || $capsule->open_date > now()->toDateString()) {
            return redirect()->route("capsules.index")->withErrors("Capsule not unlocked");
        }

        return view("capsules.show", compact("capsule"));
    }
}
