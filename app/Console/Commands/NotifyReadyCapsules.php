<?php

namespace App\Console\Commands;

use App\Mail\CapsuleReadyMail;
use App\Models\CapsuleMember;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Database\Eloquent\Builder;

class NotifyReadyCapsules extends Command
{
    
    protected $signature = "capsules:notify";
    protected $description = "Sends emails out for capsules that are ready to be unlocked !!";

    public function handle()
    {
        $counter = 0;
        $members = CapsuleMember::whereNull("unlock_notified_at")->whereNull("unlocked_at")->where("invite_status", "accepted")->whereHas("membershipCapsule", function (Builder $query) {$query->whereDate("open_date", "<=", now()->toDateString());})->with("user")->with("membershipCapsule")->get();
        foreach ($members as $member) {
            try {
                Mail::to($member->user->email)->send(new CapsuleReadyMail($member->membershipCapsule));

                $member->update(["unlock_notified_at"=> now()]);
                $counter++;
            } catch (\Exception $e) {report($e);}
        }
        $this->info("Notified {$counter} users");
    }
}
