<?php

namespace App\Http\Controllers;

use App\Core\Csrf;
use App\Core\View;

abstract class Controller
{
    protected function render(string $view, array $data = [], string $layout = 'app'): void
    {
        $data['csrf'] = Csrf::token();
        $data['authUser'] = $_SESSION['user'] ?? null;
        $data['authBusiness'] = $_SESSION['business'] ?? null;
        View::render($view, $data, $layout);
    }

    protected function validateCsrf(): void
    {
        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            exit('Security token mismatch.');
        }
    }

    protected function rememberInput(): void
    {
        $_SESSION['_old'] = $_POST;
    }
}
