<?php

namespace App\Console\Commands;

use App\Mail\CapsuleReadyMail;
use App\Models\Capsule;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

#[Signature('app:notify-ready-capsules')]
#[Description('Command description')]
class NotifyReadyCapsules extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
    }
}
