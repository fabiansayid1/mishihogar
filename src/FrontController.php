<?php
declare(strict_types=1);

namespace App;

use App\controller\ControllerUser;
use App\controller\ControllerCat;
use App\controller\ControllerMedicalRecord;
use App\utils\SimpleLogger;

class FrontController
{
    public function dispatch(): void
    {
        $route = $_GET['route'] ?? 'home';
        SimpleLogger::info("Acceso a ruta: $route");

        switch ($route) {
            case 'home':
                $title = 'Portada Digital - MishiHogar';
                require __DIR__ . '/../view/static/header.php';
                require __DIR__ . '/../view/static/navigator.php';
                require __DIR__ . '/../view/main.php';
                require __DIR__ . '/../view/static/footer.php';
                break;

            // Autenticación
            case 'login':
                (new ControllerUser())->showLogin();
                break;
            case 'authenticate':
                (new ControllerUser())->authenticate();
                break;
            case 'register':
                (new ControllerUser())->showRegister();
                break;
            case 'register_save':
                (new ControllerUser())->register();
                break;
            case 'logout':
                (new ControllerUser())->logout();
                break;

            // CRUD Usuarios (Protegido)
            case 'users':
                (new ControllerUser())->index();
                break;
            case 'users_create':
                (new ControllerUser())->createForm();
                break;
            case 'users_edit':
                (new ControllerUser())->editForm();
                break;
            case 'users_save':
                (new ControllerUser())->save();
                break;
            case 'users_delete':
                (new ControllerUser())->delete();
                break;

            // Catálogo público y CRUD Gatos (Protegido)
            case 'catalog':
                (new ControllerCat())->publicCatalog();
                break;
            case 'cats':
                (new ControllerCat())->index();
                break;
            case 'cats_create':
                (new ControllerCat())->createForm();
                break;
            case 'cats_edit':
                (new ControllerCat())->editForm();
                break;
            case 'cats_save':
                (new ControllerCat())->save();
                break;
            case 'cats_delete':
                (new ControllerCat())->delete();
                break;

            // CRUD Controles Médicos / Vacunas (Protegido)
            case 'medical':
                (new ControllerMedicalRecord())->index();
                break;
            case 'medical_create':
                (new ControllerMedicalRecord())->createForm();
                break;
            case 'medical_edit':
                (new ControllerMedicalRecord())->editForm();
                break;
            case 'medical_save':
                (new ControllerMedicalRecord())->save();
                break;
            case 'medical_delete':
                (new ControllerMedicalRecord())->delete();
                break;

            default:
                http_response_code(404);
                echo "<h1>404 - Ruta no encontrada</h1><a href='index.php?route=home'>Volver al inicio</a>";
                break;
        }
    }
}
