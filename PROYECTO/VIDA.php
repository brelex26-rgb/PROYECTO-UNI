<!DOCTYPE html>
<html>
<head>
  <title>Formulario en una Tabla</title>
</head>
<body>

  <h2>Registro de Usuario</h2>
  
  <form action="/submit-form" method="post">
    <table>
      <tr>
        <td><label for="nombre">Nombre:</label></td>
        <td><input type="text" id="nombre" name="nombre" required></td>
      </tr>
      <tr>
        <td><label for="email">Email:</label></td>
        <td><input type="email" id="email" name="email" required></td>
      </tr>
      <tr>
        <td><label for="password">Contraseña:</label></td>
        <td><input type="password" id="password" name="password" required></td>
      </tr>
      <tr>
        <td colspan="2" style="text-align: center;">
          <button type="submit">Registrarse</button>
        </td>
      </tr>
    </table>
  </form>

</body>
</html>