<?php
/**
Concrete Commands
CreateDocumentCommand implemented to create new documents with title, content, and author
UpdateDocumentCommand implemented to modify existing document content and metadata
PublishDocumentCommand implemented to change document status from draft to published
ArchiveDocumentCommand implemented to move documents to archived state
DeleteDocumentCommand implemented to soft delete or permanently remove documents
Each command maintains backup state before execution for undo operations

 */
namespace App\CommandPattern\Commands;
use App\CommandPattern\AbstractCommand;
use App\Services\DocumentManager;


class CreateDocumentCommand extends AbstractCommand
{

    public function __construct(
    private DocumentManager $manager ,
    private $title,
    private $content,
    private $author,
    private $status,
    private $archived)
    {


    }

    public function execute()
    {
      $document = $this->manager->createDocument(
            $this->title,
            $this->content,
            $this->author,
            $this->status,
            $this->archived,
        );
        if($document){

            $this->backupState($document);
        }
        // handle exceptions here

    }
  public function undo()
{
    if ($this->canUndo()) {
        $document = array_pop($this->backup);
        $this->manager->deleteDocument($document->id);
    }
        // handle exceptions here

}

}
