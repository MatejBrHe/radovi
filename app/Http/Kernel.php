<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     */
    protected $routeMiddleware = [
        'role' => \App\Http\Middleware\RoleMiddleware::class,
        'setlocale' => \App\Http\Middleware\SetLocale::class,
    ];

	protected $commands = [
	    \App\Console\Commands\BackfillPriority::class,
	];

}

