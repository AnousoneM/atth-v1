<?php
require __DIR__ . '/vendor/autoload.php';

use App\Models\Database;

$pdo = Database::createInstancePDO();

if ($pdo === null) {
    echo "❌ Connexion échouée";
} else {
    echo "✅ Connexion OK à la base !";
}
