<?php

namespace App\Controllers;

use App\Models\User;

class UserController
{
    public function register()
    {
        $errors = [];
        $firstname = $lastname = $email = '';

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $firstname = trim($_POST['firstname'] ?? '');
            $lastname  = trim($_POST['lastname'] ?? '');
            $email     = trim($_POST['email'] ?? '');
            $password  = $_POST['password'] ?? '';
            $confirm   = $_POST['confirm'] ?? '';

            // Regex : lettres (accents OK), espaces, apostrophes, tirets
            $regexNom   = '/^[\p{L}][\p{L} \'\-]{1,49}$/u';
            $regexEmail = '/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/';

            // Vérifications
            if (!preg_match($regexNom, $firstname)) {
                $errors[] = "Le prénom n'est pas valide (2-50 caractères, lettres et tirets seulement).";
            }
            if (!preg_match($regexNom, $lastname)) {
                $errors[] = "Le nom n'est pas valide (2-50 caractères, lettres et tirets seulement).";
            }
            if (!preg_match($regexEmail, $email)) {
                $errors[] = "L'email n'est pas valide.";
            }
            if (strlen($password) < 8) {
                $errors[] = "Le mot de passe doit faire au moins 8 caractères.";
            }
            if ($password !== $confirm) {
                $errors[] = "Les mots de passe ne correspondent pas.";
            }

            if (User::checkMail($email) === true) {
                $errors[] = "L'adresse mail est déjà utilisée, veuillez réessayer.";
            }

            // ✅ Si pas d'erreurs : on enregistre et on redirige vers login
            if (empty($errors)) {
                $usermodel = new User();
                $usermodel->createUser($email, $password, $firstname, $lastname);

                header("Location: index.php?url=login");
                exit;
            }

            // Les erreurs sont affichées dans la vue
        }

        require_once __DIR__ . "/../Views/register.php";
    }

    public function login()
    {

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            // je créé un tableau d'erreurs vide car pas d'erreur
            $errors = [];

            if (isset($_POST["email"])) {
                // on va vérifier si c'est vide
                if (empty($_POST["email"])) {
                    // si c'est vide, je créé une erreur dans mon tableau
                    $errors['email'] = 'Mail obligatoire';
                }
            }

            if (isset($_POST["password"])) {
                // on va vérifier si c'est vide
                if (empty($_POST["password"])) {
                    // si c'est vide, je créé une erreur dans mon tableau
                    $errors['password'] = 'Mot de passe obligatoire';
                }
            }

            // nous vérifions s'il n'y a pas d'erreur = on regarde si le tableau est vide.
            if (empty($errors)) {

                if (User::checkMail($_POST["email"])) {

                    $userInfos = new User();
                    $userInfos->getUserInfosByEmail($_POST["email"]);

                    if (password_verify($_POST["password"], $userInfos->password)) {

                        // Nous allons créer une variable de session "user" avec les infos du User
                        $_SESSION["user"]["id"] = $userInfos->id;
                        $_SESSION["user"]["email"] = $userInfos->email;
                        $_SESSION["user"]["firstname"] = $userInfos->firstname;
                        $_SESSION["user"]["lastname"] = $userInfos->lastname;
                        // Normalisation du rôle (évite les soucis si la BDD contient 'Admin', 'admin '...)
                        $role = strtolower(trim((string)($userInfos->role ?? 'user')));
                        $_SESSION["user"]["role"] = $role !== '' ? $role : 'user';
                        // On garde aussi un "username" (affichage) pour compatibilité avec le reste du projet
                        $_SESSION["user"]["username"] = $userInfos->username;
                        $_SESSION["user"]["inscription"] = $userInfos->inscription;

                        // Nous allons ensuite faire une redirection sur une page choisie
                        header("Location: index.php?url=profil");
                    } else {
                        $errors['connexion'] = 'Mail ou Mot de passe incorrect';
                    }
                } else {
                    $errors['connexion'] = 'Mail ou Mot de passe incorrect';
                }
            }
        }

        require_once __DIR__ . "/../Views/login.php";
    }

    public function logout()
    {
        unset($_SESSION['user']);
        session_destroy();
        header('Location: index.php?url=home');
    }
    public function profil()
    {
        // Vérifier si l'utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?url=login');
            exit;
        }

        // Si le rôle a été modifié en base (ex: via phpMyAdmin), on resynchronise ici.
        // Ça évite d'avoir "user" affiché alors que la BDD dit "admin".
        $email = (string)($_SESSION['user']['email'] ?? '');
        if ($email !== '') {
            $fresh = new User();
            if ($fresh->getUserInfosByEmail($email)) {
                $_SESSION['user']['firstname'] = $fresh->firstname;
                $_SESSION['user']['lastname']  = $fresh->lastname;
                $_SESSION['user']['username']  = $fresh->username;
                $_SESSION['user']['inscription'] = $fresh->inscription;
                $_SESSION['user']['role'] = strtolower(trim((string)($fresh->role ?? 'user')));
            }
        }

        // On récupère uniquement les infos utilisateur (pas d'annonces dans ce projet)
        $user = $_SESSION['user'];

        require __DIR__ . "/../Views/profil.php";
    }
}