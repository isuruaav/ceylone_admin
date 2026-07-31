<?php

namespace App\Helpers;

use App\Models\ActivityLog;

class ActivityLogger
{
    public static function log(string $description, $subject = null, array $properties = []): void
    {
        ActivityLog::create([
            'log_name'     => 'admin',
            'description'  => $description,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id'   => $subject?->id,
            'causer_type'  => auth()->check() ? get_class(auth()->user()) : null,
            'causer_id'    => auth()->id(),
            'properties'   => $properties,
        ]);
    }
}