<?php
// Modèle utilisateur : identifiants en dur (démo uniquement)
class UserModel
{
    private const USERS = [
        'admin' => 'admin123',
    ];

    public static function authenticate(string $login, string $password): bool
    {
        return isset(self::USERS[$login])
            && hash_equals(self::USERS[$login], $password);
    }
}
