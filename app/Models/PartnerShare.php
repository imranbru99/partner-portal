<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerShare extends Model
{
    protected $table = 'partner_shares';

    protected $fillable = ['partner', 'deal', 'open', 'note'];

    protected $casts = ['open' => 'boolean'];
}
