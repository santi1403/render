<?php
// Lógica de negocio para IMC y Calorías
$imc = null;
$clasificacion = "";
$calorias_basales = null;

$peso = "";
$altura = "";
$edad = "";
$genero = "masculino";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $peso = floatval($_POST['peso']);
    $altura = floatval($_POST['altura']) / 100; // Convertimos cm a metros
    $edad = intval($_POST['edad']);
    $genero = $_POST['genero'];

    // 1. Cálculo de IMC
    if ($altura > 0) {
        $imc = $peso / ($altura * $altura);
        
        if ($imc < 18.5) { $clasificacion = "Bajo peso"; }
        elseif ($imc < 25) { $clasificacion = "Peso normal"; }
        elseif ($imc < 30) { $clasificacion = "Sobrepeso"; }
        else { $clasificacion = "Obesidad"; }
    }

    // 2. Cálculo de Calorías Basales (Harris-Benedict)
    if ($genero == "masculino") {
        $calorias_basales = 88.362 + (13.397 * $peso) + (4.799 * ($_POST['altura'])) - (5.677 * $edad);
    } else {
        $calorias_basales = 447.593 + (9.247 * $peso) + (3.098 * ($_POST['altura'])) - (4.330 * $edad);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>FitLife - Calculadora de Salud</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0fdf4; color: #1e293b; margin: 0; padding: 20px; }
        nav { background: #16a34a; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
        nav a { color: white; text-decoration: none; font-weight: bold; margin: 0 15px; font-size: 16px; }
        nav a:hover { text-decoration: underline; }
        .container { background: white; padding: 30px; border-radius: 12px; max-width: 600px; margin: 0 auto; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        h1 { color: #16a34a; margin-top: 0; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        button { background: #16a34a; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background 0.2s; }
        button:hover { background: #15803d; }
        .results { background: #dcfce7; padding: 20px; border-radius: 8px; margin-top: 20px; border: 1px solid #bbf7d0; }
        .metric { font-size: 24px; font-weight: bold; color: #16a34a; }
    </style>
</head>
<body>

    <nav>
        <a href="index.php">⚖️ IMC y Metabolismo</a>
        <a href="macros.php">🥑 Distribución de Macros</a>
    </nav>

    <div class="container">
        <h1>Evaluador de Composición Corporal</h1>
        <p style="text-align: center; color: #64748b;">Calcula tu estado actual y la energía mínima que consume tu cuerpo al día.</p>
        
        <form method="POST" action="index.php">
            <div class="form-group">
                <label for="genero">Género:</label>
                <select id="genero" name="genero">
                    <option value="masculino" <?php if($genero=='masculino') echo 'selected'; ?>>Masculino</option>
                    <option value="femenino" <?php if($genero=='femenino') echo 'selected'; ?>>Femenino</option>
                </select>
            </div>
            <div class="form-group">
                <label for="peso">Peso (en kg):</label>
                <input type="number" step="any" id="peso" name="peso" value="<?php echo htmlspecialchars($peso); ?>" placeholder="Ej: 75" required>
            </div>
            <div class="form-group">
                <label for="altura">Estatura (en cm):</label>
                <input type="number" id="altura" name="altura" value="<?php echo htmlspecialchars($_POST['altura'] ?? ''); ?>" placeholder="Ej: 175" required>
            </div>
            <div class="form-group">
                <label for="edad">Edad (en años):</label>
                <input type="number" id="edad" name="edad" value="<?php echo htmlspecialchars($edad); ?>" placeholder="Ej: 25" required>
            </div>
            <button type="submit">Calcular Diagnóstico</button>
        </form>

        <?php if ($imc !== null): ?>
            <div class="results">
                <h3>Resultados de tu Evaluación:</h3>
                <p>Tu Índice de Masa Corporal (IMC) es: <span class="metric"><?php echo number_format($imc, 1); ?></span></p>
                <p>Clasificación: <strong><?php echo $clasificacion; ?></strong></p>
                <hr style="border: 0; border-top: 1px solid #bbf7d0; margin: 15px 0;">
                <p>Tu Metabolismo Basal (Calorías en reposo) es de: <span class="metric"><?php echo number_format($calorias_basales, 0); ?> kcal</span> al día.</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>