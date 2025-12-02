<?php

namespace App\Listeners;

use App\CommandPattern\CommandInvoker;
use App\CommandPattern\Commands\PublishDocumentCommand;
use App\Events\DocumentCreated;
use App\Services\DocumentManager;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class AutoPublishListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(DocumentCreated $event)
    {
        $invoker = app(CommandInvoker::class);
        $manager = app(DocumentManager::class);

        $command = new PublishDocumentCommand($manager, $event->documentId);
        $invoker->executeCommand($command);
    }
}
