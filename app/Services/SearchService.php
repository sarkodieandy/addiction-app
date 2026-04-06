<?php

namespace App\Services;

use App\Contracts\Repositories\SearchRepositoryInterface;
use App\Models\User;

class SearchService
{
    public function __construct(
        protected SearchRepositoryInterface $search
    ) {
    }

    public function search(User $user, string $query, int $limitPerGroup = 8): array
    {
        return $this->search->search($user, $query, $limitPerGroup);
    }
}

