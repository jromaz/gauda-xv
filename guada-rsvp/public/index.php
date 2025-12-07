<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar Asistencia - XV Años de Guadalupe</title>
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>Confirma tu Asistencia</h1>
        <form id="rsvp-form" onsubmit="submitRSVP(event)">
            <div class="mb-3">
                <label for="name" class="form-label">Nombre Completo</label>
                <input type="text" class="form-control" id="name" placeholder="Tu nombre completo" required>
            </div>
            <div class="mb-3">
                <label for="guests" class="form-label">Cantidad de Personas</label>
                <input type="number" class="form-control" id="guests" min="1" max="4" placeholder="1" required>
            </div>
            <div class="mb-3">
                <label for="details" class="form-label">Detalles Adicionales</label>
                <textarea class="form-control" id="details" rows="3" placeholder="Alergias alimentarias, necesidades especiales, etc."></textarea>
            </div>
            <div class="mb-3">
                <label for="table_number" class="form-label">Número de Mesa</label>
                <input type="number" class="form-control" id="table_number" min="1" placeholder="Número de mesa" required>
            </div>
            <button type="submit" class="btn btn-primary">Confirmar</button>
        </form>
    </div>
    <script src="script.js"></script>
</body>
</html>