<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Todos;

class TodoPolicy
{
    /**
     * Lihat semua todo (opsional)
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Lihat 1 todo
     */
    public function view(User $user, Todos $todo): bool
    {
        return $user->id === $todo->user_id;
    }

    /**
     * Create todo
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Update todo
     */
    public function update(User $user, Todos $todo): bool
    {
        return $user->id === $todo->user_id;
        // dd($user->id, $todo->user_id);
    }

    /**
     * Delete todo
     */
    public function delete(User $user, Todos $todo): bool
    {
        return $user->id === $todo->user_id;
    }
}