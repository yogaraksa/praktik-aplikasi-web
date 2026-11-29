<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /** Tugas bersifat pribadi: hanya pemilik (dan PJ Kelas) yang boleh mengubahnya. */
    public function update(User $user, Task $task): bool
    {
        return $user->isPjKelas() || $task->user_id === $user->id;
    }

    public function delete(User $user, Task $task): bool
    {
        return $this->update($user, $task);
    }
}
