<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Login Cine</title>
</head>
<body>
  <form id="loginForm" method="POST">
    <label>Usuario:</label>
    <input type="text" name="username" required><br>
    <label>Contraseña:</label>
    <input type="password" name="password" required><br>
    <button type="submit">Ingresar</button>
  </form>

  <script>
    document.getElementById("loginForm").addEventListener("submit", async function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      try {
        const response = await fetch("../auth/login.php", {
          method: "POST",
          body: formData
        });
        const result = await response.json();
        if (result.success) {
          alert("Login exitoso como " + result.role);
          if(result.role === "admin"){
            window.location.href = "../public/dashboard.php";
          } else {
            if(result.role === "empleado"){
            window.location.href = "../public/dashboard_empleado.php";
          }else{
             window.location.href = "../public/dashboard_totem.php";
          }}
        } else {
          alert(result.error);
        }
      } catch (err) {
        alert("Error: " + err.message);
      }
    });
  </script>
</body>
</html>
