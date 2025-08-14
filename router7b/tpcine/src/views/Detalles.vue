<template>
  <div class="detalles-container">
    <h1>Detalles de pedidos</h1>

    <!-- Mostrar mensaje de error si existe -->
    <div v-if="mensaje" class="mensaje-error">
      <p>{{ mensaje }}</p>
    </div>

      <table>
        <thead>
          <tr>
            <th>Código</th>
            <th>Fecha de venta</th>
            <th>Producto</th>
            <th>Sección</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Medio de pago</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="pedido in pedidos" :key="pedido.codigo">
            <td>{{ pedido.codigo }}</td>
            <td>{{ formatearFecha(pedido.fecha) }}</td>
            <td>{{ pedido.producto }}</td>
            <td>{{ pedido.seccion }}</td>
            <td>${{ pedido.precio }}</td>
            <td>{{ pedido.cantidad }}</td>
            <td>{{ pedido.medio_pago }}</td>
            <td>${{ pedido.total }}</td>
          </tr>
        </tbody>
      </table>
    </div>

</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const mensaje = ref("")
const pedidos = ref([])
const cargando = ref(false)

// Función para formatear fecha
const formatearFecha = (fecha) => {
  if (!fecha) return '-'
  const date = new Date(fecha)
  return date.toLocaleDateString('es-ES')
}

onMounted(async () => {
  cargando.value = true
  try {
    console.log('Intentando cargar pedidos...')
    const respuesta = await axios.get('http://localhost/tpcinevue/pedidos.php')

    console.log('Respuesta recibida:', respuesta.data)

    if (Array.isArray(respuesta.data)) {
      pedidos.value = respuesta.data
      if (pedidos.value.length === 0) {
        mensaje.value = "ℹ️ No hay pedidos para mostrar"
      }
    } else if (respuesta.data.success === false) {
      mensaje.value = `❌ Error del servidor: ${respuesta.data.error}`
    } else {
      mensaje.value = "❌ Formato de respuesta inesperado"
    }

  } catch (error) {
    mensaje.value = "❌ Error al conectar con el servidor"
    console.error("Error detallado:", error.response?.data || error.message)
  } finally {
    cargando.value = false
  }
})
</script>

<style scoped>
/* Contenedor principal para centrar el contenido */
.detalles-container {
  max-width: 900px;
  margin: 2rem auto;
  padding: 2rem;
  background-color: #fff;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

h1 {
  color: #0d47a1;
  text-align: center;
  margin-bottom: 2rem;
}

/* Mensajes */
.mensaje-error {
  background-color: #ffebee;
  color: #c62828;
  padding: 1rem;
  border-radius: 4px;
  margin-bottom: 1rem;
  border-left: 4px solid #c62828;
}

.loading {
  text-align: center;
  padding: 2rem;
  color: #666;
}

.no-pedidos {
  text-align: center;
  padding: 2rem;
  color: #666;
  font-style: italic;
}

/* Estilos para la tabla */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 1rem;
  font-size: 1rem;
}

/* Encabezados de la tabla */
th {
  background-color: #0d47a1;
  color: #fff;
  font-weight: bold;
  text-align: left;
  padding: 1rem;
  text-transform: uppercase;
}

/* Celdas de la tabla */
td {
  padding: 1rem;
  text-align: left;
  border-bottom: 1px solid #ddd;
}

/* Estilo para las filas impares (efecto cebra) */
tbody tr:nth-child(odd) {
  background-color: #f8f9fa;
}

/* Estilo al pasar el cursor sobre las filas */
tbody tr:hover {
  background-color: #e9ecef;
  transition: background-color 0.3s;
}

/* Borde redondeado para la tabla */
table, th:first-child, th:last-child {
  border-radius: 8px 8px 0 0;
}
</style>
