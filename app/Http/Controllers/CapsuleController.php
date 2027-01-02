<?php

namespace App\Http\Controllers;

use App\Mail\CapsuleInviteMail;
use Illuminate\Support\Facades\Mail;
use App\Models\CapsuleAttachment;
use App\Models\CapsuleEntry;
use App\Models\CapsuleMember;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Capsule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;
class CapsuleController extends Controller
{
    public function store(Request $request) {
        $validated = $request->validate([
            "title"=> "required|string|max:255",
            "body"=> "required|string|max:5000",
            "open_date"=> "required|date",
            "attachments"=> "nullable|array|max:5", // allows files max 5 files per main capsule
            "attachments.*"=> "file|mimes:jpg,jpeg,pdf,txt,mp4,mp3|max:10240", // max 10MB (may change),
            "is_group"=> "required|boolean"
        ]);

        DB::transaction(function () use ($validated, $request)  {
            $capsule = Capsule::create([
                "owner_id"=> Auth::id(),
                "title"=> $validated["title"],
                "body"=> $validated["body"],
                "open_date"=> $validated["open_date"],
                "unlock_notified_at"=> null,
                "invite_token" => Str::uuid(),
                "is_group" => $validated["is_group"],
            ]);

            CapsuleMember::create([
                "user_id" => Auth::id(),
                "capsule_id" => $capsule->id,
                "role" => "owner",
                "invite_status" => "accepted",
                "invite_notified_at" => now()
            ]);

            foreach ($request->file("attachments", []) as $file) {
                $path = $file->store("capsules/{$capsule->id}", "local");
                $capsule->attachments()->create([
                    "user_id"=>Auth::id(),
                    "size"=> $file->getSize(), // returns size of the file in bytes
                    "attachment_name"=> $file->getClientOriginalName(), // gets the original name of the file the user uploaded (pretty cool)
                    "path"=> $path,
                ]);
            }
        });

        return redirect()->route("capsules.index")->with("success","Time capsule created successfully !!");
    }

    public function index() {
        $capsules = Capsule::forUser(Auth::id())->with("userMembership")->get();
        $invites = CapsuleMember::where("user_id", Auth::id())->where("invite_status", "pending")->with("membershipCapsule.owner")->get();
        return view("capsules.index", compact(["capsules", "invites"]));
    }

    public function unlock(Request $request, Capsule $capsule) {
        abort_unless(in_array($capsule->memberRole(Auth::id()), ["member","owner"], true), 403);

        $member = CapsuleMember::where("user_id", Auth::id())->where("capsule_id", $capsule->id)->first();
        abort_unless($member, 403);
        if ($capsule->open_date->isFuture()) {
            return back()->withErrors('Capsule cannot be unlocked yet.');
        }
        if ($member->unlocked_at) {
            return back()->withErrors("This capsule has already been unlocked !!");
        }
        $member->update([
            "unlocked_at" => now(),
        ]);

        return redirect()->route("capsules.view", $capsule)->with("success","Capsule Unlocked");
    }

    public function view(Capsule $capsule) {
        abort_unless(in_array($capsule->memberRole(Auth::id()), ["member","owner"], true), 403);
        $unlocked_at = CapsuleMember::where("capsule_id", $capsule->id)->where("user_id", Auth::id())->value("unlocked_at");
        if (! $unlocked_at || $capsule->open_date->isFuture()) {
            return redirect()->route("capsules.index")->withErrors("Capsule not unlocked");
        }
        $entries = CapsuleEntry::where("capsule_id", $capsule->id)->with("creator")->with("attachments")->oldest()->get();
        $capsule->load("owner")->load("attachments");

        return view("capsules.show", compact(["capsule", "entries"]));
    }

    public function getAttachment(Request $request, Capsule $capsule, CapsuleAttachment $attachment) { 
        abort_unless(in_array($capsule->memberRole(Auth::id()), ["member","owner"], true), 403);

        $member = CapsuleMember::where("user_id", Auth::id())->where("capsule_id", $capsule->id)->first();
        abort_unless($member, 403);
        if (! $member->unlocked_at || $capsule->open_date->isFuture()) {
            abort(403, "Capsule is still sealed !!");
        }

        if ((int) $attachment->capsule_id !== (int) $capsule->id) {
            abort(403, "Attachment not for this capsule !!");
        }

        if (! Storage::disk("local")->exists(path: $attachment->path)) {
            abort(404, "Attachment not found :c");
        }
        return Storage::disk("local")->download($attachment->path, $attachment->attachment_name);
    }

    public function makeInvite(Request $request, Capsule $capsule) {
        abort_unless($capsule->memberRole(Auth::id()) === "owner", 403);
        if (! $capsule->is_group) {
            return back()->withErrors("This is not a group capsule. You cannot invite anyone.");
        }
        if (! $capsule->open_date->isFuture()) {
            return back()->withErrors("Capsule has passed its open date !!");
        }

        $request->validate(['email' => 'required|email']);
        $email = strtolower(trim($request->input('email')));

        $user = User::where("email", $email)->first();
        if ($user === null) {
            return back()->withErrors(["email" => "No user found with that email !!"]);
        }

        if ($email === Auth::user()->email) {
            return back()->withErrors("Can't invite yourself !!");
        }
        if (CapsuleMember::where("user_id", $user->id)->where("capsule_id", $capsule->id)->exists()) {
            return back()->withErrors("User already invited or added to capsule !!");
        }
        $member = CapsuleMember::create([
            "capsule_id" => $capsule->id,
            "user_id"=> $user->id,
            "role" => "member",
            "invite_status"=> "pending"
        ]);
        try {
            Mail::to($member->user->email)->send(new CapsuleInviteMail($capsule));
            $member->update(["invite_notified_at"=> now()]);
        } catch (\Exception $e) {report($e);}
        return redirect()->route("capsules.index")->with("success","Member invited successfully !!");
    }

    public function viewInvite(string $token) {
        $capsule = Capsule::where("invite_token", $token)->with("owner")->firstOrFail();
        if (! $capsule?->is_group) {
            return redirect()->route("capsules.index")->withErrors("This is not a group capsule. You cannot join it.");
        }
        if (! $capsule->open_date->isFuture()) {
            return redirect()->route("capsules.index")->withErrors("Capsule has passed its open date !!");
        }
        if ($capsule->owner_id === (int) Auth::id()) {
            return redirect()->route("capsules.index")->withErrors("You are the owner of this capsule. You cannot invite yourself !!");
        }
        return view("capsules.invite", compact(["capsule", "token"]));
    }

    public function acceptInvite(Request $request, Capsule $capsule) {
        if (! $capsule->is_group) {
            return redirect()->route("capsules.index")->withErrors("This is not a group capsule. You cannot join it.");
        }
        if (! $capsule->open_date->isFuture()) {
            return redirect()->route("capsules.index")->withErrors("Capsule has passed its open date !!");
        }
        if ($capsule->memberRole(Auth::id()) === "owner") {
            return redirect()->route("capsules.index")->withErrors("You are the owner, you cannot be invited to your own capsule as a member !!");
        }
        if (CapsuleMember::where("user_id", Auth::id())->where("capsule_id", $capsule->id)->where("role", "member")->where("invite_status", "accepted")->exists()) {
            return redirect()->route("capsules.index")->withErrors("You are already a member of this capsule !!");
        }
        if (CapsuleMember::where("user_id", Auth::id())->where("capsule_id", $capsule->id)->where("role", "member")->where("invite_status", "pending")->exists()) {
            CapsuleMember::where("user_id", Auth::id())->where("capsule_id", $capsule->id)->where("role", "member")->where("invite_status", "pending")->update([
                "invite_status" => "accepted"
            ]);
            return redirect()->route("capsules.index")->with("success","Accepted invite successfully !!");
        }
        if (Capsule::where("id", $capsule->id)->where("invite_token", $request->input("token"))->exists()) {
            CapsuleMember::create([
                "capsule_id" => $capsule->id,
                "user_id"=> Auth::id(),
                "role" => "member",
                "invite_status"=> "accepted"
            ]);
            return redirect()->route("capsules.index")->with("success","Accepted invite successfully !!");
        }
        return redirect()->route("capsules.index")->withErrors("You are not invited, why are you here ?!!");
    }

    public function declineInvite(Request $request, Capsule $capsule) {
        if ($capsule->memberRole(Auth::id()) === "owner") {
            abort(403, "You are the owner, you cannot be invited to your own capsule as a member !!");
        }
        if (CapsuleMember::where("user_id", Auth::id())->where("capsule_id", $capsule->id)->doesntExist()) {
            abort(403, "You are not invited, why are you here ?!!");
        }
        if (CapsuleMember::where("user_id", Auth::id())->where("capsule_id", $capsule->id)->where("role", "member")->where("invite_status", "accepted")->exists()) {
            abort(403, "You are already a member of this capsule !!");
        }
        CapsuleMember::where("user_id", Auth::id())->where("capsule_id", $capsule->id)->where("role", "member")->where("invite_status", "pending")->delete();
        return redirect()->route("capsules.index")->with("success","Declined invite successfully !!");
    }

    public function createEntry(Request $request, Capsule $capsule) {
        abort_unless(in_array($capsule->memberRole(Auth::id()), ["member","owner"], true), 403);
        if (! $capsule->is_group) {
            return redirect()->route("capsules.index")->withErrors("This is not a group capsule therefore does not accept entries.");
        }
        if (! $capsule->open_date->isFuture()) {
            return back()->withErrors("Capsule has passed its open date !!");
        }
        if (CapsuleEntry::where("user_id", Auth::id())->where("capsule_id", $capsule->id)->count() >= 5) {
            return back()->withErrors("You've already passed the maximum submissions");
        }
        $validated = $request->validate([
            "body"=> "required|string|max:5000",
            "attachments"=> "nullable|array|max:2", // allows files max 2 files per entry
            "attachments.*"=> "file|mimes:jpg,jpeg,pdf,txt,mp4,mp3|max:10240", // max 10MB (may change),
        ]);
        DB::transaction(function () use ($validated, $request, $capsule)  {
            $entry = CapsuleEntry::create([
                "capsule_id"=> $capsule->id,
                "user_id"=> Auth::id(),
                "body"=> $validated["body"],
            ]);

            foreach ($request->file("attachments", []) as $file) {
                $path = $file->store("capsules/{$capsule->id}", "local");
                $capsule->attachments()->create([
                    "user_id"=>Auth::id(),
                    "capsule_entry_id"=> $entry->id,
                    "size"=> $file->getSize(), // returns size of the file in bytes
                    "attachment_name"=> $file->getClientOriginalName(), // gets the original name of the file the user uploaded (pretty cool)
                    "path"=> $path,
                ]);
            }
        });

        return redirect()->route("capsules.index")->with("success","Entry created successfully !!");
    }
}
