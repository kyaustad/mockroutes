# mockroutes — FieldRoutes API mock (PHP 8.3 NTS + SQLite, no framework)
FROM php:8.3-cli-alpine

# pdo_sqlite, sqlite3, mbstring and json ship enabled in the official image.
WORKDIR /app
COPY public ./public
COPY src ./src
COPY reference/swagger.json ./reference/swagger.json
RUN mkdir -p /data && chown -R www-data:www-data /data

ENV MOCK_DB_PATH=/data/mockroutes.sqlite \
    PHP_CLI_SERVER_WORKERS=4
USER www-data
EXPOSE 8080
HEALTHCHECK --interval=30s --timeout=3s CMD wget -qO- http://127.0.0.1:8080/ >/dev/null || exit 1
CMD ["php", "-d", "variables_order=EGPCS", "-S", "0.0.0.0:8080", "-t", "public", "public/index.php"]
