<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Rappels de rendez-vous : chaque matin à 08h00, pour les RDV des 2 prochains jours.
// Nécessite la ligne cron :  * * * * * php /chemin/backend/artisan schedule:run
Schedule::command('rappels:envoyer --jours=2')
    ->dailyAt('08:00')
    ->timezone('Africa/Porto-Novo')
    ->withoutOverlapping();
