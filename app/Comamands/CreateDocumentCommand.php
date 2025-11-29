<?php
namespace App\Commands;

use App\Services\DocumentManager;

class CreateDocumentCommand extends AbstractCommand {
    public function __construct(
        private readonly DocumentManager $manager,
        private readonly string $title,
        private readonly string $content,
        private readonly int $authorId,
    ) {}

    public function execute(): void {
        $doc = $this->manager->create($this->title, $this->content, $this->authorId);
        $this->setBackup(['id' => $doc->id]); // undo = softDelete
    }

    protected function restoreFromBackup(): void {
        $this->manager->softDelete($this->backup['id']);
    }
}
