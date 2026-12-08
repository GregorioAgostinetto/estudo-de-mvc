<?php
declare(strict_types=1);

namespace App\Views;

class View
{
    public static function render(string $view, array $dados = []): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        extract($dados, EXTR_SKIP);
        $caminhoView = __DIR__ . '/' . ltrim($view, '/') . '.php';

        if (!file_exists($caminhoView)) {
            http_response_code(500);
            echo "Erro: View '{$view}' não encontrada.";
            return;
        }

        $caminhoLayout = __DIR__ . '/layouts/base.php';
        if (file_exists($caminhoLayout)) {
            ob_start();
            require $caminhoView;
            $conteudo = ob_get_clean();
            require $caminhoLayout;
            return;
        }

        require $caminhoView;
    }

    public static function escapar(mixed $valor): string
    {
        return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function csrfField(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $token = self::escapar($_SESSION['csrf_token']);
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }
}