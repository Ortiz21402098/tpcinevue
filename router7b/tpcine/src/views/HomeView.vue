<template>
  <div class="inicio-container">
    <h1>Sistema App Cine San Francisco</h1>
    <img src="../imagenes/cine.jpg" alt="Logo de cine">
  </div>
</template>

<style scoped>
/* Contenedor principal para centrar todo el contenido */
.inicio-container {
  display: flex;
  flex-direction: column;
  align-items: center; /* Centra los elementos horizontalmente */
  justify-content: center; /* Centra los elementos verticalmente */
  min-height: 80vh; /* Ocupa al menos el 80% de la altura de la ventana */
  text-align: center;
  background-color: #f0f2f5; /* Fondo gris claro */
  padding: 2rem;
}

h1 {
  font-size: 2.5rem;
  color: #0d47a1;
  margin-bottom: 2rem;
  text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1); /* Sombra sutil para el título */
}

img {
  width: 350px;
  height: 350px;
  object-fit: cover; /* Asegura que la imagen no se distorsione */
  border: 5px solid #0d47a1; /* Borde azul para destacar la imagen */
  border-radius: 50%; /* Hace la imagen perfectamente circular */
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); /* Sombra para darle profundidad */
}
</style>

