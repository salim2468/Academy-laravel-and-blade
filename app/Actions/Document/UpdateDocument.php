<?php

namespace App\Actions\Document;

use App\Models\Document;
use Illuminate\Support\Facades\File;


class UpdateDocument
{
    /**
     * Update image path of specified document
     *
     * @param  int  $userId
     * @param  string  $imagePath
     * @return \Illuminate\Http\Response
     */
    public function execute($userId, $imagePath)
    {   $document = Document::where('user_id', $userId)
            ->where('document_type', Document::DOCUMENT_CITIZENSHIP_FRONT)
            ->first();
            if (File::exists($document['image_path'])) {
                File::delete($document['image_path']);
            } 
        $result =  $document->update(['image_path'=>'documents/'.$imagePath]);
        return $result;
    }
}
