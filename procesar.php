<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado de Compra</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <div class="content">
    <section class="seccion">
      <h2>Resumen de la Compra</h2>
      <?php
        $cedula = $_POST['cedula'];
        $nombre = $_POST['nombre'];
        $fecha = $_POST['fecha'];

        $producto1 = (float)$_POST['producto1'];
        $producto2 = (float)$_POST['producto2'];
        $producto3 = (float)$_POST['producto3'];

        $cantidad1 = (int)$_POST['cantidad1'];
        $cantidad2 = (int)$_POST['cantidad2'];
        $cantidad3 = (int)$_POST['cantidad3'];

        $total = ($producto1 * $cantidad1) + ($producto2 * $cantidad2) + ($producto3 * $cantidad3);

        echo "<div class='resultado'>";
        echo "<p><strong>Cédula:</strong> $cedula</p>";
        echo "<p><strong>Nombre:</strong> $nombre</p>";
        echo "<p><strong>Fecha de compra:</strong> $fecha</p>";
        echo "<hr>";
        echo "<h3>Total a pagar: $" . number_format($total, 2) . "</h3>";
        echo "</div>";
      ?>
      <div class="botones">
        <a href="index.html"><button>Volver a la tienda</button></a>
      </div>
    </section>
  </div>

  <footer>
    <p>Tu Tienda de Confianza ©2025 Erick Cajas – 0998932155 – emcajas1@espe.edu.ec</p>
  </footer>
</body>
</html>
