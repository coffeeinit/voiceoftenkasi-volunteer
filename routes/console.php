<?php

use Illuminate\Support\Facades\Schedule;

// Encrypted backup of the database and private files, every night.
Schedule::command('backup:run')->dailyAt('02:00')->withoutOverlapping();
Schedule::command('backup:clean')->dailyAt('03:00');
Schedule::command('backup:monitor')->dailyAt('03:30');
