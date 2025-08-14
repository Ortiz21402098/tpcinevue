<template>
  <div class="ventas-container">
    <h1>Nueva venta</h1>

    <form @submit.prevent="agregar">
      <label>Producto:</label>
      <select v-model="articulo.producto" @change="calcularTotal">
        <option value="">-- Elige un producto --</option>
        <option v-for="producto in productos" :key="producto.id" :value="producto.id">
          {{ producto.nombre }} - ${{ producto.precio }}
        </option>
      </select>

      <label>Cantidad:</label>
      <input type="number" v-model="articulo.cantidad" @input="calcularTotal">

      <label>Medio de pago:</label>
      <select v-model="articulo.pago">
        <option value="">-- Elige pago --</option>
        <option value="efectivo">Efectivo</option>
        <option value="tarjeta">Tarjeta</option>
        <option value="credito">Tarjeta de credito</option>
        <option value="debito">Tarjeta de debito</option>
      </select>

      <div v-if="total > 0" class="total">
        <strong>Total: ${{ total }}</strong>
      </div>

      <button type="submit">Registrar Venta</button>
    </form>

    <p v-if="mensaje">{{ mensaje }}</p>

    <RouterLink v-if="ventaOk" to="/detalle">Ver Detalle de Ventas</RouterLink>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

// Variables
var articulo = ref({
  producto: '',
  cantidad: '',
  pago: ''
})
var productos = ref([])
var mensaje = ref('')
var ventaOk = ref(false)
var total = ref(0)

// Cuando carga la página
onMounted(() => {
  cargarProductos()
})

// Traer productos de la base de datos
async function cargarProductos() {
  try {
    const resp = await axios.get('http://localhost/tpcinevue/ventas.php')
    productos.value = resp.data.productos
  } catch (error) {
    mensaje.value = "Error al cargar productos"
  }
}

// Calcular total cuando cambia producto o cantidad
function calcularTotal() {
  if (articulo.value.producto && articulo.value.cantidad > 0) {
    // Buscar el producto seleccionado
    const prod = productos.value.find(p => p.id == articulo.value.producto)
    if (prod) {
      total.value = prod.precio * articulo.value.cantidad
    }
  } else {
    total.value = 0
  }
}

// Guardar la venta
async function agregar() {
  try {
    const resp = await axios.post('http://localhost/tpcinevue/ventas.php', {
      producto: articulo.value.producto,
      cantidad: articulo.value.cantidad,
      pago: articulo.value.pago
    })

    if (resp.data.success) {
      mensaje.value = "✅ Venta guardada correctamente"
      ventaOk.value = true
      limpiar()
    } else {
      mensaje.value = "❌ Error: " + resp.data.error
    }
  } catch (error) {
    mensaje.value = "❌ Error al guardar"
  }
}

// Limpiar formulario
function limpiar() {
  articulo.value = { producto: '', cantidad: '', pago: '' }
  total.value = 0
}
</script>

<style scoped>
.ventas-container {
  max-width: 600px;
  margin: 20px auto;
  padding: 20px;
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

h1 {
  text-align: center;
  color: #333;
}

form {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

label {
  font-weight: bold;
  color: #555;
}

select, input {
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 16px;
}

button {
  padding: 12px;
  background: #007bff;
  color: white;
  border: none;
  border-radius: 4px;
  font-size: 16px;
  cursor: pointer;
}

button:hover {
  background: #0056b3;
}

.total {
  background: #e7f3ff;
  padding: 10px;
  border-radius: 4px;
  text-align: center;
  color: #007bff;
}

p {
  text-align: center;
  font-weight: bold;
}

a {
  display: block;
  text-align: center;
  background: #28a745;
  color: white;
  padding: 10px;
  text-decoration: none;
  border-radius: 4px;
  margin-top: 10px;
}
</style>
