<?php

namespace App\CommandPattern\Commands;

use App\CommandPattern\AbstractCommand;
use App\Services\DocumentManager;

use function Illuminate\Log\log;

class ArchiveDocumentCommand extends AbstractCommand
{

    public function __construct(private DocumentManager $manager, private $docId) {}

    public function execute()
    {

        $document = $this->manager->getDocument($this->docId);
        if($document){

            $this->backupState($document);
            $this->manager->archiveDocument($this->docId);
        }

        // handle exceptions here

    }

    public function undo()
    {
        if ($this->canUndo()) {
            $document = array_pop($this->backup);
            $this->manager->unArchiveDocument($document->id);
        }
        // handle exceptions here

    }
}
