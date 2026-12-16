<?php

namespace App\Console\Commands;

use App\Mail\CapsuleReadyMail;
use App\Models\Capsule;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class NotifyReadyCapsules extends Command
{
    
    protected $signature = "capsules:notify";
    protected $description = "Sends emails out for capsules taht are ready to be unlocked !!";

    public function handle()
    {
        $capsules = Capsule::query()->where("status", "sealed")->whereDate("open_date", "<=", now()->toDateString())->whereNull("unlock_notified_at")->get();

        foreach ($capsules as $capsule) {
            if ($capsule->owner->email && $capsule->owner->email) {
                Mail::to($capsule->owner->email)->send(new CapsuleReadyMail($capsule));

                $capsule->update(["unlock_notified_at"=> now()]);
            }
        }
    $this->info("Notified {$capsules->count()} users");
    }
}
