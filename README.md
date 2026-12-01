# API REST de Conversión de Monedas (CLP a USD)

API desarrollada en PHP y Laravel para consultar una tasa de cambio fija de $950 CLP por USD y convertir montos enteros en pesos chilenos a dólares estadounidenses.

## Requisitos

- PHP 8.2 o superior
- Composer
- Postman, Thunder Client o cURL

## Instalación y ejecución local

1. Clonar el repositorio:
   ```bash
   git clone https://github.com/TzmaozZ/conversion-monedas-api.git
   cd conversion-monedas
   ```

2. Instalar dependencias:
   ```bash
   composer install
   ```

3. Configurar entorno y generar clave de aplicación:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Iniciar el servidor local:
   ```bash
   php artisan serve
   ```

La API quedará disponible en `http://127.0.0.1:8000`.

## Endpoints

### `GET /api/exchange-rate`

Consulta la tasa de cambio fija utilizada.

Respuesta (`200`):
```json
{
    "exchange_rate": 950
}
```

### `POST /api/convert`

Convierte un monto en CLP a USD redondeado a 2 decimales.

Cuerpo de ejemplo:
```json
{
    "amount": 19000
}
```

Respuesta exitosa (`200`):
```json
{
    "success": true,
    "amount_clp": 19000,
    "amount_usd": 20,
    "exchange_rate": 950
}
```

Respuesta con error de validación (`422`):
```json
{
    "success": false,
    "message": "El monto debe ser mayor a cero."
}
```