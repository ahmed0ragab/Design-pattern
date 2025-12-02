<?php

namespace App\ChainOfResponsibilityPattern\Handlers;

// ✅ Each handler should:

// Check if it can handle the ticket based on priority/category
// If yes: process it (update status, log message, mark as resolved)
// If no: pass to the next handler in the chain
// If chain ends with no handler: mark ticket as ESCALATED

/**
 *Level 2 (Technical Support) handles if:

Priority is LOW or MEDIUM
Category is TECHNICAL or BUG
Example: "The API is returning 404 errors"

 */

use App\ChainOfResponsibilityPattern\AbstractHandler;
use App\Models\Ticket;
use Illuminate\Support\Facades\Log;

class TechnicalSupportHandler extends AbstractHandler {
    protected function canHandle(Ticket $ticket): bool {
        return in_array($ticket->priority, ['LOW','MEDIUM']) &&
               in_array($ticket->category, ['TECHNICAL','BUG']);
    }
    protected function process(Ticket $ticket): void {
        $ticket->status = 'RESOLVED';
        $ticket->save();
        
    }
}
