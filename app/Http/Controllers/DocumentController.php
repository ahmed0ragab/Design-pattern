<?php
// app/Http/Controllers/DocumentController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\CommandPattern\CommandInvoker;
use App\Services\DocumentManager;
use App\CommandPattern\Commands\CreateDocumentCommand;
use App\CommandPattern\Commands\UpdateDocumentCommand;
use App\CommandPattern\Commands\PublishDocumentCommand;

class DocumentController extends Controller
{
    public function store(Request $req, CommandInvoker $invoker, DocumentManager $manager)
    {
        $cmd = new CreateDocumentCommand(
            $manager,
            $req->input('title'),
            $req->input('content'),
            (int) $req->user()->id
        );

        if (!$invoker->executeCommand($cmd)) {
            return response()->json(['error' => 'Failed to create'], 422);
        }
        return response()->json(['message' => 'Created'], 201);
    }

    public function update(Request $req, int $id, CommandInvoker $invoker, DocumentManager $manager)
    {
        $cmd = new UpdateDocumentCommand($manager, $id, $req->only(['title','content']));
        return $invoker->executeCommand($cmd)
            ? response()->json(['message' => 'Updated'])
            : response()->json(['error' => 'Failed'], 422);
    }

    public function publish(int $id, CommandInvoker $invoker, DocumentManager $manager)
    {
        $cmd = new PublishDocumentCommand($manager, $id);
        return $invoker->executeCommand($cmd)
            ? response()->json(['message' => 'Published'])
            : response()->json(['error' => 'Failed'], 422);
    }
}
