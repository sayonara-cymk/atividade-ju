<?php

namespace App\Services;

class GreetingService {
    /**
     * Retorna uma saudação baseada na hora atual do dia.
     *
     * @return string A saudação apropriada (Bom dia!, Boa tarde!, Boa noite!)
     */
    public function getGreeting() {
        $hour = (int) date('H');
        
        if ($hour < 12) {
            return 'Bom dia!';
        } elseif ($hour >= 12 && $hour < 18) {
            return 'Boa tarde!';
        } else {
            return 'Boa noite!';
        }
    }
}

