<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Measurement App</title>
</head>

<body>
    <h1>Measurement Converter Application</h1>
    <form method="POST">
        <label>Enter a value:</label>
        <input type="number" step="any" name="value" required>

        <label>Choose a conversion:</label>
        <select name="conversion">
            <option value="c_to_f">Celsius to Fahrenheit</option>
            <option value="c_to_k">Celsius to Kelvin</option>
            <option value="kmh_to_ms">km/h to m/s</option>
            <option value="kmh_to_knots">km/h to knots</option>
            <option value="kg_to_g">Kilograms to Grams</option>
            <option value="g_to_kg">Grams to Kilograms</option>
        </select>

        <button type="submit">Convert</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $value = $_POST["value"];
        $conversion = $_POST["conversion"];
        $result = "";

        switch ($conversion) {
            case "c_to_f":
                $result = ($value * 9 / 5) + 32;
                echo "<p>$value °C = $result °F</p>";
                break;
            case "c_to_k":
                $result = $value + 273.15;
                echo "<p>$value °C = $result K</p>";
                break;
            case "kmh_to_ms":
                $result = $value * (1000 / 3600);
                echo "<p>$value km/h = $result m/s</p>";
                break;
            case "kmh_to_knots":
                $result = $value * 0.539957;
                echo "<p>$value km/h = $result knots</p>";
                break;
            case "kg_to_g":
                $result = $value * 1000;
                echo "<p>$value kg = $result g</p>";
                break;
            case "g_to_kg":
                $result = $value / 1000;
                echo "<p>$value g = $result kg</p>";
                break;
        }
    }
    ?>
</body>

</html>