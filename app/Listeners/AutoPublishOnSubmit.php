<?php
// app/Listeners/AutoPublishOnSubmit.php
namespace App\Listeners;

use App\Events\DocumentSubmitted;
use App\CommandPattern\CommandInvoker;
use App\Services\DocumentManager;
use App\CommandPattern\Commands\PublishDocumentCommand;

class AutoPublishOnSubmit
{
    public function handle(DocumentSubmitted $event, CommandInvoker $invoker, DocumentManager $manager): void
    {
        $cmd = new PublishDocumentCommand($manager, $event->documentId);
        $invoker->executeCommand($cmd);
    }
}
