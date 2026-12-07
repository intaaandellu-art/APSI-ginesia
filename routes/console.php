<?php
use Illuminate\Support\Facades\Schedule;
Schedule::command('ginesia:tagihan')->monthlyOn(1,'06:00');
Schedule::command('ginesia:pengingat')->dailyAt('08:00');
