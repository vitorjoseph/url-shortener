<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['id', 'original_url', 'short_code'])]
#[Table(key: 'short_code', keyType: 'string', incrementing: false)]
class Url extends Model {}
