<?php

namespace App\Http\Controllers;

use App\Commands\CommandInvoker;
use App\Commands\CreateDocumentCommand;
use App\Commands\UpdateDocumentCommand;
use App\Services\DocumentManager;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function store(Request $req, DocumentManager $manager, CommandInvoker $invoker) {
        $data = $req->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);
        $cmd = new CreateDocumentCommand($manager, $data['title'], $data['content'], Auth()->id());
        $invoker->executeCommand($cmd);
        return response()->json(['message' => 'Created'], 201);
    }

    public function update(int $id, Request $req, DocumentManager $manager, CommandInvoker $invoker) {
        $changes = $req->validate([
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
        ]);
        $cmd = new UpdateDocumentCommand($manager, $id, $changes);
        $invoker->executeCommand($cmd);
        return response()->json(['message' => 'Updated']);
    }
}
