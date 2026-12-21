# Castillo Azul de Tarija

Proyecto final de **Programación Web II**, Universidad Privada Domingo Savio. Guía cultural no oficial con tres herramientas académicas, un formulario de contacto y un historial de consulta. Las siete páginas informativas conservan sus fotografías, la galería y el contenido del proyecto anterior. Los créditos están en `contacto.php#creditos`.

## 1. Preparar XAMPP y MariaDB

1. Coloca esta carpeta en `C:\xampp\myphp\LosCafeteros_CastilloAzul`. Si ya tienes otra versión en esa ruta, conserva una copia antes de reemplazarla.
2. Inicia **Apache** y **MySQL** (MariaDB) en el panel de XAMPP. Usa PHP 8.1 o posterior con `mysqli` habilitado. Abre [phpMyAdmin](http://localhost/phpmyadmin/) con tu cuenta administrativa.
3. En **Importar**, selecciona `database/castilloazul_db.sql`, deja el formato **SQL** y ejecuta la importación. Crea `castilloazul_db` y sus cuatro tablas. Si ya tienes la versión anterior, vuelve a importar el mismo archivo para añadir `contactos`. Esto conserva los registros previos y las otras bases. Si `castilloazul_app` ya tiene `SELECT, INSERT` sobre `castilloazul_db.*`, los permisos también se aplican a la nueva tabla.
4. En la pestaña **SQL** de phpMyAdmin, crea una cuenta exclusiva para la aplicación. Sustituye `TuClaveLocalUnica` por una contraseña local fuerte; por simplicidad, usa caracteres alfanuméricos. Si la cuenta ya existe, verifica sus permisos y conserva su clave configurada o cambia la contraseña de esa cuenta desde phpMyAdmin.

   ```sql
   CREATE USER 'castilloazul_app'@'localhost' IDENTIFIED BY 'TuClaveLocalUnica';
   GRANT SELECT, INSERT ON castilloazul_db.* TO 'castilloazul_app'@'localhost';
   SHOW GRANTS FOR 'castilloazul_app'@'localhost';
   ```

   `SHOW GRANTS` debe indicar `USAGE` global (sin privilegios globales) y `SELECT, INSERT` únicamente para `castilloazul_db`. No se necesita `FLUSH PRIVILEGES`.
5. Crea `C:\xampp\castilloazul-privado\conexion.ini`, **fuera de las carpetas servidas por Apache**:

   ```ini
   password = "TuClaveLocalUnica"
   ```

   Usa la misma contraseña del paso anterior. En las propiedades de seguridad de Windows, restringe la carpeta privada y sus archivos a los administradores y a la cuenta que ejecuta Apache; evita que otros usuarios puedan leerlos o modificarlos. No entregues estos archivos con el proyecto. Para usar otra ruta fuera del sitio, configura `CASTILLOAZUL_CONFIG` con la ruta absoluta en el entorno de Apache y reinícialo. Usa el mismo valor en la consola si vas a generar allí la credencial del personal.

## 2. Configurar el dominio local

1. Abre el Bloc de notas **como administrador** y edita `C:\Windows\System32\drivers\etc\hosts` (elige **Todos los archivos** al abrir). Agrega al final, sin quitar las líneas existentes:

   ```text
   127.0.0.1 www.castilloazul-tarija.local
   ```

   Guarda como `hosts`, sin extensión `.txt`. Si Windows conserva una resolución anterior, ejecuta `ipconfig /flushdns`.
2. En `C:\xampp\apache\conf\httpd.conf`, comprueba que esté activa la línea `Include conf/extra/httpd-vhosts.conf`. Si está comentada, habilítala sin duplicarla. En `C:\xampp\apache\conf\extra\httpd-vhosts.conf`, agrega este bloque **después** de los dominios existentes:

   ```apache
   <VirtualHost *:80>
       ServerName www.castilloazul-tarija.local
       DocumentRoot "C:/xampp/myphp/LosCafeteros_CastilloAzul"
       <Directory "C:/xampp/myphp/LosCafeteros_CastilloAzul">
           Options -Indexes
           AllowOverride None
           Require local
           DirectoryIndex index.html
       </Directory>
   </VirtualHost>
   ```

3. Ejecuta `C:\xampp\apache\bin\httpd.exe -t` y comprueba que responda `Syntax OK`. Reinicia Apache desde XAMPP y abre [http://www.castilloazul-tarija.local/](http://www.castilloazul-tarija.local/). El dominio sirve el sitio en la propia PC; puedes probar el diseño móvil desde el modo adaptable del navegador. Si el dominio no responde, comprueba que Apache escuche en el puerto 80 y que el archivo `hosts` se haya guardado.

Si tu sitio local predeterminado de Apache ya tiene `C:/xampp/myphp` como raíz, también puedes abrir [http://127.0.0.1/LosCafeteros_CastilloAzul/](http://127.0.0.1/LosCafeteros_CastilloAzul/) mientras configuras `hosts`.

## 3. Contacto y acceso del personal

1. Abre **Contacto**, completa los campos y pulsa **Enviar mensaje**. El teléfono sigue siendo opcional. PHP valida el POST, guarda los datos y la fecha en `contactos` y redirige para mostrar la confirmación. No se envía correo electrónico.
2. Para habilitar **Consultar registros → Mensajes de contacto**, una persona autorizada debe ejecutar en una consola de la misma PC:

   ```powershell
   C:\xampp\php\php.exe C:\xampp\myphp\LosCafeteros_CastilloAzul\config\habilitar_contactos.php
   ```

   El comando genera una contraseña para el personal, la muestra una sola vez y guarda su hash en `contactos.hash`, junto a `conexion.ini`, fuera del sitio. Guarda la contraseña en el gestor de contraseñas del personal. No es la contraseña de MariaDB. Volver a ejecutar el comando genera otra contraseña e invalida las sesiones anteriores.
3. Ingresa la contraseña en la pestaña **Mensajes de contacto**. PHP exige una sesión válida antes de consultar la tabla. La sesión del personal vence después de 15 minutos sin usar esa pestaña; también se puede cerrar desde allí. Los mensajes se muestran solo para lectura. Las pestañas de cotizaciones, itinerarios y evaluaciones no requieren esa contraseña.
4. Para la demostración, envía un mensaje ficticio con `contacto@example.com` y deja el teléfono vacío. Verifica la confirmación, el registro desde la sesión del personal y que, al cerrarla, el mismo enlace ya no muestra los mensajes.

## 4. Supuestos de los cálculos

Todos los importes adicionales, descuentos, distancias, tiempos y factores son **estimaciones académicas**, no tarifas ni mediciones oficiales. La cotización no crea reservas. Usa nombres y correos ficticios, por ejemplo `Visitante de Prueba` y `visita@example.com`, porque el historial muestra los campos capturados.

### Cotización

| Recorrido | Adulto (Bs.) | Niño o estudiante (Bs.) |
| --- | ---: | ---: |
| Histórico básico (referencia de Cómo llegar) | 10 | 5 |
| Arquitectónico | 15 | 8 |
| Cultural completo | 22 | 12 |

Transporte compartido: Bs. 8 por persona; privado: Bs. 60 por cada bloque de hasta 4 personas. Guía especializado: Bs. 40 por cada bloque de hasta 10 personas. Si el grupo tiene al menos 6 visitantes, el descuento del 10 % se aplica a entradas, transporte y guía juntos. Límite: 100 visitantes por grupo.

### Itinerario urbano

| Punto de partida | Km estimados hasta el castillo |
| --- | ---: |
| Plaza Luis de Fuentes | 0,65 |
| Mercado Central | 0,90 |
| Mercado Campesino | 2,20 |
| Exterminal | 1,55 |

El circuito corto suma 0,35 km y 20 min de permanencia; el intermedio, 0,90 km y 40 min; el completo, 1,60 km y 65 min. Cada parada fotográfica añade 0,15 km y 5 min. Se permiten hasta 20 paradas. El cálculo no incluye el retorno al punto de partida.

| Medio | Velocidad (km/h) | Rendimiento (km/L) | Tarifa (Bs./km) |
| --- | ---: | ---: | ---: |
| A pie | 4 | — | 0 |
| Vehículo particular | 22 | 12 | 0,75 |
| Transporte público | 15 | — | 1,00 |
| Taxi | 20 | 10 | 3,00 |

El costo es distancia × tarifa; el tiempo de desplazamiento es distancia ÷ velocidad × 60. El consumo se calcula como distancia ÷ rendimiento cuando corresponde. Para transporte público no se asigna combustible individual y se registra 0 L.

### Evaluación

El índice pondera conservación 40 %, atención 30 % y autenticidad 30 %. Categorías: menos de 2,50, **Deficiente**; de 2,50 a 3,70, **Aceptable**; más de 3,70 hasta 4,50, **Muy bueno**; más de 4,50, **Destacado**. El aporte es el gasto × factor de retención local: 0,75 para locales, 0,65 para nacionales y 0,55 para extranjeros. La respuesta ambiental se guarda como información descriptiva.

## 5. Qué demostrar en la defensa

1. Abre **Planifica tu visita** desde el menú de escritorio y el menú móvil. Sigue los cuatro enlaces y muestra que las secciones originales siguen disponibles.
2. En **Cotizar visita**, elige el recorrido básico, 4 adultos, 2 niños o estudiantes, transporte compartido y guía. El subtotal de entradas es Bs. 50, el transporte Bs. 48 y el guía Bs. 40. Con el descuento de Bs. 13,80, el total es **Bs. 124,20**. Repite con 5 visitantes para comprobar que no hay descuento.
3. En **Calcular itinerario**, usa Plaza Luis de Fuentes, circuito corto, 0 paradas y a pie. Espera **1,00 km**, **15,00 min** de desplazamiento, **20 min** de permanencia, **35,00 min** en total, combustible y costo cero.
4. En **Evaluar experiencia**, selecciona perfil nacional, notas 5, 4 y 3, gasto de Bs. 100 y una respuesta ambiental. El resultado es **4,10 · Muy bueno**, con un aporte de **Bs. 65,00**.
5. Actualiza el comprobante y comprueba en **Consultar registros** que no aparece una fila adicional. Prueba un grupo vacío o una fecha inválida. Inspecciona los permisos con `SHOW GRANTS`.
6. Explica el recorrido de los datos: los puntos de entrada `.php` seleccionan el módulo; `includes/catalogo.php` define los campos y opciones; `includes/formulario.php` valida el POST y guarda con una consulta preparada; `includes/calculos.php` produce los resultados; `config/conexion.php` abre la conexión con la cuenta limitada. Después del `INSERT`, PHP responde con una redirección 303 y muestra el comprobante de la sesión por GET. `consultas.php` realiza el `SELECT` de la pestaña elegida y escapa la salida con `htmlspecialchars`.
