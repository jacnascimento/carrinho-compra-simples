<?php

namespace App\Repositories;

interface CheckoutRepositoryInterface
{
    public function save(array $checkoutData): array;
}

