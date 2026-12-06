<?php

function findUserByEmail(string $email): ?array
{
    $stmt = db()->prepare('SELECT id, name, email, password_hash, created_at FROM users WHERE email = :email');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function findUserById(int $id): ?array
{
    $stmt = db()->prepare('SELECT id, name, email, password_hash, created_at FROM users WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function addUser(string $name, string $email, string $password): bool
{
    $stmt = db()->prepare(
        'INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)'
    );
    return $stmt->execute([
        'name' => $name,
        'email' => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);
}

