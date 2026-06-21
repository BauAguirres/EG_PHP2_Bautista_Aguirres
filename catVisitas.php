<?php
session_start();
?>


<html>
    <body>
    <?php echo "Has visitado " . $_SESSION["contador"] . " paginas";?>
    <br><br>
    <a href="cuenta.php">Otra pagina</a>
    </body>
</html>