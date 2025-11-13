<?php

declare(strict_types=1);

namespace App\Repositories;

use Illuminate\Contracts\Database\Eloquent\Builder;

interface Repository
{
    public function builder(): Builder;
}
