<?php
session_start();

require_once 'config/database.php';

$controller = isset($_GET['controller']) ? $_GET['controller'] : 'auth';

$action = isset($_GET['action']) ? $_GET['action'] : 'login';

$controllerName = ucfirst($controller) . 'Controller';

$controllerFile = 'controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;

    if (class_exists($controllerName)) {
        $obj = new $controllerName();
        
        if (method_exists($obj, $action)) {
            $obj->$action();
        } else {
            echo "<div style='text-align:center; margin-top:50px;'>";
            echo "<h3>404 - Action Not Found</h3>";
            echo "<p>Method <strong>$action</strong> tidak ditemukan di dalam <strong>$controllerName</strong>.</p>";
            echo "<a href='index.php'>Kembali ke Halaman Utama</a>";
            echo "</div>";
        }
    } else {
        echo "<h3>404 - Class Not Found</h3>";
    }
} else {
    header("Location: index.php?controller=auth&action=login");
    exit;
}
?>