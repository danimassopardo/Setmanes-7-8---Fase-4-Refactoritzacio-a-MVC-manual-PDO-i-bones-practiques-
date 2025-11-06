<?php
/**
 * Model per a la gestió de jocs
 * Conté totes les operacions CRUD per a la taula 'jocs'
 */

require_once __DIR__ . '/../config/db.php';

/**
 * Obté tots els jocs de la base de dades
 * 
 * @return array Array associatiu amb tots els jocs
 */
function obtenirTotsElsJocs() {
    $pdo = getConnection();
    $stmt = $pdo->query("SELECT * FROM jocs ORDER BY id DESC");
    return $stmt->fetchAll();
}

/**
 * Obté un joc específic per ID
 * 
 * @param int $id ID del joc a obtenir
 * @return array|false Array associatiu amb les dades del joc o false si no existeix
 */
function obtenirJocPerId($id) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT * FROM jocs WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch();
}

/**
 * Afegeix un nou joc a la base de dades
 * 
 * @param string $nom Nom del joc
 * @param string $plataforma Plataforma del joc
 * @param int $any Any de llançament
 * @param string $genre Gènere del joc
 * @return bool True si s'ha inserit correctament, false en cas contrari
 */
function afegirJoc($nom, $plataforma, $any, $genre) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("INSERT INTO jocs (nom, plataforma, any, genre) VALUES (:nom, :plataforma, :any, :genre)");
    return $stmt->execute([
        'nom' => $nom,
        'plataforma' => $plataforma,
        'any' => $any,
        'genre' => $genre
    ]);
}

/**
 * Actualitza un joc existent
 * 
 * @param int $id ID del joc a actualitzar
 * @param string $nom Nom del joc
 * @param string $plataforma Plataforma del joc
 * @param int $any Any de llançament
 * @param string $genre Gènere del joc
 * @return bool True si s'ha actualitzat correctament, false en cas contrari
 */
function actualitzarJoc($id, $nom, $plataforma, $any, $genre) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("UPDATE jocs SET nom = :nom, plataforma = :plataforma, any = :any, genre = :genre WHERE id = :id");
    return $stmt->execute([
        'id' => $id,
        'nom' => $nom,
        'plataforma' => $plataforma,
        'any' => $any,
        'genre' => $genre
    ]);
}

/**
 * Elimina un joc de la base de dades
 * 
 * @param int $id ID del joc a eliminar
 * @return bool True si s'ha eliminat correctament, false en cas contrari
 */
function eliminarJoc($id) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("DELETE FROM jocs WHERE id = :id");
    return $stmt->execute(['id' => $id]);
}
?>
