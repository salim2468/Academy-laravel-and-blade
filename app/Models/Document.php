<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    const DOCUMENT_CITIZENSHIP_FRONT  = 0;
    const DOCUMENT_CERTIFICATE_BACK  = 1;
    
    const DOCUMENT_SLC_CERTIFICATE  = 2;
    const DOCUMENT_MARKSHEET  = 3;
    const DOCUMENT_CHARACTER_CERTIFICATE  = 4;

    const DOCUMENT_BACHELOR_CERTIFICATE = 7;
    const DOCUMENT_MASTER_CERTIFICATE = 8;
    const DOCUMENT_EXPERINCE_LETTER = 9;


    const DOCUMENT_TYPE = [
        0 =>'Document Citizenship Front',
        1 =>'Document Citizenship Back',
        2 =>'Document Slc Certificate',
        3 =>'Document Marksheet',
        4 =>'Document Character Certificate',
    ];

    const STAFF_DOCUMENT_TYPE = [
        0 =>'Document Citizenship Front',
        1 =>'Document Citizenship Back',
        7 => 'Document Bacherlor Certificate',
        8 => 'Document Master Certificate',
        9 => 'Document Experience Letter',
    ];

    protected $fillable = ['user_id', 'document_type', 'image_path'];

    public function student()
    {
        return $this->belongsTo(Document::class, 'user_id');
    }
}
