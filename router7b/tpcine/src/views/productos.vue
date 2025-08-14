<template>
  <h1>Agregar nuevo Producto</h1>

  <form @submit.prevent="agregar">
    <label for="">Codigo</label>
    <input type="number" v-model="articulo.codigo">
    <label for="">Nombre</label>
    <input type="text" v-model="articulo.producto">
    <label for="">Seccion</label>
    <input type="text" v-model="articulo.seccion">
    <label for="">Precio venta</label>
    <input type="number" v-model="articulo.precio">
    <input type="submit" value="Agregar">
  </form>
  <p>{{ mensaje }}</p>
  <h2>Listado de productos</h2>
  <table>
    <tr>
      <th>Codigo</th>
      <th>Nombre</th>
      <th>Seccion</th>
      <th>Precio</th>
    </tr>
    <tr v-for="i in articulos" :key="i.id">
      <th>{{ i.codigo }}</th>
      <th>{{ i.producto }}</th>
      <th>{{ i.seccion }}</th>
      <th>${{ i.precio }}</th>
    </tr>
  </table>
</template>

<script setup>
import {ref, onMounted} from 'vue'
import axios from 'axios'
var articulo= ref({
  codigo:'',
  producto:'',
  seccion:'',
  precio:''
})
var mensaje = ref("")
var articulos = ref([])

async function agregar() {
  try {
    const respuesta = await axios.post('http://localhost/tpcinevue/agregar.php', {
      codigo: articulo.value.codigo,
      producto: articulo.value.producto,
      seccion: articulo.value.seccion,
      precio: articulo.value.precio
    })

    if (respuesta.data.success) {
      articulos.value.push({ ...articulo.value })

      mensaje.value = "✅ Datos agregados correctamente"

      // Limpiar el formulario
      articulo.value = {
        codigo: "",
        producto: "",
        seccion: "",
        precio:""
      }
      setTimeout(() => mensaje.value = "", 3000)
    } else {
      mensaje.value = "❌ Error al guardar: " + respuesta.data.error
    }
  } catch (error) {
    mensaje.value = "❌ Error al enviar los datos al servidor"
  }
}

onMounted(async () => {
  try {
    const respuesta = await axios.get('http://localhost/tpcinevue/listado.php')
    articulos.value = respuesta.data
  } catch (error) {
    mensaje.value = "❌ Error al cargar los productos"
    console.error("Error al obtener listado:", error)
  }
})
</script>

<style scoped>
/* Contenedor principal para centrar el contenido */
.productos-container {
  max-width: 800px;
  margin: 2rem auto;
  padding: 2rem;
  background-color: #fff;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

h1, h2, h3 {
  color: #0d47a1;
  text-align: center;
  margin-bottom: 1rem;
}

/* Estilos para el formulario */
form {
  display: grid;
  grid-template-columns: 1fr 2fr; /* Dos columnas: una para el label, otra para el input */
  gap: 1rem;
  margin-bottom: 2rem;
  background-color: #f8f9fa;
  padding: 1.5rem;
  border-radius: 8px;
}

label {
  font-weight: bold;
  align-self: center; /* Alinea el texto de la etiqueta verticalmente */
  color: #333;
}

input[type="text"] {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #ccc;
  border-radius: 5px;
  background-color: #fff;
  transition: border-color 0.3s;
}
input[type="number"] {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #ccc;
  border-radius: 5px;
  background-color: #fff;
  transition: border-color 0.3s;
}

input[type="text"]:focus {
  border-color: #0d47a1;
  outline: none; /* Elimina el contorno azul por defecto del navegador */
}

input[type="submit"] {
  grid-column: 1 / -1; /* Ocupa las dos columnas */
  padding: 0.75rem 1.5rem;
  background-color: #0d47a1;
  color: #fff;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-size: 1rem;
  font-weight: bold;
  transition: background-color 0.3s;
}

input[type="button"]:hover {
  background-color: #0b3d8f;
}

/* Estilos para la tabla de productos */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 1rem;
}

th, td {
  padding: 1rem;
  text-align: left;
  border-bottom: 1px solid #ddd;
}

th {
  background-color: #0d47a1;
  color: #fff;
  font-weight: bold;
  text-transform: uppercase;
}

tr:nth-child(even) {
  background-color: #f2f2f2;
}

tr:hover {
  background-color: #e9ecef;
}
</style>

