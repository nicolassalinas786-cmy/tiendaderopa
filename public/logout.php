<?php
require_once dirname(__DIR__) . '/config/database.php';
$_SESSION = array();
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <script>
        sessionStorage.clear();
        localStorage.removeItem('salinas_usuario');
        window.location.href = 'login.php';
    </script>
</head>
<body>
</body>
</html>
