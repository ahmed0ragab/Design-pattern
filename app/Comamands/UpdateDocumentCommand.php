<?php

namespace App\Commands;

use App\Services\DocumentManager;
use App\Models\Document;

class UpdateDocumentCommand extends AbstractCommand {
    public function __construct(
        private readonly DocumentManager $manager,
        private readonly int $documentId,
        private readonly array $changes,
    ) {}

    public function execute(): void {
        $before = Document::findOrFail($this->documentId)->only(['title','content']);
        $this->setBackup(['id'=>$this->documentId, 'before'=>$before]);
        $this->manager->update($this->documentId, $this->changes);
    }

    protected function restoreFromBackup(): void {
        $this->manager->update($this->backup['id'], $this->backup['before']);
    }
}
