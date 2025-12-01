<?php

namespace App\CommandPattern\Commands;

use App\CommandPattern\AbstractCommand;
use App\Services\DocumentManager;



class UpdateDocumentCommand extends AbstractCommand
{


    public function __construct(private DocumentManager $manager, private $docId , private array $data)
    {

    }

    public function execute()
    {
        $document= $this->manager->getDocument($this->docId);

        $this->backupState($document);

        $this->manager->updateDocument($this->docId, $this->data);

    }

   public function undo()
    {
        if ($this->canUndo()) {
            $document = array_pop($this->backup);

               $this->manager->updateDocument(
                $document->id,
                [
                    'content' => $document->content
                ]
            );
        }
        //exception handing goes here
    }
}
