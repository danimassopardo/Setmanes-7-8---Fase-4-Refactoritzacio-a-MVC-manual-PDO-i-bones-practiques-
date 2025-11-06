# Gestió de Jocs - Aplicació CRUD amb Patró MVC

## Descripció del Projecte

Aquesta és una aplicació web de gestió de videojocs que implementa un sistema CRUD (Crear, Llegir, Actualitzar, Eliminar) complet seguint el patró d'arquitectura **Model-Vista-Controlador (MVC)**. L'aplicació permet gestionar una col·lecció de jocs amb les seves característiques principals: nom, plataforma, any de llançament i gènere.

### Característiques Principals

- **Llistar Jocs**: Visualitza tots els jocs de la base de dades en una taula ordenada
- **Afegir Joc**: Formulari per introduir nous jocs a la col·lecció
- **Editar Joc**: Modifica les dades d'un joc existent
- **Eliminar Joc**: Esborra un joc de la base de dades amb confirmació prèvia
- **Interfície Responsiva**: Disseny adaptatiu per a diferents dispositius
- **Validació de Dades**: Validació tant client com servidor
- **Seguretat**: Ús de PDO amb consultes preparades per prevenir SQL Injection

## Estructura del Projecte MVC

```
projecte/
│
├── index.php                  # Front Controller (punt d'entrada únic)
│
├── config/
│   └── db.php                 # Configuració i connexió a la base de dades
│
├── models/
│   └── jocModel.php          # Model: Lògica de dades i operacions CRUD
│
├── controllers/
│   └── jocController.php     # Controlador: Lògica d'aplicació i enrutament
│
├── views/
│   ├── llistaJocs.php        # Vista: Taula de jocs
│   ├── afegirJoc.php         # Vista: Formulari d'afegir
│   ├── editarJoc.php         # Vista: Formulari d'editar
│   └── eliminarJoc.php       # Vista: Confirmació d'eliminació
│
├── database.sql              # Script SQL per crear la base de dades
└── README.md                 # Documentació del projecte
```

### Explicació dels Components MVC

#### 1. **Model** (`models/jocModel.php`)
El model conté tota la lògica relacionada amb les dades. Defineix les funcions per:
- Obtenir tots els jocs de la base de dades
- Obtenir un joc específic per ID
- Afegir un nou joc
- Actualitzar un joc existent
- Eliminar un joc

#### 2. **Vista** (`views/*.php`)
Les vistes són responsables de la presentació visual. Cada vista:
- Rep les dades del controlador
- Mostra la informació a l'usuari amb HTML i CSS
- No conté lògica de negoci, només presentació

#### 3. **Controlador** (`controllers/jocController.php`)
El controlador actua com a intermediari entre el model i la vista:
- Rep les peticions de l'usuari
- Invoca les funcions del model segons calgui
- Passa les dades a les vistes corresponents
- Gestiona la navegació i el flux de l'aplicació

#### 4. **Front Controller** (`index.php`)
Punt d'entrada únic de l'aplicació que:
- Rep totes les peticions
- Determina quina acció s'ha de realitzar
- Delega al controlador corresponent

## Configuració de la Base de Dades

### Requisits Previs

- **Servidor Web**: Apache, Nginx o similar amb suport PHP
- **PHP**: Versió 7.4 o superior
- **MySQL/MariaDB**: Versió 5.7 o superior
- **phpMyAdmin** (opcional però recomanat per a gestió visual)

### Passos per Configurar la Base de Dades

#### Opció 1: Utilitzant phpMyAdmin

1. **Accedir a phpMyAdmin**
   - Obre el navegador i ves a `http://localhost/phpmyadmin`
   - Inicia sessió amb el teu usuari i contrasenya de MySQL

2. **Crear la Base de Dades**
   - Fes clic a la pestanya "SQL" al menú superior
   - Copia i enganxa el contingut del fitxer `database.sql`
   - Fes clic al botó "Continuar" o "Execute"

3. **Verificar la Creació**
   - A la llista d'esquerres hauries de veure la base de dades `jocs_db`
   - Fes clic sobre ella i comprova que la taula `jocs` s'ha creat correctament
   - Hauries de veure 5 jocs d'exemple a la taula

#### Opció 2: Utilitzant la Línia de Comandes de MySQL

1. **Accedir a MySQL**
   ```bash
   mysql -u root -p
   ```

2. **Executar l'Script SQL**
   ```bash
   source /ruta/al/projecte/database.sql
   ```
   
   O alternativament:
   ```bash
   mysql -u root -p < database.sql
   ```

3. **Verificar la Creació**
   ```sql
   SHOW DATABASES;
   USE jocs_db;
   SHOW TABLES;
   SELECT * FROM jocs;
   ```

### Configurar les Credencials de la Base de Dades

Si les teves credencials de MySQL són diferents de les per defecte, edita el fitxer `config/db.php`:

```php
define('DB_HOST', 'localhost');    // Host de la base de dades
define('DB_NAME', 'jocs_db');      // Nom de la base de dades
define('DB_USER', 'root');         // Usuari de MySQL
define('DB_PASS', '');             // Contrasenya de MySQL
define('DB_CHARSET', 'utf8mb4');   // Codificació de caràcters
```

## Instal·lació i Execució

### 1. Clonar o Descarregar el Projecte

```bash
git clone <url-del-repositori>
cd <nom-del-projecte>
```

### 2. Configurar el Servidor Web

#### Utilitzant XAMPP/WAMP/MAMP

1. Copia la carpeta del projecte a la carpeta `htdocs` (XAMPP) o `www` (WAMP/MAMP)
2. Inicia Apache i MySQL des del panell de control
3. Accedeix a `http://localhost/<nom-carpeta-projecte>/`

#### Utilitzant el Servidor Integrat de PHP

```bash
cd /ruta/al/projecte
php -S localhost:8000
```

Després obre el navegador i ves a `http://localhost:8000`

### 3. Configurar la Base de Dades

Segueix els passos de la secció "Configuració de la Base de Dades" anterior.

### 4. Utilitzar l'Aplicació

1. **Pàgina Principal**: `http://localhost/<projecte>/index.php`
   - Mostra la llista de tots els jocs

2. **Afegir un Joc**: Fes clic al botó "Afegir Nou Joc"
   - Omple el formulari amb les dades del joc
   - Fes clic a "Afegir Joc"

3. **Editar un Joc**: A la llista de jocs, fes clic al botó "Editar"
   - Modifica les dades que vulguis
   - Fes clic a "Actualitzar Joc"

4. **Eliminar un Joc**: A la llista de jocs, fes clic al botó "Eliminar"
   - Confirma l'eliminació a la pàgina de confirmació
   - Fes clic a "Confirmar Eliminació"

## Estructura de la Base de Dades

### Taula: `jocs`

| Camp | Tipus | Descripció |
|------|-------|------------|
| id | INT (AUTO_INCREMENT) | Identificador únic del joc |
| nom | VARCHAR(255) | Nom del videojoc |
| plataforma | VARCHAR(100) | Plataforma on es juga (PC, PlayStation, Xbox, etc.) |
| any | INT | Any de llançament del joc |
| genre | VARCHAR(100) | Gènere del joc (Acció, Aventura, RPG, etc.) |
| created_at | TIMESTAMP | Data i hora de creació del registre |
| updated_at | TIMESTAMP | Data i hora de l'última actualització |

## Flux de Treball de l'Aplicació

### Exemple: Llistar Jocs

1. L'usuari accedeix a `index.php`
2. El Front Controller llegeix el paràmetre `accio` (per defecte: 'llistar')
3. El Front Controller crida `processarAccio('llistar')` al controlador
4. El controlador crida `llistarJocs()`
5. Aquesta funció invoca `obtenirTotsElsJocs()` del model
6. El model executa una consulta SQL i retorna els resultats
7. El controlador passa les dades a la vista `llistaJocs.php`
8. La vista mostra els jocs en format HTML

### Exemple: Afegir un Joc

1. L'usuari fa clic a "Afegir Nou Joc"
2. Es carrega `index.php?accio=afegir`
3. El controlador mostra el formulari (`afegirJoc.php`)
4. L'usuari omple el formulari i l'envia
5. El formulari es processa amb `index.php?accio=guardar`
6. El controlador valida les dades
7. Si són vàlides, crida `afegirJoc()` del model
8. El model insereix el registre a la base de dades
9. El controlador redirigeix a la llista de jocs

## Tecnologies Utilitzades

- **PHP** 7.4+: Llenguatge de programació del servidor
- **MySQL/MariaDB**: Sistema de gestió de bases de dades
- **PDO** (PHP Data Objects): Capa d'abstracció per accedir a la base de dades
- **HTML5**: Estructura de les pàgines web
- **CSS3**: Estils i disseny visual
- **Patró MVC**: Arquitectura de software

## Bones Pràctiques Implementades

1. **Separació de Responsabilitats**: Cada component (Model, Vista, Controlador) té una responsabilitat específica
2. **Consultes Preparades**: Utilització de PDO amb prepared statements per prevenir SQL Injection
3. **Validació de Dades**: Validació tant al client (HTML5) com al servidor (PHP)
4. **Escapament d'HTML**: Ús de `htmlspecialchars()` per prevenir XSS
5. **Gestió d'Errors**: Captura d'excepcions de PDO
6. **Codi Documentat**: Comentaris PHPDoc per a funcions i classes
7. **Noms Descriptius**: Variables i funcions amb noms clars i significatius

## Possibles Millores Futures

- Afegir paginació a la llista de jocs
- Implementar cerca i filtratge
- Afegir autenticació d'usuaris
- Carregar imatges dels jocs
- Utilitzar AJAX per a operacions sense recarregar la pàgina
- Implementar un sistema de validació més robust
- Afegir tests unitaris
- Crear una API RESTful

## Solució de Problemes

### Error de Connexió a la Base de Dades

**Problema**: "Error de connexió a la base de dades"

**Solució**:
- Verifica que MySQL estigui en execució
- Comprova les credencials a `config/db.php`
- Assegura't que la base de dades `jocs_db` existeix

### Pàgina en Blanc

**Problema**: No es mostra res quan accedeixo a l'aplicació

**Solució**:
- Activa la visualització d'errors PHP editant `php.ini`:
  ```php
  display_errors = On
  error_reporting = E_ALL
  ```
- Comprova els logs d'errors de PHP i Apache

### Els Estils CSS no es Carreguen

**Problema**: L'aplicació es mostra sense estils

**Solució**:
- Els estils estan integrats a cada vista (inline CSS)
- Verifica que els fitxers de vista es carreguin correctament

## Llicència

Aquest projecte és un material educatiu de lliure ús.

## Autor

Projecte desenvolupat com a material educatiu per l'aprenentatge del patró MVC amb PHP i PDO.