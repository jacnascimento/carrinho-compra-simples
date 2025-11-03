#!/bin/bash
set -e

# Verificar se o Laravel já foi instalado
if [ ! -f "artisan" ]; then
    echo "Instalando Laravel..."
    composer create-project laravel/laravel /tmp/laravel --prefer-dist --no-interaction
    cp -r /tmp/laravel/. .
    rm -rf /tmp/laravel
    echo "Laravel instalado com sucesso!"
fi

# Ajustar permissões
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

# Executar o comando passado como argumento (ou o padrão se nenhum for passado)
exec "$@"

