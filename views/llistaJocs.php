<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Llista de Jocs</title>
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
            max-width: 1200px;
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
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 20px;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #45a049;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .actions {
            display: flex;
            gap: 10px;
        }
        .btn-edit {
            padding: 6px 12px;
            background-color: #2196F3;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        .btn-edit:hover {
            background-color: #0b7dda;
        }
        .btn-delete {
            padding: 6px 12px;
            background-color: #f44336;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        .btn-delete:hover {
            background-color: #da190b;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Gestió de Jocs</h1>
        <a href="index.php?accio=afegir" class="btn">+ Afegir Nou Joc</a>
        
        <?php if (empty($jocs)): ?>
            <div class="no-data">
                <p>No hi ha jocs a la base de dades. Afegeix el primer joc!</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Plataforma</th>
                        <th>Any</th>
                        <th>Gènere</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jocs as $joc): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($joc['id']); ?></td>
                            <td><?php echo htmlspecialchars($joc['nom']); ?></td>
                            <td><?php echo htmlspecialchars($joc['plataforma']); ?></td>
                            <td><?php echo htmlspecialchars($joc['any']); ?></td>
                            <td><?php echo htmlspecialchars($joc['genre']); ?></td>
                            <td class="actions">
                                <a href="index.php?accio=editar&id=<?php echo htmlspecialchars($joc['id']); ?>" class="btn-edit">Editar</a>
                                <a href="index.php?accio=eliminar&id=<?php echo htmlspecialchars($joc['id']); ?>" class="btn-delete">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
