<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Capsule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CapsuleController extends Controller
{
    public function store(Request $request) {
        $validated = $request->validate([
            "title"=> "required|string|max:255",
            "body"=> "required|string|max:5000",
            "open_date"=> "required|date",
            "attachments"=> "nullable|array|max:5", // allows files max 5 files per capsule
            "attachments.*"=> "file|mimes:jpg,jpeg,pdf,txt,mp4,mp3|max:10240", // max 10MB (may change)
        ]);

        DB::transaction(function () use ($validated, $request)  {
            $capsule = Capsule::create([
                "owner_id"=> Auth::id(),
                "title"=> $validated["title"],
                "body"=> $validated["body"],
                "open_date"=> $validated["open_date"],
                "status"=> "sealed",
                "unlock_notified_at"=> null,
            ]);

            foreach ($request->file("attachments", []) as $file) {
                $path = $file->store("capsules/{$capsule->id}", "local");
                $capsule->attachments()->create([
                    "size"=> $file->getSize(), // returns size of the file in bytes
                    "attachment_name"=> $file->getClientOriginalName(), // gets the original name of the file the user uploaded (pretty cool)
                    "path"=> $path,
                ]);
            }
        });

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

    public function getAttachement(Request $request, Capsule $capsule) { 
        abort_unless((int) $capsule->owner_id === (int) Auth::id(), 403);
    }

}
