<?php
// app/Http/Controllers/DocumentController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\CommandPattern\CommandInvoker;
use App\CommandPattern\Commands\CreateDocumentCommand;
use App\Services\DocumentManager;

class DocumentController extends Controller
{
    public function store(Request $request, CommandInvoker $invoker, DocumentManager $manager)
    {
        // Create a command object with all needed data
        $command = new CreateDocumentCommand(
            $manager,
            $request->input('title'),
            $request->input('content'),
            $request->input('author'),
            'created',
            false
        );

        // Pass it to the invoker
        $invoker->executeCommand($command);

        return response()->json(['status' => 'Document created']);
    }
}
