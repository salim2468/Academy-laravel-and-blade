<?php

namespace App\Actions\Document;

use App\Models\Document;

class CreateDocument
{
    public function execute($userId, $documentType, $path)
    {   
        $document =  Document::create([
            'user_id' => $userId,
            'document_type' => $documentType,
            'image_path' => $path,
        ]);
        return $document;
    }
}
