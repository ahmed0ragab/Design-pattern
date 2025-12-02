<?php

// Level 4 (Management) handles:

// Priority is CRITICAL (any category)
// Any unhandled tickets from previous levels

    namespace App\ChainOfResponsibilityPattern\Handlers;
use App\ChainOfResponsibilityPattern\AbstractHandler;
use App\Models\Ticket;
use Illuminate\Support\Facades\Log;

class ManagementHandler extends AbstractHandler {
    protected function canHandle(Ticket $ticket): bool {
        return $ticket->priority === 'CRITICAL';
    }
    protected function process(Ticket $ticket): void {
        $ticket->status = 'ESCALATED';
        $ticket->save();
      
    }
}
