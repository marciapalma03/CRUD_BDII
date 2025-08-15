document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("login-form");
  const usernameInput = form.querySelector('input[name="username"]');
  const passwordInput = form.querySelector('input[name="password"]');
  const errorMsg = document.getElementById("error-msg");
  const togglePasswordIcon = document.querySelector(".toggle-password");

  // Mostrar/ocultar contraseña
  if (togglePasswordIcon) {
    togglePasswordIcon.style.cursor = "pointer";
    togglePasswordIcon.addEventListener("click", () => {
      if (passwordInput.type === "password") {
        passwordInput.type = "text";
        togglePasswordIcon.classList.remove("bx-lock");
        togglePasswordIcon.classList.add("bx-lock-open");
      } else {
        passwordInput.type = "password";
        togglePasswordIcon.classList.remove("bx-lock-open");
        togglePasswordIcon.classList.add("bx-lock");
      }
    });
  }

  // Validación simple de login
  form.addEventListener("submit", (e) => {
    const username = usernameInput.value.trim();
    const password = passwordInput.value.trim();

    if (!username || !password) {
      errorMsg.style.display = "block";
      e.preventDefault();
    } else {
      errorMsg.style.display = "none";
    }
  });

  // Modal para crear usuario
  const linkCrearUsuario = document.getElementById('crear-usuario-link');
  const modal = document.getElementById('modalClave');
  const inputClave = document.getElementById('inputClave');
  const btnAceptar = document.getElementById('btnAceptar');
  const btnCancelar = document.getElementById('btnCancelar');

  const claveCorrecta = "admin"; // Cambia esta clave

  if (linkCrearUsuario) {
    linkCrearUsuario.addEventListener('click', function (e) {
      e.preventDefault();
      inputClave.value = "";
      modal.style.display = "flex";
      inputClave.focus();
    });
  }

  btnCancelar.addEventListener('click', function () {
    modal.style.display = "none";
  });

  btnAceptar.addEventListener('click', function () {
    if (inputClave.value === claveCorrecta) {
      window.location.href = "registro.php";
    } else {
      alert("❌ Contraseña incorrecta");
      inputClave.value = "";
      inputClave.focus();
    }
  });

  modal.addEventListener('click', function (e) {
    if (e.target === modal) {
      modal.style.display = "none";
    }
  });
});
