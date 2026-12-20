<?php

namespace App\Models;

class CallWidgetModel extends SiteSettingModel
{
    protected $table         = 'call_widget';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['icon', 'title', 'phone', 'timing', 'is_active', 'updated_at'];
}
