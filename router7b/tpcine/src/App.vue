<script setup>
import { RouterLink, RouterView } from 'vue-router'
</script>

<template>
  <header>
    <img alt="Vue logo" class="logo" src="../src/imagenes/cine.jpg" width="125" height="125" />
    <h2>Cine App</h2>
      <nav>
        <RouterLink to="/">Inicio</RouterLink>
        <RouterLink to="/productos">Productos</RouterLink>
        <RouterLink to="/ventas">Ventas</RouterLink>
        <RouterLink to="/detalles">Detalles de ventas</RouterLink>
      </nav>
  </header>

  <RouterView />
</template>

<style>
/* Estilos globales para restablecer y definir fuentes.
  Esto es una buena práctica para que el sitio se vea igual en todos los navegadores.
*/
* {
  box-sizing: border-box; /* Ayuda a que los tamaños de los elementos sean más predecibles */
  margin: 0;
  padding: 0;
  font-family: Arial, sans-serif; /* Cambiamos a una fuente más común */
}

body {
  background-color: #f0f2f5; /* Un fondo gris claro para no cansar la vista */
  color: #333; /* Color de texto principal */
}

/* Estilos para el encabezado (header).
  Lo hacemos un contenedor flexible para alinear los elementos fácilmente.
*/
header {
  display: flex;
  justify-content: space-between; /* Espacia los elementos: logo, título y nav */
  align-items: center; /* Alinea los elementos verticalmente al centro */
  padding: 1rem 2rem;
  background-color: #fff; /* Fondo blanco para el encabezado */
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Sombra sutil para darle profundidad */
}

.logo {
  border-radius: 50%; /* Hace que la imagen del logo sea circular */
  object-fit: cover;
}

h2 {
  font-size: 1.5rem;
  margin: 0;
  color: #0d47a1; /* Un color azul oscuro para el título */
}

/* Estilos para la barra de navegación.
  También usamos un contenedor flexible.
*/
nav {
  display: flex;
  gap: 1rem; /* Espacio entre los enlaces de la navegación */
}

nav a {
  padding: 0.5rem 1rem;
  background-color: transparent; /* Fondo transparente por defecto */
  color: #333;
  text-decoration: none;
  font-size: 1rem;
  font-weight: bold;
  border-radius: 5px; /* Bordes redondeados para los enlaces */
  transition: all 0.3s ease; /* Transición suave para los efectos de hover */
}

nav a:hover {
  background-color: #0d47a1;
  color: #fff;
}

/* Estilos para el enlace activo.
  Vue Router añade la clase "router-link-active" por defecto, que podemos usar para destacar el enlace de la página actual.
*/
nav a.router-link-active {
  background-color: #0d47a1;
  color: #fff;
}
</style>


