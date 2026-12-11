<?php

// Punto de entrada del login. Carga el bootstrap del proyecto.
// init.php define BASE_URL, inicia la sesión y carga las clases.
require_once __DIR__ . '/config/init.php';

// Copia el valor de BASE_URL (definido en config/init.php) a una variable
// local para usarla dentro del HTML y del JavaScript de esta página.
// Puede ser '' (raíz del servidor) o '/sporta' (subcarpeta).
$BASE = BASE_URL;

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Sporta - Iniciar Sesión</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Hojas de estilo. Se antepone BASE_URL para que funcione en cualquier ruta -->
  <link rel="stylesheet" href="<?= $BASE ?>/recursos/css/global.css">
  <link rel="stylesheet" href="<?= $BASE ?>/recursos/css/componentes.css">
  <link rel="stylesheet" href="<?= $BASE ?>/recursos/css/layout-login.css">
</head>
<body>

  <div class="screen">

    <!-- Fondo animado: 4 slides de imagen que rotan -->
    <div class="background">
      <div class="background-slide" style="background-image: url('<?= $BASE ?>/recursos/img/fondo1.jpg')"></div>
      <div class="background-slide" style="background-image: url('<?= $BASE ?>/recursos/img/fondo2.jpg')"></div>
      <div class="background-slide" style="background-image: url('<?= $BASE ?>/recursos/img/fondo3.jpg')"></div>
      <div class="background-slide" style="background-image: url('<?= $BASE ?>/recursos/img/fondo1.jpg')"></div>
    </div>

    <!-- Logo centrado arriba del formulario -->
    <div class="logo-wrapper">
      <img src="<?= $BASE ?>/recursos/img/logo.png" alt="Sporta Logo" class="logo">
    </div>

    <!-- Tarjeta de login con formulario y botón de recuperación -->
    <div class="login-card">
      <div class="card-content">

        <h2>Iniciar Sesión</h2>

        <!-- Formulario de login. Se envía por JS (fetch) a api/login.php sin recargar la página -->
        <form id="loginForm" autocomplete="off">

          <div class="field">
            <label>Correo Electrónico o Usuario</label>
            <input type="text" id="usuario" placeholder="Correo o nombre de usuario" autocomplete="chrome-off" required>
          </div>

          <div class="field">
            <label>Contraseña</label>
            <input type="password" id="password" placeholder="Ingresa tu contraseña" autocomplete="new-password" required>
          </div>

          <!-- Contenedor de mensaje de error (se muestra si el login falla) -->
          <div id="loginError" class="field-error" style="text-align:center;margin-bottom:12px"></div>

          <button type="submit" id="loginBtn">Iniciar Sesión</button>

        </form>

        <!-- Botón que abre el modal de recuperación de contraseña -->
        <button id="btnCambiarPass" type="button">¿Olvidaste la contraseña?</button>

        <!-- Versión de la app (se actualiza en cada release) -->
        <p class="version">Versión: 0.3.5</p>

      </div>
    </div>

  </div>

  <!-- Modal de recuperación de contraseña (oculto por CSS hasta que se abre) -->
  <div id="modalPass" class="modal">
    <div class="modal-content">
      <span id="cerrarModal">&times;</span>
      <h2>Recuperar contraseña</h2>
      <div id="recoverForm">
        <input type="email" id="email" placeholder="Ingresa tu email" autocomplete="off">
        <div id="recoverMsg" class="field-error" style="text-align:center;margin-bottom:12px"></div>
        <button id="enviarBtn">Enviar</button>
      </div>
    </div>
  </div>

  <script>
    // Inyecta el valor de BASE_URL desde PHP a JavaScript (json_encode para escapar correctamente)
    var BASE_URL = <?= json_encode($BASE) ?>;

    // Referencias a los inputs de usuario y contraseña
    var inputUsuario = document.getElementById("usuario");
    var inputPassword = document.getElementById("password");

    // Objeto para agrupar ambos campos y operar sobre ellos en bloque
    var campos = { usuario: inputUsuario, password: inputPassword };

    // Quita la clase .input-error de todos los campos (se usa al escribir o al reintentar)
    function limpiarErrores() {
      Object.values(campos).forEach(function(el) { el.classList.remove("input-error"); });
    }

    // Agrega la clase .input-error al campo indicado ("usuario" o "password")
    function marcarError(nombre) {
      if (nombre && campos[nombre]) campos[nombre].classList.add("input-error");
    }

    // Al escribir en cualquier campo, se limpian los marcadores de error previos
    Object.values(campos).forEach(function(el) {
      el.addEventListener("input", limpiarErrores);
    });

    // ========================================================================
    // ENVÍO DEL LOGIN
    // ========================================================================
    // Intercepta el envío del formulario de login (evita recarga de página).
    // Llama al endpoint api/login.php mediante fetch y redirige al dashboard si es exitoso.
    document.getElementById("loginForm").addEventListener("submit", async function(e) {
      e.preventDefault();
      var btn = document.getElementById("loginBtn");
      var error = document.getElementById("loginError");
      limpiarErrores();

      // Lee y limpia los valores de los inputs
      var valUsuario = inputUsuario.value.trim();
      var valPassword = inputPassword.value.trim();

      // Valida que ninguno esté vacío y marca el campo correspondiente
      if (!valUsuario) marcarError("usuario");
      if (!valPassword) marcarError("password");
      if (!valUsuario || !valPassword) return;

      // Deshabilita el botón y muestra estado "cargando"
      btn.disabled = true;
      btn.textContent = "Ingresando...";
      error.textContent = "";
      error.classList.remove("visible");

      // Prepara los datos para enviar por POST (form-urlencoded)
      var formData = new URLSearchParams();
      formData.append("usuario", valUsuario);
      formData.append("password", valPassword);

      try {
        // Llama al endpoint de login del backend
        var res = await fetch(BASE_URL + "/api/login.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: formData.toString()
        });
        var data = await res.json();

        if (data.ok) {
          // Login exitoso: redirige al dashboard (/inicio/)
          window.location.href = data.redirect;
        } else {
          // Login fallido: muestra el mensaje y resetea el botón
          error.textContent = data.mensaje;
          error.classList.add("visible");
          marcarError(data.campo);
          btn.disabled = false;
          btn.textContent = "Iniciar Sesión";
        }
      } catch (err) {
        // Error de red o servidor no responde
        console.error("Login error:", err);
        error.textContent = "Error de conexión";
        error.classList.add("visible");
        btn.disabled = false;
        btn.textContent = "Iniciar Sesión";
      }
    });

    // ========================================================================
    // MODAL DE RECUPERACIÓN DE CONTRASEÑA
    // ========================================================================
    // Referencias a elementos del modal de recuperación
    var modal = document.getElementById("modalPass");
    var btnAbrir = document.getElementById("btnCambiarPass");
    var cerrar = document.getElementById("cerrarModal");

    // Abre el modal y limpia el mensaje de error previo
    btnAbrir.onclick = function() {
      modal.classList.add("is-open");
      var recoverForm = document.getElementById("recoverForm");
      if (!recoverForm.querySelector("input")) {
        recoverForm.innerHTML = '<input type="email" id="email" placeholder="Ingresa tu email" autocomplete="off"><div id="recoverMsg" class="field-error" style="text-align:center;margin-bottom:12px"></div><button id="enviarBtn">Enviar</button>';
      }
      var msg = document.getElementById("recoverMsg");
      if (msg) { msg.textContent = ""; msg.classList.remove("visible"); }
      var btn = document.getElementById("enviarBtn");
      if (btn) { btn.disabled = false; btn.textContent = "Enviar"; }
    };

    // Cierra el modal al hacer clic en la X
    cerrar.onclick = function() { modal.classList.remove("is-open"); };

    // Cierra el modal si se hace clic fuera del contenido
    window.onclick = function(e) { if (e.target == modal) modal.classList.remove("is-open"); };

    // ========================================================================
    // ENVÍO DE RECUPERACIÓN DE CONTRASEÑA
    // ========================================================================
    // Delegación de clic dentro del modal: detecta si se presionó el botón Enviar
    document.getElementById("modalPass").addEventListener("click", function(e) {
      if (e.target.id === "enviarBtn") {
        var email = document.getElementById("email").value;
        var btn = e.target;
        var msg = document.getElementById("recoverMsg");
        msg.textContent = "";
        msg.classList.remove("visible");

        // Valida que el email no esté vacío
        if (!email.trim()) {
          msg.textContent = "Debe ingresar un email";
          msg.classList.add("visible");
          return;
        }

        // Deshabilita botón y envía el email al endpoint de recuperación
        btn.disabled = true;
        btn.textContent = "Enviando...";
        fetch(BASE_URL + "/api/recuperar.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: "email=" + encodeURIComponent(email)
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
          if (data.ok) {
            // Éxito: reemplaza el formulario por un mensaje de confirmación
            document.getElementById("recoverForm").innerHTML = '<p style="text-align:center;color:#1a1a2e;margin:20px 0">' + data.mensaje + '</p>';
          } else {
            // Fallo: muestra el mensaje de error y habilita el botón
            msg.textContent = data.mensaje;
            msg.classList.add("visible");
            btn.disabled = false;
            btn.textContent = "Enviar";
          }
        })
        .catch(function(err) {
          // Error de red al contactar api/recuperar.php
          console.error("Recuperar error:", err);
          var msgBox = document.getElementById("recoverMsg");
          if (msgBox) { msgBox.textContent = "Error de conexión"; msgBox.classList.add("visible"); }
          btn.disabled = false;
          btn.textContent = "Enviar";
        });
      }
    });
  </script>

</body>
</html>
