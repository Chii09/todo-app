<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['title', 'due_date'])]
class Task extends Model
{
    public function isOverdue(): bool
    {
        return $this->due_date && $this->due_date < today()->toDateString() && !$this->is_completed;
    }
}
