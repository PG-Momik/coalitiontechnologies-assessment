<?php

declare(strict_types=1);

namespace App\Interfaces;

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;

interface ProjectRepositoryInterface
{
    public function getAll(): Collection;

    public function find(int $id): ?Project;

    public function create(array $data): Project;
}
