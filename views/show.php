<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pokémon Details</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container { 
            max-width: 500px; 
            margin: 40px auto; 
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        h1 { 
            color: #333; 
            margin-bottom: 20px;
            text-align: center;
            position: relative;
        }
        h1:after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: #667eea;
            margin: 10px auto;
            border-radius: 2px;
        }
        .card { 
            padding: 30px; 
            border: 2px solid #e0e0e0; 
            border-radius: 10px; 
            margin: 30px 0;
            background: #f9f9f9;
        }
        .info { 
            margin: 20px 0; 
            padding: 15px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .label { 
            font-weight: bold; 
            color: #667eea;
            display: block;
            font-size: 14px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .value {
            font-size: 20px;
            color: #333;
        }
        .btn { 
            display: block;
            text-align: center;
            padding: 12px 25px; 
            background: #667eea; 
            color: white; 
            text-decoration: none; 
            border-radius: 8px; 
            font-weight: bold;
            margin-top: 30px;
            transition: all 0.3s;
        }
        .btn:hover { 
            background: #5a67d8; 
            transform: translateY(-2px);
        }
        .error { 
            background: #ffebee; 
            color: #c62828; 
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>👁️ Pokémon Details</h1>
        
        <?php if ($pokemon): ?>
        <div class="card">
            <div class="info">
                <span class="label">ID Number</span>
                <span class="value">#<?= htmlspecialchars($pokemon['id']) ?></span>
            </div>
            <div class="info">
                <span class="label">Pokémon Name</span>
                <span class="value"><?= htmlspecialchars($pokemon['name']) ?></span>
            </div>
            <div class="info">
                <span class="label">Primary Type</span>
                <span class="value">
                    <span style="
                        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                        color: white;
                        padding: 5px 15px;
                        border-radius: 20px;
                        font-size: 16px;
                    ">
                        <?= htmlspecialchars($pokemon['type']) ?>
                    </span>
                </span>
            </div>
        </div>
        <?php else: ?>
            <div class="error">
                <p>❌ Pokémon not found in the database</p>
            </div>
        <?php endif; ?>
        
        <a href="<?php echo url(); ?>" class="btn">⬅️ Back to Pokémon List</a>
    </div>
</body>
</html>