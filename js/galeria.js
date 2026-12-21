const filtros = document.querySelector('#filtros-galeria');
const botones = filtros.querySelectorAll('button');
const albumes = document.querySelectorAll('#exterior, #interior, #pausa');
const estado = document.querySelector('#estado-galeria');

function mostrarAlbum(categoria) {
  // Oculta los álbumes que no coinciden y marca el botón seleccionado.
  for (const album of albumes) {
    album.hidden = categoria !== 'todos' && album.id !== categoria;
    if (categoria === album.id && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      album.animate([{ opacity: 0.35 }, { opacity: 1 }], 240);
    }
  }

  for (const boton of botones) {
    const seleccionado = boton.dataset.album === categoria;
    boton.setAttribute('aria-pressed', String(seleccionado));
    if (seleccionado) {
      estado.textContent = categoria === 'todos'
        ? 'Se muestran todos los álbumes.'
        : `Álbum visible: ${boton.textContent}.`;
    }
  }
}

for (const boton of botones) {
  boton.addEventListener('click', () => mostrarAlbum(boton.dataset.album));
}

// Los accesos del encabezado deben funcionar incluso si ese álbum estaba oculto.
for (const enlace of document.querySelectorAll('.banner-texto .acciones a')) {
  enlace.addEventListener('click', () => mostrarAlbum(enlace.hash.slice(1)));
}

window.addEventListener('hashchange', () => {
  const categoria = window.location.hash.slice(1);
  if (!categoria) mostrarAlbum('todos');
  if (['exterior', 'interior', 'pausa'].includes(categoria)) {
    const album = document.getElementById(categoria);
    if (album.hidden) {
      mostrarAlbum(categoria);
      album.scrollIntoView();
    }
  }
});

filtros.hidden = false;
