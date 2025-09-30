<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BootCamp - Semana 1</title>
    <style>
        * {
            font-family: sans-serif;
        }
    </style>
</head>
<body>
    <!--Dia 1-->
    <h2>Dia 1: Hola Mundo</h2>
    <?php
        echo "Empezando con bootcamp";
    ?>
    <br><hr>
    <!--Dia 2-->
    <h2>Dia 2: Variables</h2>
    <?php
        //Declarar variables
        $nombre = "Antonio";
        $edad = 24;
        $dinero = 346.76;
        $MayorDeEdad = true;
        //Constantes
        define("Euler", 2.7128);

        echo "Nombre: " . $nombre . "<br>";
        echo "Edad: " . $edad . "<br>";
        echo "Dinero en la cuenta: " . $dinero . "<br>";
        echo "¿Es mayor de edad? " . $MayorDeEdad . "<br>";
        echo "Numero de Euler: " . Euler . "<br>";
    ?>
    <br><hr>
    <!--Dia 3-->
    <h2>Dia 3: Calculos</h2>
    <?php
        //Calcular el area de un triangulo
        $base = 10;
        $altura = 8;
        $area;
        //Calcular el area
        $area = ($base * $altura)/2;
        echo "<h3>Datos:</h3>";
        echo "Base: " . $base . "<br>" . "Altura: " . $altura . "<br>";
        echo "El area del triangulo es de: " . $area . "<br>";
    ?>
    <br><hr>
    <!--Dia 4-->
    <h2>Dia 4: Condicionales</h2>
    <?php
        //Promedio < 5 REPROBATORIA
        $promedio_Bea = 8;
        $promedio_Cris = 5;

        echo "Alumno: Beatriz <br>";
        echo "Promedio: " . $promedio_Bea . "<br>";
        if ($promedio_Bea > 5) {
            echo "Aprobado <br><br>";
        } else {
            echo "Reprobado <br><br>";
        }

        echo "Alumno: Beatriz <br>";
        echo "Promedio: " . $promedio_Cris . "<br>";
        if ($promedio_Cris > 5) {
            echo "Aprobado <br><br>";
        } else {
            echo "Reprobado <br><br>";
        }
    ?>
    <br><hr>
    <h2>Dia 5: Bucles</h2>
    <?php
        for ($i = 1; $i <= 10; $i++) {
            echo $i . " ";
        }
    ?>
    <br><hr>
    <h2>Dia 6: Funciones</h2>
    <?php
        //Pedir nombre del material, mostrar el precio por cada uno y total
        function Material($cantidad, $precio) {
            echo "Material: " . $cantidad . "<br>";
            echo "Precio c/u $" . $precio . "<br>";
            $total = $cantidad * $precio;
            echo "Total: $" . $total . "<br><br>";
        }

        Material(7, 20);
        Material(23, 20);
    ?>
    <br><hr>
    <!--Dia 7-->
    <h2>Dia 7: Calculadora</h2>

    <form method="post">
        <label for="a">Número 1:</label>
        <input type="number" step="any" name="a" id="a" required>
        <br><br>

        <label for="b">Número 2:</label>
        <input type="number" step="any" name="b" id="b" required>
        <br><br>

        <label for="operacion">Operación:</label>
        <select name="operacion" id="operacion" required>
            <option value="suma">Suma (+)</option>
            <option value="resta">Resta (-)</option>
            <option value="multiplicacion">Multiplicación (×)</option>
            <option value="division">División (÷)</option>
        </select>
        <br><br>

        <input type="submit" value="Calcular">
    </form>

    <br>

    <?php
        function calcular($a, $b, $operacion) {
            switch ($operacion) {
                case "suma":
                    return $a + $b;
                case "resta":
                    return $a - $b;
                case "multiplicacion":
                    return $a * $b;
                case "division":
                    return ($b != 0) ? $a / $b : "Error: división por cero";
                default:
                    return "Operación no válida";
            }
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $a = isset($_POST["a"]) ? (float) $_POST["a"] : 0.0;
            $b = isset($_POST["b"]) ? (float) $_POST["b"] : 0.0;
            $operacion = isset($_POST["operacion"]) ? $_POST["operacion"] : "";

            $resultado = calcular($a, $b, $operacion);

            echo "<h3>Resultado: " . htmlspecialchars((string)$resultado, ENT_QUOTES, "UTF-8") . "</h3>";
        }
    ?>

</body>
</html>