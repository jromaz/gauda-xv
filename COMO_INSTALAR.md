# 🎀 Guía Rápida: Instalar Base de Datos

## 🚀 Instalación Automática (MÁS FÁCIL)

1. **Abrí tu navegador** y andá a:
   ```
   http://localhost/guada/v04/install_db.php
   ```

2. **Hacé clic en "Instalar Base de Datos"**
   - El script va a crear automáticamente:
     - La base de datos `guada`
     - La tabla `confirmations` con todas las columnas
     - Los índices necesarios

3. **Cuando veas "¡Instalación completada exitosamente!"**
   - ✅ Ya está todo listo
   - Podés probar el formulario

---

## 📝 Verificación Manual (Si querés revisar)

### Acceder a phpMyAdmin:

1. Abrí: `http://localhost/phpmyadmin`
2. Usuario: `root`
3. Contraseña: (dejala vacía)

### Verificar que se creó todo:

1. En el menú izquierdo, hacé clic en la base de datos **`guada`**
2. Deberías ver la tabla **`confirmations`**
3. Hacé clic en `confirmations` y luego en la pestaña **"Estructura"**
4. Verificá que tenga estas columnas:
   - `id`
   - `name`
   - `message` ← IMPORTANTE
   - `guests`
   - `details`
   - `table_number`
   - `family_json` ← IMPORTANTE
   - `created_at`

---

## 🧪 Probar el Formulario

1. Abrí: `http://localhost/guada/v04/index.php`
2. Scrolleá hasta **"Confirmá tu asistencia"**
3. Completá el formulario con datos de prueba
4. Hacé clic en **"Enviar confirmación"**
5. Deberías ver: **"¡Confirmación recibida! 🎉"**

---

## 📊 Ver las Confirmaciones

### Opción 1: Panel de Administración
```
http://localhost/guada/v04/admin.php
```

### Opción 2: phpMyAdmin
1. Abrí phpMyAdmin
2. Seleccioná la base `guada`
3. Hacé clic en la tabla `confirmations`
4. Pestaña **"Examinar"**

---

## ❗ Solución de Problemas

### Error: "MySQL no está corriendo"
**Solución:**
1. Abrí el Panel de Control de XAMPP
2. Hacé clic en **Start** en la fila de MySQL
3. Esperá que se ponga verde
4. Recargá `install_db.php`

### Error: "Access denied for user 'root'@'localhost'"
**Solución:**
1. En el Panel de XAMPP, hacé clic en **Config** (MySQL)
2. Seleccioná **my.ini**
3. Buscá la línea `bind-address` y asegurate que diga:
   ```
   bind-address = 127.0.0.1
   ```
4. Guardá y reiniciá MySQL

### El formulario no guarda los datos
**Solución:**
1. Abrí las Herramientas de Desarrollo (F12)
2. Pestaña **Console**
3. Fijate si hay errores en rojo
4. Pestaña **Network**
5. Enviá el formulario de nuevo
6. Hacé clic en la petición `rsvp.php`
7. En **Response** vas a ver el error exacto

---

## 🎯 Archivos Importantes

- **Instalador:** `install_db.php` ← Usá este para instalar todo
- **Conexión:** `db.php` (ya configurado con 127.0.0.1)
- **Formulario:** `rsvp_widget.php` (HTML del formulario)
- **Procesador:** `rsvp.php` (recibe y guarda los datos)
- **Admin:** `admin.php` (ver confirmaciones)

---

¿Todo listo? Ejecutá `install_db.php` y listo! 🚀
