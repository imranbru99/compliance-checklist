<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplianceItem extends Model
{
    protected $table = 'compliance_items';

    protected $fillable = ['rule', 'owner', 'due_on', 'evidence'];

    protected $casts = ['due_on' => 'date', 'evidence' => 'boolean'];
}
