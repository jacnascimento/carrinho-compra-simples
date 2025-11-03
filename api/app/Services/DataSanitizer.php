<?php

namespace App\Services;

class DataSanitizer
{
    /**
     * Sanitiza uma string removendo tags HTML e caracteres perigosos
     */
    public static function sanitizeString(?string $value, int $maxLength = null): ?string
    {
        if ($value === null) {
            return null;
        }

        // Remove espaços no início e fim
        $value = trim($value);

        // Remove tags HTML/XML (prevenção XSS)
        $value = strip_tags($value);

        // Converte caracteres especiais em entidades HTML
        $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8', false);

        // Remove caracteres de controle e caracteres não imprimíveis
        $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value);

        // Remove múltiplos espaços em branco
        $value = preg_replace('/\s+/', ' ', $value);

        // Limita o tamanho se especificado
        if ($maxLength !== null && mb_strlen($value) > $maxLength) {
            $value = mb_substr($value, 0, $maxLength);
        }

        return $value;
    }

    /**
     * Sanitiza um email (trim e lowercase)
     */
    public static function sanitizeEmail(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return strtolower(trim($value));
    }

    /**
     * Sanitiza um nome (remove caracteres especiais perigosos, mantém acentos)
     */
    public static function sanitizeName(?string $value, int $maxLength = 255): ?string
    {
        if ($value === null) {
            return null;
        }

        // Remove espaços no início e fim
        $value = trim($value);

        // Remove tags HTML
        $value = strip_tags($value);

        // Remove caracteres de controle
        $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value);

        // Remove múltiplos espaços
        $value = preg_replace('/\s+/', ' ', $value);

        // Limita o tamanho
        if (mb_strlen($value) > $maxLength) {
            $value = mb_substr($value, 0, $maxLength);
        }

        return $value;
    }

    /**
     * Sanitiza um valor numérico garantindo que seja float válido
     */
    public static function sanitizeNumeric(mixed $value): float
    {
        // Converte para float, removendo qualquer formatação
        if (is_string($value)) {
            // Remove espaços e caracteres não numéricos (exceto ponto e vírgula)
            $value = preg_replace('/[^\d.,\-]/', '', $value);
            // Substitui vírgula por ponto (formato brasileiro)
            $value = str_replace(',', '.', $value);
        }

        $floatValue = (float) $value;

        // Garante que não seja negativo (a menos que seja necessário)
        return max(0, $floatValue);
    }

    /**
     * Sanitiza um valor inteiro
     */
    public static function sanitizeInteger(mixed $value): int
    {
        return (int) $value;
    }

    /**
     * Sanitiza um array de produtos
     */
    public static function sanitizeProducts(array $products): array
    {
        $sanitized = [];

        foreach ($products as $product) {
            if (!is_array($product)) {
                continue;
            }

            $sanitized[] = [
                'nome' => self::sanitizeString($product['nome'] ?? null, 255),
                'valor' => self::sanitizeNumeric($product['valor'] ?? 0),
                'quantidade' => max(1, self::sanitizeInteger($product['quantidade'] ?? 1)),
            ];
        }

        return $sanitized;
    }
}

