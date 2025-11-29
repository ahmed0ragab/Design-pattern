<?php

namespace App\Services;

use App\Models\Document;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;


// the following reciever class is responsible for all the bussniss logic in command pattern implementation


class DocumentManager
{

    public function create(string $title, string $content, int $authorId): Document
    {
        // STEP 1: PREPARE DATA FOR VALIDATION
        // compact() creates: ['title' => 'My Document', 'content' => 'Hello World', 'authorId' => 1]
        $data = compact('title', 'content', 'authorId');

        // STEP 2: CALL VALIDATE METHOD
        $this->validate($data, [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'authorId' => 'required|exists:users,id',
        ]);

        // STEP 3: VALIDATE METHOD EXECUTION (protected function)
        // $v = Validator::make($data, $rules)
        //      ↓ Creates validator instance with data and rules
        // if ($v->fails()) throw ValidationException...
        //      ↓ If ANY rule fails, throws exception (stops here!)
        //      ↓ If ALL rules pass, returns void (continues below)

        // STEP 4: CREATE DOCUMENT (only reached if validation passes)
        return Document::create([
            'title' => $title,
            'content' => $content,
            'author_id' => $authorId,    // Note: snake_case in DB
            'status' => 'draft',
        ]);
    }


    public function update(int $id, array $changes): Document
    {

        // find the docunent in DB first
        $doc = Document::findOrFail($id);

        // save the changes to DB
        $doc->fill($changes)->save();
        return $doc->refresh();
    }

    public function softDelete(int $id): void
    {
        // this doesn't accually delete the decument form the DB it make it invisible
        Document::findOrFail($id)->delete();
    }

    public function restore(int $id): Document
    {


        // Step 1: Find the document (role of withTrashed() including soft-deleted ones)
        $doc = Document::withTrashed()->findOrFail($id);

        // Step 2: Remove the deletion mark (set deleted_at = NULL)
        $doc->restore();

        // Step 3: Reload the document from DB and return it
        return $doc->refresh();
    }
    protected function validate(array $data, array $rules): void
    {
        // Create validator with data and rules
        $v = Validator::make($data, $rules);

        // If validation fails, throw exception with error messages
        if ($v->fails()) {
            throw ValidationException::withMessages(
                $v->errors()->toArray()
            );
        }
        // If validation passes, do nothing (void return)
    }
    // protected function validate(array $data, array $rules): void
    // {
    //     $v = Validator::make($data, $rules);
    //     if ($v->fails()) throw ValidationException::withMessages($v->errors()->toArray());
    // }
}
