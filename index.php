<?php
// Configuración de la conexión
$host = "contmysql";      // nombre del contenedor MySQL en la misma red
$db   = "prueba";         // base de datos que creaste
$user = "root";           // usuario
$pass = "root";           // contraseña

// Crear conexión
$conn = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Consulta a la tabla usuarios
$sql = "SELECT * FROM usuarios";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Home Page</title>
</head>
<body>
    <h1>Lista de usuarios</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>". $row["id"] ."</td>";
                echo "<td>". $row["nombre"] ."</td>";
                echo "<td>". $row["email"] ."</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No hay usuarios</td></tr>";
        }
        ?>
    </table>
</body>
</html>
<?php
$conn->close();
?>
