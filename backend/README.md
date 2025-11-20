# Shadow Ticket Support - Backend API

Backend PHP con PostgreSQL para el sistema de gestión de tickets.

## Estructura

```
backend/
├── bd.php                    # Conexión a PostgreSQL
├── api/
│   ├── login.php            # POST /api/login
│   └── tickets/
│       ├── tecnico.php      # GET /api/tickets/tecnico
│       └── gestionar.php    # POST /api/tickets/gestionar
└── .htaccess                # Configuración Apache
```

## Endpoints

### POST /api/login
Autentica al usuario con correo y contraseña.

**Request:**
```json
{
  "correo": "usuario@ejemplo.com",
  "contraseña": "password123"
}
```

**Response:**
```json
{
  "success": true,
  "user": {
    "Id_usuario": 123,
    "Nombre": "Juan",
    "Id_rol": 2,
    "token": "simulated_jwt_token"
  }
}
```

### GET /api/tickets/tecnico
Obtiene lista de tickets abiertos. Requiere token en header `Authorization: Bearer {token}`.

**Response:**
```json
[
  {
    "Id_Ticket": 101,
    "Titulo": "Problema de red",
    "Id_Tecnico": null,
    "CreadorNombre": "Pedro Gómez",
    "Prioridad": "Alta"
  }
]
```

### POST /api/tickets/gestionar
Acepta o finaliza un ticket. Requiere token en header.

**Request:**
```json
{
  "id_ticket": 101,
  "id_tecnico": 123,
  "accion": "aceptar"
}
```

**Acciones válidas:** `aceptar`, `finalizar`

## Configuración

La conexión a PostgreSQL está configurada en `bd.php` con las credenciales de Render.

## Notas

- El token actualmente es simulado. En producción, implementar JWT real.
- Las contraseñas deberían estar hasheadas en la base de datos.









