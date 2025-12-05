<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Pokémon</title>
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
            border-bottom: 3px solid #4CAF50;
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
            border-color: #4CAF50; 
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
        .btn-success { 
            background: #4CAF50; 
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
    </style>
</head>
<body>
    <div class="container">
        <h1>➕ Add New Pokémon</h1>
        <p class="subtitle">Fill in the details to add a new Pokémon</p>
        
        <form action="<?php echo url('store'); ?>" method="POST">
            <div class="form-group">
                <label for="name">Pokémon Name:</label>
                <input type="text" id="name" name="name" required 
                       placeholder="Example: Pikachu, Charizard, Bulbasaur">
            </div>
            <div class="form-group">
                <label for="type">Pokémon Type:</label>
                <input type="text" id="type" name="type" required 
                       placeholder="Example: Electric, Fire, Grass">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-success">💾 Save Pokémon</button>
                <a href="<?php echo url(); ?>" class="btn btn-secondary">❌ Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>