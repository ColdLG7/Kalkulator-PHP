<?php
// 1. Uruchamiamy sesję, aby przechować wynik między przeładowaniami
session_start();

if (isset($_POST['submit'])) {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operator = $_POST['operator'];

    if (is_numeric($num1) && is_numeric($num2)) {
        switch ($operator) {
            case "+": $res = "sam sobie oblicz"; break;
            case "-": $res = "odejmij sobie od ust"; break;
            case "*": $res = "nie umiem mnożyć"; break;
            case "/": $res = "zaraz cie zdziele"; break;
            default: $res = "Nieznane działanie";
        }
        
        // 2. Zapisujemy wynik do sesji
        $_SESSION['kalkulator_wynik'] = $res;
    }

    // 3. KLUCZOWY MOMENT: Przekierowanie na tę samą stronę (czyści dane POST)
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator PHP</title>
</head>
<body>

<h2>Kalkulator PHP</h2>
    
    <form method="post" action="">
        <input type="number" name="num1" step="any" placeholder="Liczba 1" required>
        
        <select name="operator">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select>
        
        <input type="number" name="num2" step="any" placeholder="Liczba 2" required>
        
        <input type="submit" name="submit" value="Oblicz">
    </form>

<?php
    // 4. Wyświetlamy wynik tylko jeśli istnieje w sesji
    if (isset($_SESSION['kalkulator_wynik'])) {
        echo "<h3>Wynik: " . $_SESSION['kalkulator_wynik'] . "</h3>";
        
        // 5. RESET: Usuwamy wynik z sesji, żeby po F5 już go nie było
        unset($_SESSION['kalkulator_wynik']);
    }
?>
    
</body>
</html>