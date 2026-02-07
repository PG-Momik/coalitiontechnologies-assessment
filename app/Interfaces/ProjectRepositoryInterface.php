<?php

declare(strict_types=1);

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;
use App\Models\Project;

interface ProjectRepositoryInterface
{
    public function getAll(): Collection;
    public function create(array $data): Project;
}
