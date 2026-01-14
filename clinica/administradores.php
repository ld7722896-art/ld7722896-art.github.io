<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Administradores</title>

<style>
body {
  background: #e8f0ff;
  font-family: 'Segoe UI', sans-serif;
  text-align: center;
}

h2{ margin-top:20px; }

form {
  background: #ffffff;
  width: 400px;
  margin: 30px auto;
  padding: 20px;
  border-radius: 15px;
  box-shadow: 0 0 15px rgba(0,0,0,0.1);
}

input, select {
  width: 90%;
  padding: 10px;
  margin: 8px 0;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 15px;
}

input[type="submit"]{
  background:#007BFF;
  color:white;
  border:none;
  cursor:pointer;
}

input[type="submit"]:hover{
  background:#0056cc;
}

table {
  width: 90%;
  border-collapse: collapse;
  margin: 25px auto;
  box-shadow: 0 0 10px rgba(0,0,0,0.15);
}

th {
  background:#007BFF;
  color:white;
  padding:12px;
}

td {
  padding:10px;
  border-bottom:1px solid #ddd;
}

tr:nth-child(even){ background:#f2f6ff; }

a{
  text-decoration:none;
  color:#007BFF;
  font-weight:bold;
}
</style>
</head>
<body>

<?php
include("conexion.php");

/* ===== VARIABLES ===== */
$id = "";
$u = "";
$c = "";
$n = "";
$na = "";

/* ===== GUARDAR ===== */
if(isset($_POST['guardar'])){
    mysqli_query($conexion,"INSERT INTO administradores 
    (Usuario, Contrasena, Nombre_Completo, Nivel_Acceso)
    VALUES ('$_POST[Usuario]','$_POST[Contrasena]','$_POST[Nombre_Completo]','$_POST[Nivel_Acceso]')");

    echo "<script>alert('Administrador registrado');location.href='administradores.php';</script>";
}

/* ===== ELIMINAR ===== */
if(isset($_GET['eliminar'])){
    mysqli_query($conexion,"DELETE FROM administradores WHERE ID_Admin=$_GET[eliminar]");
    echo "<script>location.href='administradores.php';</script>";
}

/* ===== MODIFICAR (CARGAR DATOS) ===== */
if(isset($_GET['editar'])){
    $res = mysqli_query($conexion,"SELECT * FROM administradores WHERE ID_Admin=$_GET[editar]");
    $row = mysqli_fetch_assoc($res);

    $id = $row['ID_Admin'];
    $u = $row['Usuario'];
    $c = $row['Contrasena'];
    $n = $row['Nombre_Completo'];
    $na = $row['Nivel_Acceso'];
}

/* ===== ACTUALIZAR ===== */
if(isset($_POST['actualizar'])){
    mysqli_query($conexion,"UPDATE administradores SET
        Usuario='$_POST[Usuario]',
        Contrasena='$_POST[Contrasena]',
        Nombre_Completo='$_POST[Nombre_Completo]',
        Nivel_Acceso='$_POST[Nivel_Acceso]'
        WHERE ID_Admin=$_POST[id]");

    echo "<script>alert('Administrador actualizado');location.href='administradores.php';</script>";
}
?>

<h2>Registro de Administradores</h2>

<form method="post">
<input type="hidden" name="id" value="<?php echo $id; ?>">

Usuario:
<input type="text" name="Usuario" value="<?php echo $u; ?>" required>

Contraseña:
<input type="password" name="Contrasena" value="<?php echo $c; ?>" required>

Nombre Completo:
<input type="text" name="Nombre_Completo" value="<?php echo $n; ?>" required>

Nivel de Acceso:
<select name="Nivel_Acceso">
  <option <?php if($na=="Básico") echo "selected"; ?>>Básico</option>
  <option <?php if($na=="Medio") echo "selected"; ?>>Medio</option>
  <option <?php if($na=="Avanzado") echo "selected"; ?>>Avanzado</option>
</select>

<?php if($id==""){ ?>
  <input type="submit" name="guardar" value="Guardar">
<?php } else { ?>
  <input type="submit" name="actualizar" value="Actualizar">
<?php } ?>
</form>

<table>
<tr>
  <th>ID</th>
  <th>Usuario</th>
  <th>Nombre</th>
  <th>Nivel</th>
  <th>Modificar</th>
  <th>Eliminar</th>
</tr>

<?php
$cons = mysqli_query($conexion,"SELECT * FROM administradores");
while($f = mysqli_fetch_assoc($cons)){
echo "<tr>
<td>$f[ID_Admin]</td>
<td>$f[Usuario]</td>
<td>$f[Nombre_Completo]</td>
<td>$f[Nivel_Acceso]</td>
<td><a href='administradores.php?editar=$f[ID_Admin]'>Modificar</a></td>
<td><a href='administradores.php?eliminar=$f[ID_Admin]' onclick=\"return confirm('¿Eliminar administrador?')\">Eliminar</a></td>
</tr>";
}
?>
</table>
<a href="jovenes.php" class="regresar">IR A JOVENES</a>
<a href="usuario.html" class="regresar">volver a usuario y contraseña</a>
</body>
</html>
