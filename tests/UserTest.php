<?php

use PHPUnit\Framework\TestCase;
use App\Models\User;
use App\Models\Database;

class UserTest extends TestCase
{
    protected function setUp(): void
    {
        // On vide la table avant chaque test
        $pdo = Database::createInstancePDO();
        $pdo->exec("TRUNCATE TABLE users");
        // On insère un utilisateur de test
        $pdo->exec("INSERT INTO users (u_email, u_password, u_firstname, u_lastname, u_username)
 VALUES ('test@mail.com', 'pass', 'John', 'Doe', 'John Doe')");
    }
    public function testCheckMailReturnsTrueWhenMailExists()
    {
        // ✅ assertTrue → on attend que le résultat soit vrai
        $this->assertTrue(User::checkMail('test@mail.com'));
    }
    public function testCheckMailReturnsFalseWhenMailDoesNotExist()
    {
        // ✅ assertFalse → on attend que le résultat soit faux
        $this->assertFalse(User::checkMail('notfound@mail.com'));
    }
    public function testCheckUsernameReturnsTrueWhenUsernameExists()
    {
        $this->assertTrue(User::checkUsername('John Doe'));
    }
    public function testCheckUsernameReturnsFalseWhenUsernameDoesNotExist()
    {
        $this->assertFalse(User::checkUsername('paul'));
    }
}
