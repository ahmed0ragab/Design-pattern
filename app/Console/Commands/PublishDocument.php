<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\CommandPattern\CommandInvoker;
use App\CommandPattern\Commands\PublishDocumentCommand;
use App\Services\DocumentManager;

class PublishDocument extends Command
{
    protected $signature = 'document:publish {docId}';
    protected $description = 'Publish a document';

    public function handle(CommandInvoker $invoker, DocumentManager $manager)
    {
        $command = new PublishDocumentCommand($manager, $this->argument('docId'));
        $invoker->executeCommand($command);

        $this->info("Document  published.");
    }
}
