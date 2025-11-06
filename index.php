<?php
/**
 * Front Controller - Punt d'entrada únic de l'aplicació
 * Redirigeix totes les peticions al controlador corresponent
 */

// Incloure el controlador principal
require_once __DIR__ . '/controllers/jocController.php';

// Obtenir l'acció de la petició (per defecte: llistar)
$accio = $_GET['accio'] ?? 'llistar';

// Processar l'acció
processarAccio($accio);
?>
