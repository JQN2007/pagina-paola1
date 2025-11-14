function validarFormulario() {
  const nombre = document.getElementById("nombre").value.trim();
  const apellido = document.getElementById("apellido").value.trim();
  const email = document.getElementById("email").value.trim();
  const pass = document.getElementById("contraseña").value.trim();

  if (!nombre || !apellido || !email || !pass) {
    alert("Por favor, completa todos los campos.");
    return false;
  }
  return true;
}
