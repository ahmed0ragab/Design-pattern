<?php

namespace App\ChainOfResponsibilityPattern\Handlers;
use App\ChainOfResponsibilityPattern\AbstractHandler;

use App\Models\Ticket;
use Illuminate\Support\Facades\Log;
class BasicSupportHandler extends AbstractHandler
{


    protected function canHandle(Ticket $ticket): bool {
        return $ticket->priority === 'LOW' && $ticket->category === 'ACCOUNT';
    }
    protected function process(Ticket $ticket): void {
        $ticket->status = 'RESOLVED';
        $ticket->save();
      
    }
}
