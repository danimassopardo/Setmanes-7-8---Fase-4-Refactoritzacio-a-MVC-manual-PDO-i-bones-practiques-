<?php
/**
 * Controlador per a la gestió de jocs
 * Gestiona les accions i enrutament de l'aplicació
 */

require_once __DIR__ . '/../models/jocModel.php';

/**
 * Valida les dades d'un joc
 * 
 * @param string $nom Nom del joc
 * @param string $plataforma Plataforma del joc
 * @param int $any Any de llançament
 * @param string $genre Gènere del joc
 * @return string|null Error message or null if valid
 */
function validarDadesJoc($nom, $plataforma, $any, $genre) {
    if (empty($nom) || empty($plataforma) || empty($genre)) {
        return "Tots els camps són obligatoris";
    }
    if ($any < 1950 || $any > 2100) {
        return "L'any ha d'estar entre 1950 i 2100";
    }
    return null;
}

/**
 * Processa les accions rebudes per paràmetre GET
 * 
 * @param string $accio Acció a executar
 */
function processarAccio($accio) {
    switch ($accio) {
        case 'llistar':
        case '':
            llistarJocs();
            break;
        case 'afegir':
            mostrarFormulariAfegir();
            break;
        case 'guardar':
            guardarJoc();
            break;
        case 'editar':
            mostrarFormulariEditar();
            break;
        case 'actualitzar':
            actualitzarJocAccio();
            break;
        case 'eliminar':
            mostrarConfirmacioEliminar();
            break;
        case 'esborrar':
            esborrarJoc();
            break;
        default:
            llistarJocs();
            break;
    }
}

/**
 * Mostra la llista de tots els jocs
 */
function llistarJocs() {
    $jocs = obtenirTotsElsJocs();
    require __DIR__ . '/../views/llistaJocs.php';
}

/**
 * Mostra el formulari per afegir un nou joc
 */
function mostrarFormulariAfegir() {
    require __DIR__ . '/../views/afegirJoc.php';
}

/**
 * Guarda un nou joc a la base de dades
 */
function guardarJoc() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = trim($_POST['nom'] ?? '');
        $plataforma = trim($_POST['plataforma'] ?? '');
        $any = intval($_POST['any'] ?? 0);
        $genre = trim($_POST['genre'] ?? '');
        
        $error = validarDadesJoc($nom, $plataforma, $any, $genre);
        
        if ($error === null) {
            afegirJoc($nom, $plataforma, $any, $genre);
            header('Location: index.php?accio=llistar');
            exit;
        } else {
            require __DIR__ . '/../views/afegirJoc.php';
        }
    }
}

/**
 * Mostra el formulari per editar un joc existent
 */
function mostrarFormulariEditar() {
    $id = intval($_GET['id'] ?? 0);
    if ($id > 0) {
        $joc = obtenirJocPerId($id);
        if ($joc) {
            require __DIR__ . '/../views/editarJoc.php';
        } else {
            header('Location: index.php?accio=llistar');
            exit;
        }
    } else {
        header('Location: index.php?accio=llistar');
        exit;
    }
}

/**
 * Actualitza un joc existent a la base de dades
 */
function actualitzarJocAccio() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = intval($_POST['id'] ?? 0);
        $nom = trim($_POST['nom'] ?? '');
        $plataforma = trim($_POST['plataforma'] ?? '');
        $any = intval($_POST['any'] ?? 0);
        $genre = trim($_POST['genre'] ?? '');
        
        $error = validarDadesJoc($nom, $plataforma, $any, $genre);
        
        if ($id > 0 && $error === null) {
            actualitzarJoc($id, $nom, $plataforma, $any, $genre);
            header('Location: index.php?accio=llistar');
            exit;
        } else {
            if ($error === null) {
                $error = "ID invàlid";
            }
            $joc = obtenirJocPerId($id);
            require __DIR__ . '/../views/editarJoc.php';
        }
    }
}

/**
 * Mostra la confirmació per eliminar un joc
 */
function mostrarConfirmacioEliminar() {
    $id = intval($_GET['id'] ?? 0);
    if ($id > 0) {
        $joc = obtenirJocPerId($id);
        if ($joc) {
            require __DIR__ . '/../views/eliminarJoc.php';
        } else {
            header('Location: index.php?accio=llistar');
            exit;
        }
    } else {
        header('Location: index.php?accio=llistar');
        exit;
    }
}

/**
 * Elimina un joc de la base de dades
 */
function esborrarJoc() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            eliminarJoc($id);
        }
    }
    header('Location: index.php?accio=llistar');
    exit;
}
?>
