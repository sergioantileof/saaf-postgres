<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignRequirement extends Model
{
    use HasFactory;
    
    protected $connection = "mysql_enrol";
    
    protected $table = "campaign_requirements";

    protected $casts = [
        'updatedAt' => 'datetime',
        'createdAt' => 'datetime'
    ];
}
