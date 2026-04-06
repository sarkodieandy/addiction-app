<?php

namespace App\Contracts\Repositories;

use App\Models\User;

interface SearchRepositoryInterface
{
    public function search(User $user, string $query, int $limitPerGroup = 8): array;
}

