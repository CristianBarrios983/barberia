// Selecciona el select que tiene la clase filtro-categoria y agrega un evento cuando se selecciona una categoria
document.getElementById('filtro-categoria').addEventListener('change', (event) => {
    // Guarda la categoria seleccionada en una variable
    const categoria = event.target.value;
    // Selecciona todas las tarjetas de los productos que tengan el id producto y recorre cada uno
    document.querySelectorAll('#producto').forEach(item => {
        // Compara si la categoria de ese producto es igual al que seleccionamos
        if (categoria === 'todos' || item.classList.contains(categoria)){
            // Muestra el producto
            item.style.display = 'block'; 
        }else{
            // Oculta
            item.style.display = 'none';
        }
    })
})