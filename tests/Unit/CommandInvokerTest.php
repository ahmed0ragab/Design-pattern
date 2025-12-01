<?php
// tests/Unit/CommandInvokerTest.php
namespace Tests\Unit;

use Tests\TestCase;
use App\CommandPattern\CommandInvoker;
use App\CommandPattern\CommandInterface;

class CommandInvokerTest extends TestCase
{
    public function test_execute_undo_redo_flow(): void
    {
        $cmd = new class implements CommandInterface {
            public bool $done = false;
            public bool $backed = false;
            public function execute(): bool { $this->done = true; return true; }
            public function undo(): bool { $this->done = false; return true; }
            public function canUndo(): bool { return true; }
        };

        $invoker = new CommandInvoker();
        $this->assertTrue($invoker->executeCommand($cmd));
        $this->assertTrue($invoker->undo());
        $this->assertTrue($invoker->redo());
    }
}
