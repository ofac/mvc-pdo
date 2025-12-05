<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Pokémon</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            background: #f5f5f5;
            padding: 20px;
        }
        .container { 
            max-width: 500px; 
            margin: 40px auto; 
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h1 { 
            color: #333; 
            margin-bottom: 10px;
            border-bottom: 3px solid #ff9800;
            padding-bottom: 10px;
        }
        .subtitle { 
            color: #666; 
            margin-bottom: 25px;
        }
        .form-group { 
            margin-bottom: 20px; 
        }
        label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: bold;
            color: #555;
        }
        input { 
            width: 100%; 
            padding: 12px; 
            border: 2px solid #ddd; 
            border-radius: 5px;
            font-size: 16px;
        }
        input:focus { 
            border-color: #ff9800; 
            outline: none;
        }
        .btn { 
            padding: 12px 25px; 
            border: none; 
            cursor: pointer; 
            text-decoration: none;
            display: inline-block;
            font-weight: bold;
            border-radius: 5px;
            margin-right: 10px;
        }
        .btn-primary { 
            background: #ff9800; 
            color: white; 
        }
        .btn-secondary { 
            background: #757575; 
            color: white; 
        }
        .btn:hover { 
            opacity: 0.9; 
            transform: translateY(-1px);
        }
        .form-actions { 
            margin-top: 30px; 
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .error { 
            background: #ffebee; 
            color: #c62828; 
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ Edit Pokémon</h1>
        <p class="subtitle">Update Pokémon information</p>
        
        <?php if ($pokemon): ?>
        <form action="<?php echo url('update'); ?>" method="POST">
            <input type="hidden" name="id" value="<?= $pokemon['id'] ?>">
            
            <div class="form-group">
                <label for="name">Pokémon Name:</label>
                <input type="text" id="name" name="name" 
                       value="<?= htmlspecialchars($pokemon['name']) ?>" required>
            </div>
            <div class="form-group">
                <label for="type">Pokémon Type:</label>
                <input type="text" id="type" name="type" 
                       value="<?= htmlspecialchars($pokemon['type']) ?>" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">📝 Update Pokémon</button>
                <a href="<?php echo url(); ?>" class="btn btn-secondary">❌ Cancel</a>
            </div>
        </form>
        <?php else: ?>
            <div class="error">
                <p>❌ Pokémon not found</p>
            </div>
            <div class="form-actions">
                <a href="<?php echo url(); ?>" class="btn btn-secondary">⬅️ Back to List</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>