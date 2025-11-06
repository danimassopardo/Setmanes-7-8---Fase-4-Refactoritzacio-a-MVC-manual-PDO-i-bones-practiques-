<?php
/**
 * Fitxer de configuració de la base de dades
 * Gestiona la connexió a MySQL utilitzant PDO
 * 
 * NOTA DE SEGURETAT: En producció, utilitzar variables d'entorn o un fitxer
 * de configuració separat que no es pugui a git per gestionar credencials.
 */

// Configuració de la base de dades
// En producció, considerar l'ús de getenv() per a major seguretat
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'jocs_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Funció per obtenir la connexió PDO a la base de dades
 * 
 * @return PDO Objecte de connexió PDO
 * @throws PDOException Si la connexió falla
 */
function getConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        die("Error de connexió a la base de dades: " . $e->getMessage());
    }
}
?>
