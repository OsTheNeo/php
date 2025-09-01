# Arquitectura

## Módulos principales
- `routes/api.php`: define la ruta `/orders` que delega a `OrderController`.
- `app/Http/Controllers/OrderController.php`: valida parámetros y ejecuta consultas.
- Base de datos **PostgreSQL** con tablas `orders`, `customers`, `order_items` y `products`.
- Dependencias externas: framework **Laravel**, fachada **DB** y biblioteca **Carbon** para manejo de fechas.

## Flujo de datos de `/orders`
1. El cliente envía `GET /api/orders?startDate=YYYY-MM-DD&endDate=YYYY-MM-DD`.
2. `routes/api.php` enruta la petición a `OrderController@index`.
3. El controlador valida los parámetros, usa Carbon para normalizar fechas y construye una consulta SQL agregada.
4. La consulta se ejecuta mediante `DB::select` contra PostgreSQL.
5. Se devuelve una respuesta JSON con las órdenes y totales calculados.

```mermaid
sequenceDiagram
    participant C as Cliente
    participant R as Ruta /orders
    participant OC as OrderController
    participant DB as PostgreSQL

    C->>R: GET /orders?startDate=&endDate=
    R->>OC: index(request)
    OC->>OC: Validar y parsear fechas
    OC->>DB: SELECT agregada
    DB-->>OC: Resultados
    OC-->>C: JSON de órdenes
```

## Diagrama de capas
```mermaid
graph TD
    R[routes/api.php] --> OC[OrderController]
    OC --> DB[(PostgreSQL)]
    OC --> EXT[Carbon y DB Facade]
```

## Dependencias externas
- **PostgreSQL**: almacenamiento de datos, definido en `docker-compose.yml`.
- **Carbon**: manipulación de fechas.
- **DB Facade** de Laravel para ejecutar consultas SQL.
- **JMeter**: utilizado para pruebas de carga según `docker-compose.yml`.
