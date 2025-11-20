# 🚀 Instrucciones Rápidas - Shadow Ticket Support

## Backend PHP

### 1. Iniciar el servidor
```bash
cd backend
php -S localhost:8000
```

El servidor estará disponible en `http://localhost:8000`

### 2. Probar endpoints

**Login:**
```bash
curl -X POST http://localhost:8000/api/login.php \
  -H "Content-Type: application/json" \
  -d '{"correo":"tu@email.com","contraseña":"tu_password"}'
```

**Tickets (requiere token):**
```bash
curl -X GET http://localhost:8000/api/tickets/tecnico.php \
  -H "Authorization: Bearer TU_TOKEN"
```

## Frontend React Native

### 1. Instalar dependencias
```bash
cd ShadowPro
npm install
```

### 2. Configurar URL del API

Editar `ShadowPro/src/config/api.js`:
- Para emulador: `http://localhost:8000`
- Para dispositivo físico: `http://TU_IP_LOCAL:8000` (ej: `http://192.168.1.100:8000`)

**Para encontrar tu IP local:**
- Windows: `ipconfig` (buscar IPv4)
- Mac/Linux: `ifconfig` o `ip addr`

### 3. Iniciar la aplicación
```bash
npm start
```

Luego:
- Presiona `a` para Android
- Presiona `i` para iOS
- O escanea el QR con Expo Go

## ⚠️ Problemas Comunes

### Error: "Network request failed"
- Verifica que el servidor PHP esté corriendo
- Si usas dispositivo físico, asegúrate de usar la IP local, no `localhost`
- Verifica que ambos dispositivos estén en la misma red WiFi

### Error: "CORS policy"
- El backend ya tiene CORS configurado
- Si persiste, verifica que el servidor esté enviando los headers correctos

### Error de conexión a base de datos
- Verifica las credenciales en `backend/bd.php`
- Asegúrate de que la base de datos PostgreSQL esté accesible

## 📱 Estructura de Roles

- **Rol 1:** Administrador → AdminScreen
- **Rol 2:** Técnico → TecnicoScreen (gestión de tickets)
- **Rol 3:** Estándar → EstandarScreen (crear tickets)

## 🔑 Credenciales de Prueba

Usa las credenciales de tu base de datos PostgreSQL. Asegúrate de tener usuarios con diferentes roles (1, 2, 3) para probar la redirección.









