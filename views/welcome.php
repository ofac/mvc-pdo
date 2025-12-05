<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pokémons List</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; padding: 20px; }
        .header { margin-bottom: 30px; }
        .btn { 
            display: inline-block; 
            padding: 10px 20px; 
            margin: 5px;
            text-decoration: none; 
            border-radius: 5px; 
            color: white;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }
        .btn-add { background: #4CAF50; }
        .btn-view { background: #2196F3; }
        .btn-edit { background: #ff9800; }
        .btn-delete { background: #f44336; }
        .btn:hover { opacity: 0.9; }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        th, td { 
            padding: 12px 15px; 
            text-align: left; 
            border-bottom: 1px solid #ddd;
        }
        th { 
            background-color: #4CAF50; 
            color: white; 
            font-weight: bold;
        }
        tr:hover { background-color: #f5f5f5; }
        .actions { white-space: nowrap; }
        .empty { 
            text-align: center; 
            padding: 40px; 
            color: #666;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>✨ Pokémons Collection</h1>
        <p>Manage your Pokémon database</p>
    </div>
    
    <a href="<?php echo url('add'); ?>" class="btn btn-add">➕ Add New Pokémon</a>
    
    <?php if (!empty($pokemons)): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Type</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pokemons as $pokemon): ?>
            <tr>
                <td>#<?= htmlspecialchars($pokemon['id']) ?></td>
                <td><strong><?= htmlspecialchars($pokemon['name']) ?></strong></td>
                <td>
                    <span style="
                        background: #e0e0e0; 
                        padding: 4px 12px; 
                        border-radius: 20px;
                        font-size: 14px;
                    ">
                        <?= htmlspecialchars($pokemon['type']) ?>
                    </span>
                </td>
                <td class="actions">
                    <a href="<?php echo url('show/' . $pokemon['id']); ?>" 
                       class="btn btn-view">👁️ View</a>
                    <a href="<?php echo url('edit/' . $pokemon['id']); ?>" 
                       class="btn btn-edit">✏️ Edit</a>
                    <a href="<?php echo url('delete/' . $pokemon['id']); ?>" 
                       class="btn btn-delete"
                       onclick="return confirm('Delete <?= htmlspecialchars($pokemon['name']) ?>?')">🗑️ Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <div class="empty">
            <p>📭 No Pokémon found in the database.</p>
            <p>Click "Add New Pokémon" to start!</p>
        </div>
    <?php endif; ?>
</body>
</html>