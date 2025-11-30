//Creo el array para el carrito
let carrito = [];

// Funcion para agregar producto al carrito
function agregarAlCarrito(id, nombre, precio){

    //Verifica si el producto esta en el carrito
    let producto = carrito.find(item => item.id === id);
    if(producto){
        //Si esta, aumenta la cantidad
        producto.cantidad++;
    }else{
        //Si no esta, agrega el producto al carrito
        carrito.push({id, nombre, precio, cantidad: 1});
    }

    // Ejecuta esta funcion
    actualizarCarrito();

}

// Funcion para actualizar carrito
function actualizarCarrito(){
    // Creando variables
    let contenidoCarrito = '';
    let total = 0;

    // Recorre todos los elementos del array carrito
    carrito.forEach(producto => {
        // Agregando html con los datos del producto en la variable contenidoCarrito
        contenidoCarrito += `
            <div>${producto.nombre} x${producto.cantidad} = ${producto.precio * producto.cantidad}</div>
        `;

        // Calcula el total del producto
        total += producto.precio * producto.cantidad;

    });
    // Agrega el total en la variable contenidoCarrito
    contenidoCarrito += `<div>Total: $${total}</div>`;
    // Selecciona el contenedor y agrega el html con los datos del carrito
    document.getElementById('contenido-carrito').innerHTML = contenidoCarrito;

}

//Selecciono todos los elementos que tengan la clase agregar-al-carrito
document.querySelectorAll('.agregar-al-carrito').forEach(boton => {
    // Agrego evento al boton de agregar al carrito
    boton.addEventListener('click', () => {
        let id = boton.dataset.id;
        let nombre = boton.dataset.nombre;
        let precio = boton.dataset.precio;
        agregarAlCarrito(id, nombre, precio);
    });
});


// Botón para procesar compra

// Selecciona el boton con la clase procesar-compra y agrega un evento
document.getElementById('procesar-compra').addEventListener('click', function () {
    // Guarda los datos en el navegador con LocalStorage
    localStorage.setItem('carrito', JSON.stringify(carrito));
    // Redirige a procesar-compra.php 
    window.location.href = 'ventas/procesar-compra.php';
});

