<?php

namespace App\Models;

use PDO;
use PDOException;

class Database
{
    public static function createInstancePDO(): PDO|null
    {
        // Charger le fichier .env
        $dotenv = \Dotenv\Dotenv::createImmutable(__DIR__ . '/../../');
        $dotenv->load();
        // Variables communes
        $db_host = $_ENV['DB_HOST'];
        $db_user = $_ENV['DB_USER'];
        $db_password = $_ENV['DB_PASS'];
        // On choisit la base selon APP_ENV
        $db_name = $_ENV['APP_ENV'] === 'test'
            ? $_ENV['DB_NAME_TEST']
            : $_ENV['DB_NAME_DEV'];
        try {
            // utf8mb4 pour supporter accents + emojis (si la BDD est configurée en conséquence)
            $pdo = new PDO(
                "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
                $db_user,
                $db_password
            );
            // Mode ERRMODE_EXCEPTION uniquement en dev
            if ($_ENV['APP_ENV'] === 'dev') {
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }
            return $pdo;
        } catch (PDOException $e) {
            return null;
        }
    }
}

    //     /**
    //      * Permet de créer une instance de PDO
    //      * @return object Instance PDO ou Null
    //      */
    //     public static function createInstancePDO(): ?PDO
    //     {
    //         // on déclare des variables : il s'agit des paramètres de notre container docker
    //         $db_host = 'db';
    //         $db_name = 'atth';
    //         $db_user = 'root';
    //         $db_password = 'root';

    //         try {
    //             // j'utilise les variables plus haut
    //             $pdo = new PDO('mysql:host=' . $db_host . ';dbname=' . $db_name . ';charset=utf8', $db_user, $db_password);
    //             // A Activer seulement en developpement pour gagner en visibilité sur les erreurs SQL
    //             $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //             // On retourne l'instance de PDO qui sera un objet
    //             return $pdo;
    //         } catch (PDOException $e) {
    //             // test unitaire pour vérifier que la connexion à la base de données fonctionne
    //             // echo 'Erreur : ' . $e->getMessage();
    //             return null;
    //         }
    //     }
    // }
