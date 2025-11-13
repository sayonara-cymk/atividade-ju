<?php

namespace App\Http\Controllers;

use App\Services\GreetingService;

class DashboardController extends Controller {
    public function index(GreetingService $service) {
        $greeting = $service->getGreeting();
        return "{$greeting} Bem-vindo ao Dashboard!";
    }
}

