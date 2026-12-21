const formulario = document.querySelector('#formulario-contacto');
const nombre = document.querySelector('#nombre');
const telefono = document.querySelector('#telefono');
const mensaje = document.querySelector('#mensaje');

// Con JavaScript, revisamos primero los campos y luego pedimos al navegador
// que compruebe también el correo y los demás campos obligatorios.
formulario.noValidate = true;

for (const campo of [nombre, telefono, mensaje]) {
  campo.addEventListener('input', () => campo.setCustomValidity(''));
}

formulario.addEventListener('submit', (evento) => {
  nombre.setCustomValidity(nombre.value.trim().length < 2
    ? 'Escribe un nombre de al menos 2 caracteres.' : '');
  mensaje.setCustomValidity(mensaje.value.trim().length < 10
    ? 'Escribe un mensaje de al menos 10 caracteres, sin contar espacios al inicio o al final.' : '');

  const numero = telefono.value.trim();
  const digitos = numero.replace(/\D/g, '');
  const telefonoValido = !numero || (/^\+?[\d ().-]+$/.test(numero) && digitos.length >= 7 && digitos.length <= 15);
  telefono.setCustomValidity(telefonoValido ? '' : 'Escribe un teléfono válido de 7 a 15 dígitos o deja el campo vacío.');

  if (!formulario.reportValidity()) {
    evento.preventDefault();
  }
});
