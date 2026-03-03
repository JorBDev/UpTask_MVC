const mobileMenuBtn = document.querySelector('#mobile-menu');
const sidebar = document.querySelector('.sidebar');
const cerrarMenu = document.querySelector('#cerrar-menu');

console.log(mobileMenuBtn);
if (mobileMenuBtn) {
    mobileMenuBtn.addEventListener('click', function () {
        sidebar.classList.add('mostrar');
    });
}

if (cerrarMenu) {
    cerrarMenu.addEventListener('click', function () {
        sidebar.classList.add('ocultar'); // Agregamos la clase ocultar para que se oculte el menu con la animación de opacity: 0;
        setTimeout(() => {
            sidebar.classList.remove('mostrar');
            sidebar.classList.remove('ocultar'); // Eliminamos la clase ocultar para que se quite los estilos de la animación de opacity: 0;
        }, 300);
    });
}

// Elimina la clase de mostrar en una tamaño de tablet y mayores
window.addEventListener('resize', function () {
    const anchoPantalla = document.body.clientWidth; // Obtenemos el ancho de la pantalla
    if (anchoPantalla > 768) {
        sidebar.classList.remove('mostrar');
    }
}); // Evento que se ejecuta cuando se cambia el tamaño de la pantalla
