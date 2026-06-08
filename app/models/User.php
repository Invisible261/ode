<?php
// ============================================================
// ODE — User Model
// ============================================================

class User extends Model {
    protected string $table = 'users';

    /**
     * Find a user by email address
     */
    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Verify password and update last login
     */
    public function authenticate(string $email, string $password): ?array {
        $user = $this->findByEmail($email);
        if ($user && password_verify($password, $user['password_hash'])) {
            // Update last login timestamp
            $this->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);
            return $user;
        }
        return null;
    }

    /**
     * Check if user has admin role
     */
    public function isAdmin(int $userId): bool {
        $user = $this->find($userId);
        return $user && $user['role'] === 'admin';
    }

    /**
     * Create a new user (password will be hashed)
     */
    public function createUser(string $email, string $password, string $fullName, string $role = 'operator'): int {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        return $this->insert([
            'email' => $email,
            'password_hash' => $hash,
            'full_name' => $fullName,
            'role' => $role,
        ]);
    }
}