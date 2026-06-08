<?php
class AuthController {
    public function loginForm() {
        if (isset($_SESSION['user_id'])) {
            header('Location: /');
            exit;
        }
        require_once BASE_PATH . '/app/views/auth/login.php';
    }

    public function login() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = (new User())->findByEmail($email);
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];

            // Update last login
            (new User())->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

            header('Location: /');
            exit;
        }

        $_SESSION['error'] = 'Invalid credentials';
        header('Location: /login');
    }

    public function logout() {
        session_destroy();
        header('Location: /login');
    }
}