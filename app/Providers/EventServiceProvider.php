<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Database\Events\ModelSaved;
use App\Listeners\KirimNotifikasiAgenda;
use App\Models\Agenda;
use App\Observers\AgendaObserver;

class EventServiceProvider extends ServiceProvider
{

public function boot(): void
{
    Agenda::observe(AgendaObserver::class);
}
}
