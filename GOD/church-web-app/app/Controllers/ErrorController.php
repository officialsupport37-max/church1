<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;

class ErrorController extends Controller {
    public function notFound(): void {
        http_response_code(404);
        $this->render('errors/404', [], 'public');
    }
    public function methodNotAllowed(): void {
        http_response_code(405);
        $this->render('errors/405', [], 'public');
    }
    public function forbidden(): void {
        http_response_code(403);
        $this->render('errors/403', [], 'public');
    }
    public function serverError(): void {
        http_response_code(500);
        $this->render('errors/500', [], 'public');
    }
}
