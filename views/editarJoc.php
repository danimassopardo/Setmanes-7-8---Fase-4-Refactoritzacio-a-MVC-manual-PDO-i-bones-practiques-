<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Joc</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #2196F3;
        }
        .btn-container {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .btn-submit {
            background-color: #2196F3;
            color: white;
        }
        .btn-submit:hover {
            background-color: #0b7dda;
        }
        .btn-cancel {
            background-color: #f44336;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-cancel:hover {
            background-color: #da190b;
        }
        .error {
            background-color: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Editar Joc</h1>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="index.php?accio=actualitzar">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($joc['id']); ?>">
            
            <div class="form-group">
                <label for="nom">Nom del Joc:</label>
                <input type="text" id="nom" name="nom" required value="<?php echo htmlspecialchars($joc['nom']); ?>">
            </div>
            
            <div class="form-group">
                <label for="plataforma">Plataforma:</label>
                <input type="text" id="plataforma" name="plataforma" required value="<?php echo htmlspecialchars($joc['plataforma']); ?>">
            </div>
            
            <div class="form-group">
                <label for="any">Any de Llançament:</label>
                <input type="number" id="any" name="any" required min="1950" max="2100" value="<?php echo htmlspecialchars($joc['any']); ?>">
            </div>
            
            <div class="form-group">
                <label for="genre">Gènere:</label>
                <input type="text" id="genre" name="genre" required value="<?php echo htmlspecialchars($joc['genre']); ?>">
            </div>
            
            <div class="btn-container">
                <button type="submit" class="btn btn-submit">Actualitzar Joc</button>
                <a href="index.php?accio=llistar" class="btn btn-cancel">Cancel·lar</a>
            </div>
        </form>
    </div>
</body>
</html>
