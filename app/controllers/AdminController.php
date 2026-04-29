<?php
require_once __DIR__ . '/../../config/database.php';

class AdminController {

   public function login() {
    session_start();

    // 🧠 SI ES GET → mostrar vista
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        require_once __DIR__ . '/../views/admin/login.php';
        return;
    }

    // 🧠 SI ES POST → procesar login
    $id = $_POST['id'] ?? null;
    $contrasena = $_POST['contrasena'] ?? null;

    if (!$id || !$contrasena) {
        echo "Faltan datos ❌";
        return;
    }

    $db = Database::conectar();

    $sql = "SELECT * FROM devint_administrador WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("s", $id);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $admin = $resultado->fetch_assoc();

    if ($admin && $contrasena === $admin['contrasena']) {
        $_SESSION['admin'] = $admin['id'];

        header("Location: /DEVINT_WEB/public/?url=admin/dashboard");
        exit;
    } else {
        echo "Credenciales incorrectas ❌";
    }
}
    public function dashboard() {
        session_start();

        if (!isset($_SESSION['admin'])) {
            // 🔥 CORREGIDO
            header("Location: /DEVINT_WEB/public/?url=admin/login");
            exit;
        }

        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    public function logout() {
        session_start();
        session_destroy();

        // 🔥 CORREGIDO
        header("Location: /DEVINT_WEB
        /public/?url=admin/login");
        exit;
    }
}