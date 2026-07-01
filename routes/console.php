<?php

use Illuminate\Support\Facades\Schedule;

// Automated alerts run on a schedule. See app/Console/Commands.
Schedule::command('alerts:low-attendance')->dailyAt('07:00');
Schedule::command('alerts:missing-assignments')->dailyAt('18:00');
Schedule::command('alerts:upcoming-exams')->dailyAt('08:00');
