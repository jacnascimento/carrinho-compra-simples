<?php

namespace App\Repositories;

class CheckoutRepository implements CheckoutRepositoryInterface
{
    public function save(array $checkoutData): array
    {
        return $checkoutData;
    }
}

