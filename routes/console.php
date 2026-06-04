<?php

use Illuminate\Support\Facades\Schedule;

// 1. The Heavy Data Scraper: Runs exactly once a day at 8:00 AM (Manila Time)
Schedule::command('quant:update-stats')
    ->timezone('Asia/Manila')
    ->dailyAt('08:00');

// 2. The Live Odds Hunter: Runs every 5 minutes, all day long
Schedule::command('quant:scan')
    ->everyFiveMinutes();