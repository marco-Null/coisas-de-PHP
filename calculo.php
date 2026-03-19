<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcular</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <?php 
        $peso = $_POST['peso'];
        $altura = $_POST['altura'];
        $imc = $peso / pow ($altura, 2);

        echo "Resultado";
    
        if ($imc < 18.5) {
            echo "<input type = 'text' class = 'form-control col-2 mx-auto' value =". $imc . ">";
            echo "<h2> Magro </h2>";
        }

        else if ($imc >= 19 && $imc < 24) {
            echo "<input type = 'text' class = 'form-control col-2 mx-auto' value =". $imc . ">";
            echo "<h2> Saudavel </h2>";
        }

        else if ($imc >= 25 && $imc < 30) {
            echo "<input type = 'text' class = 'form-control col-2 mx-auto' value =". $imc . ">";
            echo "<h2> Gordo </h2>";
        }
    
    ?>
</body>
</html>