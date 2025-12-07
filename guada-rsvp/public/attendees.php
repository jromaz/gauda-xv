<?php
require_once '../src/db.php';
require_once '../src/attendee_manager.php';

$attendees = getConfirmedAttendees();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = $_POST['id'];
    $guests = $_POST['guests'];
    updateNumberOfGuests($id, $guests);
    header("Location: attendees.php");
    exit();
}

function getFilteredAttendees($name = '', $surname = '', $tableNumber = '') {
    return filterAttendees($name, $surname, $tableNumber);
}

$filteredAttendees = getFilteredAttendees($_GET['name'] ?? '', $_GET['surname'] ?? '', $_GET['table_number'] ?? '');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmados - Guadalupe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Lista de Confirmados</h1>
        <form class="mb-4" method="GET">
            <div class="row">
                <div class="col">
                    <input type="text" name="name" class="form-control" placeholder="Nombre" value="<?php echo htmlspecialchars($_GET['name'] ?? ''); ?>">
                </div>
                <div class="col">
                    <input type="text" name="surname" class="form-control" placeholder="Apellido" value="<?php echo htmlspecialchars($_GET['surname'] ?? ''); ?>">
                </div>
                <div class="col">
                    <input type="text" name="table_number" class="form-control" placeholder="Número de Mesa" value="<?php echo htmlspecialchars($_GET['table_number'] ?? ''); ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                </div>
            </div>
        </form>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Cantidad de Personas</th>
                    <th>Detalles</th>
                    <th>Número de Mesa</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($filteredAttendees as $attendee): ?>
                <tr>
                    <td><?php echo htmlspecialchars($attendee['name']); ?></td>
                    <td>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="id" value="<?php echo $attendee['id']; ?>">
                            <input type="number" name="guests" value="<?php echo $attendee['guests']; ?>" min="1" max="4" required>
                            <button type="submit" name="update" class="btn btn-success btn-sm">Actualizar</button>
                        </form>
                    </td>
                    <td><?php echo htmlspecialchars($attendee['details']); ?></td>
                    <td><?php echo htmlspecialchars($attendee['table_number']); ?></td>
                    <td>
                        <input type="checkbox" class="form-check-input">
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>