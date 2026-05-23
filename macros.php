<?php
// Lógica de negocio para distribución de Macronutrientes
$proteinas = null;
$carbohidratos = null;
$grasas = null;

$calorias_totales = "";
$objetivo = "mantener";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $calorias_totales = floatval($_POST['calorias_totales']);
    $objetivo = $_POST['objetivo'];

    // Porcentajes según el objetivo fitness seleccionado
    // 1g Proteína = 4 kcal, 1g Carbohidrato = 4 kcal, 1g Grasa = 9 kcal
    switch ($objetivo) {
        case 'perder': // 40% Prot, 30% Carb, 30% Grasa
            $proteinas = ($calorias_totales * 0.40) / 4;
            $carbohidratos = ($calorias_totales * 0.30) / 4;
            $grasas = ($calorias_totales * 0.30) / 9;
            break;
        case 'mantener': // 30% Prot, 45% Carb, 25% Grasa
            $proteinas = ($calorias_totales * 0.30) / 4;
            $carbohidratos = ($calorias_totales * 0.45) / 4;
            $grasas = ($calorias_totales * 0.25) / 9;
            break;
        case 'ganar': // 25% Prot, 55% Carb, 20% Grasa
            $proteinas = ($calorias_totales * 0.25) / 4;
            $carbohidratos = ($calorias_totales * 0.55) / 4;
            $grasas = ($calorias_totales * 0.20) / 9;
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>FitLife - Planificador de Macros</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0fdf4; color: #1e293b; margin: 0; padding: 20px; }
        nav { background: #0284c7; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
        nav a { color: white; text-decoration: none; font-weight: bold; margin: 0 15px; font-size: 16px; }
        nav a:hover { text-decoration: underline; }
        .container { background: white; padding: 30px; border-radius: 12px; max-width: 600px; margin: 0 auto; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        h1 { color: #0284c7; margin-top: 0; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        button { background: #0284c7; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background 0.2s; }
        button:hover { background: #0369a1; }
        .results { background: #e0f2fe; padding: 20px; border-radius: 8px; margin-top: 20px; border: 1px solid #bae6fd; }
        .macro-item { font-size: 18px; margin: 10px 0; }
        .gramos { font-weight: bold; color: #0284c7; }
    </style>
</head>
<body>

    <nav>
        <a href="index.php">⚖️ IMC y Metabolismo</a>
        <a href="macros.php">🥑 Distribución de Macros</a>
    </nav>

    <div class="container">
        <h1>Calculadora de Macronutrientes</h1>
        <p style="text-align: center; color: #64748b;">Divide tus calorías diarias de acuerdo a tu meta deportiva específica.</p>
        
        <form method="POST" action="macros.php">
            <div class="form-group">
                <label for="calorias_totales">Calorías Diarias Objetivo:</label>
                <input type="number" id="calorias_totales" name="calorias_totales" value="<?php echo htmlspecialchars($calorias_totales); ?>" placeholder="Ej: 2000" required>
            </div>
            <div class="form-group">
                <label for="objetivo">Tu Meta Actual:</label>
                <select id="objetivo" name="objetivo">
                    <option value="perder" <?php if($objetivo=='perder') echo 'selected'; ?>>Perder Grasa (Definición)</option>
                    <option value="mantener" <?php if($objetivo=='mantener') echo 'selected'; ?>>Mantener Peso (Recomposición)</option>
                    <option value="ganar" <?php if($objetivo=='ganar') echo 'selected'; ?>>Ganar Músculo (Volumen)</option>
                </select>
            </div>
            <button type="submit">Distribuir Macronutrientes</button>
        </form>

        <?php if ($proteinas !== null): ?>
            <div class="results">
                <h3>Tu Plan de Macronutrientes Diarios:</h3>
                <p class="macro-item">🍗 <strong>Proteínas:</strong> <span class="gramos"><?php echo number_format($proteinas, 1); ?> g</span></p>
                <p class="macro-item">🍞 <strong>Carbohidratos:</strong> <span class="gramos"><?php echo number_format($carbohidratos, 1); ?> g</span></p>
                <p class="macro-item">🥑 <strong>Grasas:</strong> <span class="gramos"><?php echo number_format($grasas, 1); ?> g</span></p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>