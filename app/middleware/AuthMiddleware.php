<?php
class AuthMiddleware {
    private static array $publicRoutes = [
        '/login',
        '/logout',
    ];

    public static function handle(string $uri): void {
        if (in_array($uri, self::$publicRoutes)) {
            return;
        }

        if (!isset($_SESSION['user_id'])) {
            $_SESSION['redirect_after_login'] = $uri;
            header('Location: /login');
            exit;
        }

        self::checkRole($uri);
    }

    private static function checkRole(string $uri): void {
        $adminRoutes = ['/users', '/settings', '/system'];
        $role = $_SESSION['user_role'] ?? 'viewer';
        
        foreach ($adminRoutes as $adminRoute) {
            if (strpos($uri, $adminRoute) === 0 && $role !== 'admin') {
                http_response_code(403);
                die('Access denied: Admin privileges required.');
            }
        }
    }

    public static function requireApiAuth(): void {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
    }
}