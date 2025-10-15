<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('sync:heads-data')->dailyAt('00:00');



