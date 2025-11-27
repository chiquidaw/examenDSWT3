<?php
require_once '../bootstrap.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id']) || !isset($_SESSION['user_id'])) {
    die('El id del usuario o el taller no son válidos.');
}

$id_usuario = $_SESSION['user_id'];

$titulo ="Formulario para crear una reserva";
include '../src/views/header.php';
?>
    <form action="reservationStore.php" method="post">
        <input type="hidden" name="id" value="<?= $id_usuario ?>">
        <div>
            <label for="persons">Cantidad de personas:</label>
            <input type="number" id="persons" name="persons" required>
        </div>
    </form>
<?php
include '../src/views/footer.php';
?>