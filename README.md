Cinema Manager - Sistema de Gestión y Ventas (CRUD)
Este proyecto final fue desarrollado para la materia Base de Datos II por alumnos de 7° Año. Consiste en una plataforma integral para la administración de un cine, que abarca desde la gestión de inventario hasta el flujo de ventas a clientes.

Contexto del Proyecto
Institución: Colegio PROA

Materia: Base de Datos II

Nivel: 7° Año

Desafío: Implementar un sistema Full-stack que utilice PHP como capa de backend para gestionar la lógica de negocio y Vue.js para una interfaz de usuario dinámica y reactiva.

Funcionalidades Principales
Gestión de Productos (CRUD): Módulo completo para dar de alta, editar, visualizar y dar de baja productos del cine (entradas, combos, snacks).

Sistema de Ventas: Interfaz interactiva para procesar compras en tiempo real.

Registro de Clientes: Vinculación de cada venta a un cliente específico para mantener la trazabilidad.

Historial de Ventas: Panel para visualizar el reporte detallado de todas las transacciones realizadas.

Stack Tecnológico
Frontend: Vue.js (v3) - Manejo de componentes, rutas y consumo de servicios.

Backend: PHP (Slim Framework / PHP) - Creación de la API para la comunicación con el servidor.

Base de Datos: MySQL - Diseño relacional para tablas de productos, clientes y ventas.

Conectividad: Axios para las peticiones asíncronas entre Vue y el backend en PHP.

Conceptos Técnicos Aplicados
Arquitectura Cliente-Servidor: Separación del frontend y el backend mediante servicios REST.

Lógica de Ventas: Cálculos automáticos de totales y actualización de stock tras cada operación.

Relaciones en DB: Uso de llaves foráneas para conectar ventas con clientes y productos.

Configuración e Instalación
Backend (PHP + MySQL)
Importar el archivo cine_database.sql en tu servidor MySQL.

Configurar los parámetros de conexión en el archivo config.php.

Asegurarse de tener un servidor local (XAMPP, Laragon, etc.) activo.

Frontend (Vue.js)
Navegar a la carpeta del frontend: cd cine-frontend.

Instalar dependencias: npm install.

Iniciar el proyecto: npm run dev.

Dirección y Supervisión Técnica: Ortiz Franco
