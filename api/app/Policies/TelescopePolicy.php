<?php

namespace App\Policies;

class TelescopePolicy
{
    /**
     * Determine whether the user can access Telescope.
     *
     * @return bool
     */
    public function viewAny(): bool
    {
        // Permitir acesso apenas em ambiente local/desenvolvimento
        return app()->environment(['local', 'development']);
    }
}

