# Shadow Ticket Support

Sistema completo de gestión de tickets con **Backend PHP (PostgreSQL)** y **Frontend React Native (Expo)**.

## 📋 Estructura del Proyecto

```
proyecto_bueno2/
├── backend/                  # Backend PHP API
│   ├── bd.php               # Conexión a PostgreSQL
│   ├── api/
│   │   ├── login.php       # POST /api/login
│   │   └── tickets/
│   │       ├── tecnico.php # GET /api/tickets/tecnico
│   │       └── gestionar.php # POST /api/tickets/gestionar
│   └── README.md
└── ShadowPro/              # Frontend React Native
    ├── src/
    │   ├── context/
    │   │   └── AuthContext.js
    │   ├── screens/
    │   │   ├── LoginScreen.js
    │   │   ├── TecnicoScreen.js
    │   │   ├── AdminScreen.js
    │   │   └── EstandarScreen.js
    │   ├── navigation/
    │   │   └── AppNavigator.js
    │   └── services/
    │       └── api.js
    └── package.json
```

## 🚀 Configuración del Backend

### Requisitos
- PHP 7.4 o superior
- Extensión PDO PostgreSQL
- Servidor web (Apache/Nginx) o PHP built-in server
- PostgreSQL (ya configurado en Render)

### Instalación

1. **Configurar conexión a base de datos:**
   - Las credenciales ya están configuradas en `backend/bd.php`
   - La conexión apunta a: `postgresql://ivan:lRQPy6PBPUaXTQOHpTqe5ZvbEkLKYGqS@dpg-d4evo8i4d50c73e4emlg-a.oregon-postgres.render.com/shadowticketsupport_jqr2`

2. **Iniciar servidor PHP:**
   ```bash
   cd backend
   php -S localhost:8000
   ```

   O configurar Apache/Nginx para servir la carpeta `backend/`.

### Endpoints Disponibles

#### POST /api/login.php
Autentica al usuario.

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

#### GET /api/tickets/tecnico.php
Obtiene tickets abiertos. Requiere header: `Authorization: Bearer {token}`

#### POST /api/tickets/gestionar.php
Gestiona tickets (aceptar/finalizar). Requiere header: `Authorization: Bearer {token}`

**Request:**
```json
{
  "id_ticket": 101,
  "id_tecnico": 123,
  "accion": "aceptar" // o "finalizar"
}
```

## 📱 Configuración del Frontend

### Requisitos
- Node.js 16 o superior
- Expo CLI
- Dispositivo móvil o emulador

### Instalación

1. **Instalar dependencias:**
   ```bash
   cd ShadowPro
   npm install
   ```

2. **Configurar URL del API:**
   - Editar `ShadowPro/src/services/api.js`
   - Cambiar `API_BASE_URL` por la URL de tu servidor backend
   - Para desarrollo local: `http://localhost:8000`
   - Para dispositivo físico: usar la IP de tu máquina (ej: `http://192.168.1.100:8000`)

3. **Iniciar aplicación:**
   ```bash
   npm start
   ```

   Luego escanear el código QR con Expo Go o presionar `a` para Android / `i` para iOS.

## 🎨 Características

### Autenticación y Roles
- **Rol 1 (Administrador):** Acceso al panel de administración
- **Rol 2 (Técnico):** Gestión de tickets abiertos
- **Rol 3 (Estándar):** Panel de usuario con opción de crear tickets

### Pantalla de Técnico
- Listado de tickets abiertos con prioridad
- Botón "Aceptar Ticket" para tickets sin asignar
- Botón "Finalizar Ticket" para tickets asignados al técnico
- Indicador "Asignado a otro" para tickets asignados a otros técnicos
- Pull-to-refresh para actualizar lista

### Diseño
- Tema oscuro minimalista
- Color primario: `#2c5364`
- Interfaz moderna y responsive

## 🔐 Seguridad

**Nota importante:** El sistema actual usa tokens simulados. Para producción:
- Implementar JWT real con verificación de firma
- Hashear contraseñas con `password_hash()` en PHP
- Usar HTTPS en producción
- Validar y sanitizar todas las entradas

## 📝 Notas de Desarrollo

- El token actualmente es un base64 del JSON del usuario (solo para desarrollo)
- Las contraseñas se verifican con `password_verify()` si están hasheadas, o comparación directa si no
- CORS está habilitado para desarrollo (`Access-Control-Allow-Origin: *`)

## 🐛 Solución de Problemas

### Error de conexión a la base de datos
- Verificar que las credenciales en `bd.php` sean correctas
- Verificar que la base de datos esté accesible desde tu servidor

### Error de conexión desde el móvil
- Verificar que el dispositivo móvil y la computadora estén en la misma red
- Usar la IP local de tu máquina en lugar de `localhost`
- Verificar que el firewall permita conexiones en el puerto del servidor

### Error de CORS
- Asegurarse de que el backend esté enviando los headers CORS correctos
- Verificar que el método HTTP sea el correcto (GET/POST)

## 📄 Licencia

Este proyecto es de uso educativo/demostrativo.









