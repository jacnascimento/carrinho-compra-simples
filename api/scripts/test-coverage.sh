#!/bin/bash

# Script para executar testes com cobertura
# Uso: ./scripts/test-coverage.sh [opções]

echo "Executando testes com cobertura..."

# Verificar se PCOV está instalado
if ! php -m | grep -q pcov; then
    echo "⚠️  PCOV não está instalado. Reconstrua o container Docker."
    echo "   Execute: docker-compose build backend"
    exit 1
fi

# Executar testes com cobertura
php artisan test --coverage --coverage-html=coverage --coverage-text

echo ""
echo "✅ Relatório HTML gerado em: coverage/index.html"

