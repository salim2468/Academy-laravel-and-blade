<?php

namespace App\Http\Controllers\Student;

use App\Models\Document;
use App\Http\Controllers\Controller;

class DocumentController extends Controller
{
    public function show($studentId)
    {
        $documents = Document::where('user_id', $studentId)
            ->get();

        return view('student.pages.documents.document_index')
            ->with([
                'documents' => $documents,
                'DOCUMENT_TYPES' => Document::DOCUMENT_TYPE
            ]);
    }

    public function create()
    {
        $documents = Document::where('user_id', auth()->user()->id)
            ->get()->keyBy('document_type');

        return view('student.pages.documents.document_create')
            ->with([
                'documents' => $documents->keyBy('document_type'),
                'DOCUMENT_TYPES' => Document::DOCUMENT_TYPE,
                'userId' => auth()->user()->id
            ]);
    }
}
