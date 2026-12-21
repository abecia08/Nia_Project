<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['software_id', 'account_name', 'username', 'password'])]
#[Hidden(['username', 'password'])]
class SoftwareAccount extends Model
{
    public function software(): BelongsTo
    {
        return $this->belongsTo(Software::class);
    }

    protected function casts(): array
    {
        return [
            'username' => 'encrypted',
            'password' => 'encrypted',
        ];
    }
}
