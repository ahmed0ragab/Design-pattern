<?php
// tests/Feature/Commands/PublishDocumentCommandTest.php
namespace Tests\Feature\Commands;

use Tests\TestCase;
use App\Models\Document;
use App\CommandPattern\CommandInvoker;
use App\Services\DocumentManager;
use App\CommandPattern\Commands\PublishDocumentCommand;

class PublishDocumentCommandTest extends TestCase
{
    public function test_publish_and_undo(): void
    {
        $doc = Document::factory()->create(['status' => 'draft']);
        $manager = app(DocumentManager::class);
        $invoker = new CommandInvoker();

        $cmd = new PublishDocumentCommand($manager, $doc->id);

        $this->assertTrue($invoker->executeCommand($cmd));
        $doc->refresh();
        $this->assertEquals('published', $doc->status);

        $this->assertTrue($invoker->undo());
        $doc->refresh();
        $this->assertEquals('draft', $doc->status);
    }
}
