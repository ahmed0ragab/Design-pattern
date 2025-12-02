<?php
namespace App\Services;

use App\Models\Ticket;
use App\ChainOfResponsibilityPattern\Handlers\BasicSupportHandler;

use App\ChainOfResponsibilityPattern\Handlers\TechnicalSupportHandler;
use App\ChainOfResponsibilityPattern\Handlers\EngineeringHandler;
use App\ChainOfResponsibilityPattern\Handlers\ManagementHandler;

class TicketProcessor
{
    protected $chain;

    public function __construct()
    {
        $basic = new BasicSupportHandler();
        $technical = new TechnicalSupportHandler();
        $engineering = new EngineeringHandler();
        $management = new ManagementHandler();

    
        $basic->setNext($technical)
              ->setNext($engineering)
              ->setNext($management);

        $this->chain = $basic;
    }

    public function process(Ticket $ticket)
    {
        $this->chain->handle($ticket);
    }
}
