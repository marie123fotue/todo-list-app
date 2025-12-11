<!-- Database connection parameters.  -->
<?php 
 define('DB_USER', 'root'); 
define('DB_PASS', ''); 

define('DB_NAME', 'todolist'); 
define('DB_HOST', '127.0.0.1'); 
define('DB_PORT', '3306'); 


// 1. Connexion à la BDD
try {
    // Utilisation de PDO (PHP Data Objects) pour une connexion sécurisée
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME,
        DB_USER,
        DB_PASS
    );
    // Afficher les erreurs SQL du code
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// 2. Fonction pour récupérer et trier les tâches (plus récent au plus ancien)
function fetch_todos($pdo) {
    $stmt = $pdo->query("SELECT * FROM todo ORDER BY created_at DESC");
    // PDO::FETCH_OBJ retourne les résultats sous forme d'objets
    return $stmt->fetchAll(PDO::FETCH_OBJ); 
}

// Initialisation (ou rafraîchissement) de la liste des tâches
$taches = fetch_todos($pdo);

?>