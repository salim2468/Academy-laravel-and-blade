<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Actions\Document\CreateDocument;
use App\Actions\Document\UpdateDocument;
use App\Http\Requests\StoreDocumentRequest;

class DocumentController extends Controller
{
    public function uploadDocument(StoreDocumentRequest $request, string $userId, CreateDocument $createDocument)
    {       
            // Storing File Records
            if ($request->citizenShipFrontSide) {
                $citizenShipFrontSide = 'CF_' . time() . '.' . $request->citizenShipFrontSide->extension();
                $createDocument->execute($userId, Document::DOCUMENT_CITIZENSHIP_FRONT, 'documents/' . $citizenShipFrontSide);
                $request->citizenShipFrontSide->move(public_path('documents'), $citizenShipFrontSide);
            }

            if ($request->citizenShipBackSide) {
                $citizenShipBackSide  = 'CB_' . time() . '.' . $request->citizenShipBackSide->extension();
                $createDocument->execute($userId, Document::DOCUMENT_CERTIFICATE_BACK, 'documents/' . $citizenShipBackSide);
                $request->citizenShipBackSide->move(public_path('documents'), $citizenShipBackSide);
            }
            
            if ($request->sCertificate) {
                $sCertificate  = 'SC_' . time() . '.' . $request->sCertificate->extension();
                $createDocument->execute($userId, Document::DOCUMENT_SLC_CERTIFICATE, 'documents/' . $sCertificate);
                $request->sCertificate->move(public_path('documents'), $sCertificate);
            }

            if ($request->sMarksheet) {
                $sMarksheet  = 'SM_' . time() . '.' . $request->sMarksheet->extension();
                $createDocument->execute($userId, Document::DOCUMENT_MARKSHEET, 'documents/' . $sMarksheet);
                $request->sMarksheet->move(public_path('documents'), $sMarksheet);
            }

            if ($request->cCertificate) {
                $cCertificate  = 'CC_' . time() . '.' . $request->cCertificate->extension();
                $createDocument->execute($userId, Document::DOCUMENT_CHARACTER_CERTIFICATE, 'documents/' . $cCertificate);
                $request->cCertificate->move(public_path('documents'), $cCertificate);
            }

            if ($request->bachelorCertificate) {
                $bachelorCertificate  = 'BachleorC_' . time() . '.' . $request->bachelorCertificate->extension();
                $createDocument->execute($userId, Document::DOCUMENT_BACHELOR_CERTIFICATE, 'documents/' . $bachelorCertificate);
                $request->bachelorCertificate->move(public_path('documents'), $bachelorCertificate);
            }
            
            if ($request->masterCertificate) {
                $masterCertificate  = 'MasterC_' . time() . '.' . $request->masterCertificate->extension();
                $createDocument->execute($userId, Document::DOCUMENT_MASTER_CERTIFICATE, 'documents/' . $masterCertificate);
                $request->masterCertificate->move(public_path('documents'), $masterCertificate);
            }

            if ($request->workExperience) {
                $workExperience  = 'WorkE_' . time() . '.' . $request->workExperience->extension();
                $createDocument->execute($userId, Document::DOCUMENT_EXPERINCE_LETTER, 'documents/' . $workExperience);
                $request->workExperience->move(public_path('documents'), $workExperience);
            }

        return redirect()->back()->with('imageSucessMsg', 'Uploaded sucessfull');
    }

    public function destroy(Document $docId)
    {
        $docId->delete();
        return redirect()->back()->with('imageSucessMsg', 'Deleted ');
    }

    public function updateDocument(StoreDocumentRequest $request, string $userId, UpdateDocument $updateDocument)
    {
        if ($request->citizenShipFrontSide) {
            $citizenShipFrontSide = 'CF_' . time() . '.' . $request->citizenShipFrontSide->extension();
            $updateDocument->execute($userId, $citizenShipFrontSide);
            $request->citizenShipFrontSide->move(public_path('documents'), $citizenShipFrontSide);
        }
        if ($request->citizenShipBackSide) {
            $citizenShipBackSide  = 'CB_' . time() . '.' . $request->citizenShipBackSide->extension();
            $updateDocument->execute($userId, $citizenShipBackSide);
            $request->citizenShipBackSide->move(public_path('documents'), $citizenShipBackSide);
        }
        if ($request->sCertificate) {
            $sCertificate  = 'SC_' . time() . '.' . $request->sCertificate->extension();
            $updateDocument->execute($userId, $sCertificate);
            $request->sCertificate->move(public_path('documents'), $sCertificate);
        }
        if ($request->sMarksheet) {
            $sMarksheet  = 'SM_' . time() . '.' . $request->sMarksheet->extension();
            $updateDocument->execute($userId, $sMarksheet);
            $request->sMarksheet->move(public_path('documents'), $sMarksheet);
        }
        if ($request->cCertificate) {
            $cCertificate  = 'CC_' . time() . '.' . $request->cCertificate->extension();
            $updateDocument->execute($userId, $cCertificate);
            $request->cCertificate->move(public_path('documents'), $cCertificate);
        }
        if ($request->bachelorCertificate) {
            $bachelorCertificate  = 'BachleorC_' . time() . '.' . $request->bachelorCertificate->extension();
            $updateDocument->execute($userId, Document::DOCUMENT_BACHELOR_CERTIFICATE, 'documents/' . $bachelorCertificate);
            $request->bachelorCertificate->move(public_path('documents'), $bachelorCertificate);
        }
        
        if ($request->masterCertificate) {
            $masterCertificate  = 'MasterC_' . time() . '.' . $request->masterCertificate->extension();
            $updateDocument->execute($userId, Document::DOCUMENT_MASTER_CERTIFICATE, 'documents/' . $masterCertificate);
            $request->masterCertificate->move(public_path('documents'), $masterCertificate);
        }

        if ($request->workExperience) {
            $workExperience  = 'WorkE_' . time() . '.' . $request->workExperience->extension();
            $updateDocument->execute($userId, Document::DOCUMENT_EXPERINCE_LETTER, 'documents/' . $workExperience);
            $request->workExperience->move(public_path('documents'), $workExperience);
        }

        return redirect()->back()->with('imageSucessMsg', 'Updated Document Sucessfully');
    }
}
