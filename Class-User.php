<?php

class User
{
    private int $userId;
    private string $username;
    private string $password;
    private string $nama;
    private string $role;

    public function __construct(
        int $userId = 0,
        string $username = '',
        string $password = '',
        string $nama = '',
        string $role = ''
    ) {
        $this->userId = $userId;
        $this->username = $username;
        $this->password = $password;
        $this->nama = $nama;
        $this->role = $role;
    }

    // Getter & Setter
    public function getUserId(): int { return $this->userId; }
    public function getUsername(): string { return $this->username; }
    public function getNama(): string { return $this->nama; }
    public function getRole(): string { return $this->role; }

    public function login(string $user, string $pass): bool
    {
        if (empty($user) || empty($pass)) {
            return false;
        }

        // Contoh verifikasi kredensial (pada implementasi nyata hubungkan ke query database + password_verify)
        if ($this->username === $user && password_verify($pass, $this->password)) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['user_id'] = $this->userId;
            $_SESSION['username'] = $this->username;
            $_SESSION['nama'] = $this->nama;
            $_SESSION['role'] = $this->role;
            return true;
        }

        return false;
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        session_destroy();
    }
}