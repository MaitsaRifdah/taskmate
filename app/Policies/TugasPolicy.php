<?php

namespace App\Policies;

use App\Models\Tugas;
use App\Models\User;

class TugasPolicy
{
    public function view(User $user, Tugas $tugas): bool
    {
        return $tugas->user_id === $user->id;
    }

    public function update(User $user, Tugas $tugas): bool
    {
        return $tugas->user_id === $user->id;
    }

    public function delete(User $user, Tugas $tugas): bool
    {
        return $tugas->user_id === $user->id;
    }
}
