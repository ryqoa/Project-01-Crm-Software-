<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('crm:send-birthday-greetings')->dailyAt('09:00');
Schedule::command('crm:send-guest-promotions')->monthlyOn(1, '10:00');
