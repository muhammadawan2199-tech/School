<?php

use Illuminate\Support\Facades\Schedule;

// Future phases add fee reminders, backups and notification jobs here.
Schedule::command('queue:prune-batches')->daily();
