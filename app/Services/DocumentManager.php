<?php
/**
 *Receiver Implementation
DocumentManager class implemented as receiver containing actual business logic
Receiver methods are simple operations that commands delegate to
Receiver has no knowledge of command objects or invoker
Receiver handles data persistence and validation logic
 */

namespace App\Services;

use App\CommandPattern\CommandInterface;
use App\Models\Document;



class DocumentManager
{


    public function createDocument($title, $content, $author, $status, $archived)
    {


       $document = Document::create([
            'title'=>$title,
            'content'=>$content,
            'author'=>$author,
            'status'=>$status,
            'archived'=>$archived

        ]);
        return $document;
    }


    public function updateDocument($docId  , $newContent)
    {
        $document = Document::find($docId);

        if (!$document) {
            return null;
        }

        $document->update([
            'content' => $newContent
        ]);

        return $document->refresh();
    }



    public function publishDocument($docId)
    {

        $document = Document::find($docId);

        if (!$document) {
            return null;
        }

        $document->update([
            'status' => 'published'
        ]);

        return $document->refresh();
    }

        public function unPublishDocument(int $docId)
    {

            $document = Document::find($docId);


            $document->status = 'draft';
            $document->save();


    }


    public function archiveDocument($docId)
    {

        $document = Document::find($docId);

        if (!$document) {
            return null;
        }

        $document->update([
            'archived' => true
        ]);

        return $document->refresh();
    }

    public function unArchiveDocument($docId){
                $document = Document::find($docId);

        if (!$document) {
            return null;
        }

        $document->update([
            'archived' => false
        ]);

        return $document->refresh();
    }
    public function deleteDocument($docId)
    {
        $document = Document::find($docId);

        if (!$document) {
            return null;
        }

        $document->delete();

        return true;
    }


    public function restoreDocument($docId)
    {
        $document = Document::withTrashed()->find($docId);

        if (!$document) {
            return false;
        }
        $document->restore();
        return true;
    }

    public function getDocument($DocId){
            return Document::find($DocId);
    }


}
