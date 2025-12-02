<?php
namespace App\Jobs;

use App\CommandPattern\CommandInvoker;
use App\CommandPattern\CommandInterface;

class ExecuteCommandJob implements \Illuminate\Contracts\Queue\ShouldQueue
{
    public CommandInterface $command;

    public function __construct(CommandInterface $command)
    {
        $this->command = $command;
    }

    public function handle(CommandInvoker $invoker)
    {
        $invoker->executeCommand($this->command);
    }
}
