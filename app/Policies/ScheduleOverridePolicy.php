<?php

namespace App\Policies;

use App\Models\ScheduleOverride;
use App\Models\User;

/**
 * Otorisasi tingkat DATA: "boleh mengubah data INI atau tidak?"
 * Dikenali otomatis Laravel karena namanya mengikuti konvensi: {Model}Policy.
 */
class ScheduleOverridePolicy
{
    /** Pemilik boleh mengubah usulannya selama masih menunggu; PJ Kelas boleh semuanya. */
    public function update(User $user, ScheduleOverride $override): bool
    {
        return $user->isPjKelas()
            || ($override->user_id === $user->id && $override->status === 'pending');
    }

    /** Pemilik boleh menarik usulan yang menunggu atau yang sudah ditolak (agar bisa diajukan ulang). */
    public function delete(User $user, ScheduleOverride $override): bool
    {
        return $user->isPjKelas()
            || ($override->user_id === $user->id && in_array($override->status, ['pending', 'rejected'], true));
    }

    /** Hanya PJ Kelas yang boleh menyetujui/menolak, dan hanya untuk usulan yang masih menunggu. */
    public function review(User $user, ScheduleOverride $override): bool
    {
        return $user->isPjKelas() && $override->status === 'pending';
    }
}
