<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Joc</title>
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
            color: #d32f2f;
            margin-bottom: 20px;
        }
        .warning {
            background-color: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #ffc107;
        }
        .joc-info {
            background-color: #f5f5f5;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .joc-info p {
            margin: 8px 0;
        }
        .joc-info strong {
            color: #333;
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
        .btn-confirm {
            background-color: #f44336;
            color: white;
        }
        .btn-confirm:hover {
            background-color: #da190b;
        }
        .btn-cancel {
            background-color: #757575;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-cancel:hover {
            background-color: #616161;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Eliminar Joc</h1>
        
        <div class="warning">
            <strong>⚠️ Atenció!</strong> Estàs a punt d'eliminar aquest joc de manera permanent. Aquesta acció no es pot desfer.
        </div>
        
        <div class="joc-info">
            <p><strong>ID:</strong> <?php echo htmlspecialchars($joc['id']); ?></p>
            <p><strong>Nom:</strong> <?php echo htmlspecialchars($joc['nom']); ?></p>
            <p><strong>Plataforma:</strong> <?php echo htmlspecialchars($joc['plataforma']); ?></p>
            <p><strong>Any:</strong> <?php echo htmlspecialchars($joc['any']); ?></p>
            <p><strong>Gènere:</strong> <?php echo htmlspecialchars($joc['genre']); ?></p>
        </div>
        
        <form method="POST" action="index.php?accio=esborrar">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($joc['id']); ?>">
            
            <div class="btn-container">
                <button type="submit" class="btn btn-confirm">Confirmar Eliminació</button>
                <a href="index.php?accio=llistar" class="btn btn-cancel">Cancel·lar</a>
            </div>
        </form>
    </div>
</body>
</html>
