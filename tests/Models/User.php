<?php

declare(strict_types=1);

namespace Coolsam\FormShell\Tests\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $guarded = [];
}
