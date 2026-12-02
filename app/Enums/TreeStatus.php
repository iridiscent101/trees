<?php

namespace App\Enums;

enum TreeStatus: string
{
    case New = 'new';
    case Existing = 'existing';
    case Removed = 'removed';
    case Missing = 'missing';
    case Archived = 'archived';
}
