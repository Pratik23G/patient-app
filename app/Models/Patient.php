<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Patient extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    /**
     * Which actions get logged to the audits table.
     * 'retrieved' also logs VIEWS (HIPAA wants "who looked at this record").
     * Note: this is verbose — every list load logs one row per patient shown.
     */
    protected $auditEvents = ['created', 'updated', 'deleted', 'retrieved'];

    protected $fillable = [
        'name',
        'dob',
        'diagnosis',
        'assigned_doctor',
    ];
}
