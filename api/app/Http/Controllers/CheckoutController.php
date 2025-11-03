<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Services\CheckoutService;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;

class CheckoutController extends Controller
{
    public function __construct(
        private CheckoutService $checkoutService
    ) {}

    public function calculateTotal(CheckoutRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $result = $this->checkoutService->calculateTotal($validated);

            return response()->json([
                'valor_total' => $result['total'],
            ], 200);

        } catch (InvalidArgumentException $e) {
            return response()->json([
                'valor_total' => null,
                'error' => $e->getMessage(),
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'valor_total' => null,
                'error' => 'Erro ao calcular valor total',
            ], 500);
            
            \Log::error('Erro ao calcular valor total: ' . $e->getMessage());
        }
    }
}

