<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isOwner();
    }

    public function update(User $user, Category $category): bool
    {
        return $user->isOwner();
    }

    public function archive(User $user, Category $category): bool
    {
        return $user->isOwner() && $category->products()->doesntExist();
    }
}
