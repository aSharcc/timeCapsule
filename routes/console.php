<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('capsules:notify')->hourly()->withoutOverlapping();

Artisan::command('notify', function () {
    $this->command("capsules:notify");
});