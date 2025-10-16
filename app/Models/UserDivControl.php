<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDivControl extends Model
{
    //
    protected $fillable = [
        'user_id',
        'can_view_infra_dashboard',
        'can_view_infra_request_form',
        'can_view_infra_request_list',
        'can_view_software_dashboard',
        'can_view_software_request_form',
        'can_view_software_list',
        'can_view_datacenter_dashboard',
        'can_view_data_center_form',
        'can_view_data_center_list',
        // ... လိုအပ်သလို Div Field များ ထပ်ထည့်နိုင်သည် ...
    ];
}
