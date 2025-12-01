<?php
// app/Jobs/RunCommandJob.php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Domain\Documents\DocumentManager;

class RunCommandJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(
        public string $commandClass,
        public array $payload // params for the command constructor after the manager
    ) {}

    public function handle(DocumentManager $manager): void
    {
        $cmd = new $this->commandClass($manager, ...$this->payload);
        $cmd->execute();
    }
}
