<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('feeding:dispatch-scheduled')
    ->everyMinute()
    ->withoutOverlapping();
