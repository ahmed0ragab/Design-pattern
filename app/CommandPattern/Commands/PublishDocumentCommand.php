<?php
namespace App\CommandPattern\Commands;

use App\CommandPattern\AbstractCommand;
use App\Services\DocumentManager;



class PublishDocumentCommand extends AbstractCommand
{


    public function __construct(private DocumentManager $manager, private $docId)
    {

    }

    public function execute()
    {
        $document = $this->manager->getDocument($this->docId);
        $this->backupState($document);
        $this->manager->publishDocument($this->docId);

    }
   public function undo()
    {
        if ($this->canUndo()) {
            $document = array_pop($this->backup);

             $this->manager->unPublishDocument($document);
        }
        //exception handing goes here
    }
}
