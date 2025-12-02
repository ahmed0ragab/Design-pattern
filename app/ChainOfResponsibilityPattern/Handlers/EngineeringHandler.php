<?php

// Level 3 (Engineering) handles if:

// Priority is HIGH
// Category is BUG or TECHNICAL
// Example: "Database crashes every hour"


    namespace App\ChainOfResponsibilityPattern\Handlers;
use App\ChainOfResponsibilityPattern\AbstractHandler;
use App\Models\Ticket;
use Illuminate\Support\Facades\Log;

class EngineeringHandler extends AbstractHandler {
    protected function canHandle(Ticket $ticket): bool {
        return $ticket->priority === 'HIGH' &&
               in_array($ticket->category, ['TECHNICAL','BUG']);
    }
    protected function process(Ticket $ticket): void {
        $ticket->status = 'RESOLVED';
        $ticket->save();
        
    }
}