# 🎀 Guía de Instalación - Proyecto Gauda XV

## ✅ LO QUE YA TENÉS FUNCIONANDO

Tu proyecto **ya está casi listo**. Los archivos están bien configurados:

- ✅ `db.php` - Conexión configurada con `127.0.0.1`
- ✅ `rsvp.php` - Servidor que procesa el formulario
- ✅ `rsvp_widget.php` - Formulario HTML
- ✅ `index.php` - Página principal

## 🔴 LO QUE FALTA

Solo falta **crear la base de datos con todas las columnas**. El archivo `guada.sql` estaba incompleto.

---

## 📝 PASOS PARA INSTALAR (5 minutos)

### **Paso 1: Asegurate que XAMPP esté corriendo**

1. Abrí el **Panel de Control de XAMPP**
2. Iniciá **Apache** (si no está verde)
3. Iniciá **MySQL** (si no está verde)

### **Paso 2: Entrá a phpMyAdmin**

1. Abrí tu navegador
2. Andá a: `http://localhost/phpmyadmin`
3. Si te pide usuario y contraseña:
   - **Usuario:** `root`
   - **Contraseña:** (dejala vacía, solo presioná Enter)

### **Paso 3: Ejecutá el script de instalación**

1. En phpMyAdmin, hacé clic en la pestaña **"SQL"** (arriba)
2. Abrí el archivo `INSTALAR_BASE_DE_DATOS.sql` que está en tu proyecto
3. Copiá **TODO** el contenido del archivo
4. Pegalo en el cuadro de texto grande de phpMyAdmin
5. Hacé clic en el botón **"Continuar"** (abajo a la derecha)

### **Paso 4: Verificá que se creó correctamente**

Después de ejecutar el script, deberías ver:

- ✅ Un mensaje verde que dice "comando ejecutado correctamente"
- ✅ Una tabla mostrando la estructura de `confirmations`
- ✅ Un mensaje: "✅ Base de datos instalada correctamente!"

---

## 🧪 PROBÁ EL FORMULARIO

1. Abrí tu navegador
2. Andá a: `http://localhost/guada/v04/index.php`
3. Scrolleá hasta la sección **"Confirmá tu asistencia"**
4. Completá el formulario con datos de prueba
5. Hacé clic en **"Enviar confirmación"**

**Si todo está bien**, deberías ver un mensaje:
> ¡Confirmación recibida! 🎉 (Reserva a nombre de [TU NOMBRE], total estimado: X)

---

## 🔍 VERIFICA LOS DATOS GUARDADOS

Para ver las confirmaciones que se guardaron:

1. En phpMyAdmin, hacé clic en la base de datos **`guada`** (menú izquierdo)
2. Hacé clic en la tabla **`confirmations`**
3. Hacé clic en la pestaña **"Examinar"**
4. Vas a ver todas las confirmaciones con sus datos

---

## 🎯 PANEL DE ADMINISTRACIÓN

Para ver y gestionar las confirmaciones de forma visual:

1. Abrí: `http://localhost/guada/v04/admin.php`
2. Acá vas a poder:
   - Ver todas las confirmaciones
   - Asignar números de mesa
   - Buscar invitados
   - Exportar a CSV

---

## ❗ SI ALGO NO FUNCIONA

### Error: "Table 'guada.confirmations' doesn't exist"

**Solución:** Ejecutaste el script SQL? Revisá el Paso 3.

### Error: "Unknown column 'message' in 'field list'"

**Solución:** La tabla se creó con el `guada.sql` viejo. Ejecutá el `INSTALAR_BASE_DE_DATOS.sql` completo.

### Error: "Host 'localhost' is not allowed to connect"

**Solución:** Esto es raro porque `db.php` ya usa `127.0.0.1`. Revisá que:
1. MySQL esté corriendo en XAMPP
2. No hayas modificado `db.php`

### El formulario no hace nada al enviar

**Solución:** 
1. Abrí las **Herramientas de Desarrollo** (F12)
2. Andá a la pestaña **"Console"**
3. Fijate si hay errores en rojo
4. Enviame una captura de pantalla de los errores

---

## 📂 ESTRUCTURA DEL PROYECTO

```
v04/
├── index.php                    # Página principal
├── rsvp_widget.php              # Formulario de confirmación
├── rsvp.php                     # Procesa confirmaciones
├── admin.php                    # Panel de administración
├── db.php                       # Conexión a base de datos
├── INSTALAR_BASE_DE_DATOS.sql   # 👈 Script de instalación
├── setup_database.sql           # (alternativa, mismo contenido)
└── guada.sql                    # ⚠️ OBSOLETO, no usar
```

---

## ✨ PRÓXIMOS PASOS DESPUÉS DE INSTALAR

1. **Probá el formulario** con datos de prueba
2. **Revisá el panel de admin** para ver las confirmaciones
3. **Personalizá** los textos, colores o imágenes según gustes
4. **Compartí** el link del proyecto con los invitados

---

**¿Dudas?** Decime qué error te sale y te ayudo! 🚀
