# Imagem oficial leve do PHP 8.2 Alpine
FROM php:8.2-cli-alpine

# Diretório de trabalho
WORKDIR /var/www/html

# Copiar todos os arquivos da aplicação
COPY . /var/www/html

# Garantir permissão de escrita para a pasta de dados e cache local
RUN mkdir -p /var/www/html/data/.cache && chmod -R 775 /var/www/html/data

# Porta padrão do Render e múltiplos workers para concorrência no servidor PHP
ENV PORT=10000
ENV PHP_CLI_SERVER_WORKERS=4
EXPOSE 10000

# Inicialização com OPcache ativo, ocultação de versão do PHP e suporte à porta dinâmica do Render
CMD ["sh", "-c", "php -d expose_php=0 -d display_errors=0 -d opcache.enable=1 -d opcache.enable_cli=1 -S 0.0.0.0:${PORT:-10000} router.php"]
