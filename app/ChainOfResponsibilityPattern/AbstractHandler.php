<?php
namespace App\ChainOfResponsibilityPattern;
use Illuminate\Support\Facades\Log;

use App\Models\Ticket;

abstract class AbstractHandler
{
    protected ?AbstractHandler $nextHandler = null;

    public function setNext(AbstractHandler $handler): AbstractHandler
    {
        $this->nextHandler = $handler;
        return $handler;
    }

    public function handle(Ticket $ticket): void
    {
        if ($this->canHandle($ticket)) {
            $this->process($ticket);
        } elseif ($this->nextHandler) {
           
            $this->nextHandler->handle($ticket);
        } else {
            
            $ticket->status = 'ESCALATED';
            $ticket->save();
        }
    }

    abstract protected function canHandle(Ticket $ticket): bool;
    abstract protected function process(Ticket $ticket): void;
}
