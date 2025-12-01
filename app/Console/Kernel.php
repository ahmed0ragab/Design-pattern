<?php
// app/Console/Kernel.php
namespace App\Console;
use App\CommandPattern\Commands\PublishDocumentCommand;

use Illuminate\Console\Scheduling\Schedule;
use App\Jobs\RunCommandJob;

class Kernel extends \Illuminate\Foundation\Console\Kernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->job(new RunCommandJob(PublishDocumentCommand::class, [42]))->dailyAt('09:00');
    }
}
