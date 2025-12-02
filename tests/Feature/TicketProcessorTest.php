<?php
namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Ticket;
use App\Services\TicketProcessor;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TicketProcessorTest extends TestCase
{
    use RefreshDatabase;

    public function test_basic_support_handles_low_account_ticket()
    {
        $ticket = Ticket::create([
             'customer_name' => 'Alice',
            'priority' => 'LOW',
            'category' => 'ACCOUNT',
            'description' => 'Forgot password',
        ]);

        (new TicketProcessor())->process($ticket);

        $this->assertEquals('RESOLVED', $ticket->fresh()->status);
    }

    public function test_engineering_handles_high_bug_ticket()
    {
        $ticket = Ticket::create([
            'customer_name' => 'Bob',
            'priority' => 'HIGH',
            'category' => 'BUG',
            'description' => 'App crashes on login',
        ]);

        (new TicketProcessor())->process($ticket);

        $this->assertEquals('RESOLVED', $ticket->fresh()->status);
    }

    public function test_management_handles_critical_ticket()
    {
        $ticket = Ticket::create([
            'customer_name' => 'VIP Client',
            'priority' => 'CRITICAL',
            'category' => 'BUSINESS',
            'description' => 'VIP client data breach',
        ]);

        (new TicketProcessor())->process($ticket);

        $this->assertEquals('ESCALATED', $ticket->fresh()->status);
    }

    public function test_unhandled_ticket_is_escalated()
    {
        $ticket = Ticket::create([
            'customer_name' => 'Charlie',
            'priority' => 'MEDIUM',
            'category' => 'BUSINESS',
            'description' => 'Invoice question',
        ]);

        (new TicketProcessor())->process($ticket);

        $this->assertEquals('ESCALATED', $ticket->fresh()->status);
    }
}
