<?php
namespace App\CommandPattern\Commands;
use App\CommandPattern\AbstractCommand;
use App\Models\Document;
use App\Services\DocumentManager;



class DeleteDocumentCommand extends AbstractCommand
{


    public function __construct(private DocumentManager $manager, private $docId)
    {

    }

    public function execute()
    {
        $document = $this->manager->getDocument($this->docId);

        if($document){

            $this->backupState($document);

            $this->manager->deleteDocument($document->id);
        }

        // handle exceptions here
    }



    public function undo()
    {
        if ($this->canUndo()) {
           $document = array_pop($this->backup);
            $this->manager->restoreDocument($document->id);

        }

           // handle exceptions here

    }
}
