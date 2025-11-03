<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ValidateOrigin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $origin = $request->headers->get('Origin');
        
        // Se não há Origin header, pode ser:
        // - Requisição do mesmo domínio (não é CORS)
        // - Requisição via proxy (Vite, nginx, etc)
        // - Requisição direta (Postman, curl, etc)
        // Nesses casos, permitir prosseguir
        if (!$origin) {
            return $next($request);
        }

        $allowedOrigins = $this->getAllowedOrigins();

        // Se não há origens permitidas configuradas e está em produção, bloquear
        if (empty($allowedOrigins) && app()->environment('production')) {
            return response()->json([
                'message' => 'CORS: Nenhuma origem permitida configurada.',
            ], 403);
        }

        // Se não há origens permitidas em desenvolvimento, permitir (mais flexível)
        if (empty($allowedOrigins)) {
            return $next($request);
        }

        // Verificar se a origem está na lista de permitidas
        if (!in_array($origin, $allowedOrigins, true)) {
            // Em desenvolvimento, logar para debug
            if (app()->environment('local', 'development')) {
                Log::warning('CORS: Origem não permitida', [
                    'origin' => $origin,
                    'ip' => $request->ip(),
                    'path' => $request->path(),
                ]);
            }

            return response()->json([
                'message' => 'CORS: Origem não permitida.',
            ], 403);
        }

        return $next($request);
    }

    /**
     * Retorna a lista de origens permitidas
     */
    private function getAllowedOrigins(): array
    {
        $origins = env('CORS_ALLOWED_ORIGINS', 'http://localhost:5173,http://127.0.0.1:5173');
        
        if (empty($origins)) {
            return [];
        }

        // Separar por vírgula e limpar espaços
        $originsArray = array_map('trim', explode(',', $origins));
        
        // Remover valores vazios
        return array_filter($originsArray);
    }
}

