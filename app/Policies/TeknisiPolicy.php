<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Teknisi;

class TeknisiPolicy
{
    // Semua user yang login boleh melihat daftar teknisi
    public function viewAny(User $user): bool
    {
        return true;
    }

    // Hanya admin boleh menambah teknisi
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    // Admin dan teknisi boleh mengedit data
    public function update(User $user, Teknisi $teknisi): bool
    {
        return in_array($user->role, ['admin', 'teknisi'], true);
    }

    // Hanya admin boleh menghapus teknisi
    public function delete(User $user, Teknisi $teknisi): bool
    {
        return $user->role === 'admin';
    }
}
