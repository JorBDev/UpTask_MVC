//IIFF Proteger las variables para que no se mezclen con otras
(function () {

    obtenerTareas();
    let tareas = []; //Arreglo para guardar las tareas
    let filtradas = []; //Arreglo para filtrar las tareas
    let valueRadioButton = ''; //Variable para guardar el valor del radio button

    // Botón para mostrar el Modal de agregar tarea
    const nuevaTareaBtn = document.querySelector('#agregar-tarea');
    nuevaTareaBtn.addEventListener('click', function () {
        mostrarFormulario();
    });

    // Filtros de búsqueda
    const filtros = document.querySelectorAll('#filtros input[type="radio"]');
    filtros.forEach(radio => {
        radio.addEventListener('input', function () {
            valueRadioButton = this.value;
            filtrarTareas();
        });
    })

    function filtrarTareas() {

        if (valueRadioButton !== '') {
            filtradas = tareas.filter(tarea => tarea.estado === valueRadioButton);
        } else {
            filtradas = [];
        }

        mostrarTareas();
    }
    async function obtenerTareas() {
        try {
            const id = obtenerIdProyectoURL();
            const url = `api/tareas?id=${id}`;
            const respuesta = await fetch(url);
            const resultado = await respuesta.json();

            tareas = resultado.tareas;
            mostrarTareas();

        } catch (error) {
            console.log(error);
        }
    }

    function mostrarTareas() {
        limpiarTareas();
        const tPendientes = totalPendientes();
        const tCompletadas = totalCompletadas();
        // Mostrar cantidad de tareas filtradas
        contadorTareas(tPendientes, tCompletadas);

        const arrayTareas = filtradas.length ? filtradas : valueRadioButton === ''? tareas : filtradas;

        if (arrayTareas.length === 0) {
            const contenedorTareas = document.querySelector('#listado-tareas');

            const textoNoTareas = document.createElement('LI');
            const texto = valueRadioButton === '1' ? 'Completadas' : valueRadioButton === '0' ? 'Pendientes' : '';
            textoNoTareas.textContent = 'No hay tareas ' + texto;
            textoNoTareas.classList.add('no-tareas');

            contenedorTareas.appendChild(textoNoTareas);
            return;
        }


        const estados = {
            0: 'Pendiente',
            1: 'Completado'
        }
        arrayTareas.forEach(tarea => {

            const contenedorTarea = document.createElement('LI');
            contenedorTarea.dataset.tareaId = tarea.id;
            contenedorTarea.classList.add('tarea');

            const nombreTarea = document.createElement('P');
            nombreTarea.textContent = tarea.nombre;
            nombreTarea.innerHTML = `${tarea.nombre} &#x1F4DD;`;
            nombreTarea.ondblclick = function () {
                mostrarFormulario(true, {...tarea});
            }

            const opcionesDiv = document.createElement('DIV');
            opcionesDiv.classList.add('opciones');

            // Botones
            const btnEstadoTarea = document.createElement('BUTTON');
            btnEstadoTarea.classList.add('estado-tarea', `${estados[tarea.estado].toLowerCase()}`);
            btnEstadoTarea.textContent = estados[tarea.estado];
            btnEstadoTarea.dataset.estadoTarea = tarea.estado;
            btnEstadoTarea.ondblclick = function() {
                cambiarEstadoTarea({ ...tarea }); // Creamos una copia de la tarea para no modificar la original
            }

            const btnEliminarTarea = document.createElement('BUTTON');
            btnEliminarTarea.classList.add('eliminar-tarea');
            btnEliminarTarea.dataset.idTarea= tarea.id;
            btnEliminarTarea.textContent = 'Eliminar';
            btnEliminarTarea.onclick = function () {
                confirmarEliminarTarea({...tarea});
            }

            opcionesDiv.appendChild(btnEstadoTarea);
            opcionesDiv.appendChild(btnEliminarTarea);

            contenedorTarea.appendChild(nombreTarea);
            contenedorTarea.appendChild(opcionesDiv);

            const listadoTareas = document.querySelector('#listado-tareas');
            listadoTareas.appendChild(contenedorTarea);
        });
    }

    function contadorTareas(tPendientes, tCompletadas) {
        limpiarContadorTareas();

        const total = tPendientes + tCompletadas;
        if (total === 0) return;
        const filtros = document.querySelector('.filtros-inputs');
        const contadorTareas = document.createElement('DIV');
        contadorTareas.classList.add('contador-tareas');
        contadorTareas.innerHTML = `<spam>Total: </spam>${valueRadioButton === '' ? total : valueRadioButton === '0' ? tPendientes : tCompletadas}`;
        filtros.appendChild(contadorTareas);

    }

    function limpiarContadorTareas() {
        const filtros = document.querySelector('.contador-tareas');
        if(!filtros) return;
        filtros.remove();
        // filtros.removeChild(filtros.lastElementChild);
    }

    function totalPendientes() {
        const totalPendientes = tareas.filter(tarea => tarea.estado === "0").length;
        const pendientesRadio = document.querySelector('#pendientes');

        if (totalPendientes === 0) {
            pendientesRadio.disabled = true;
        } else {
            pendientesRadio.disabled = false;
        }

        return totalPendientes;
    }

    function totalCompletadas() {
        const totalCompletadas = tareas.filter(tarea => tarea.estado === "1").length;
        const completasRadio = document.querySelector('#completadas');

        if (totalCompletadas === 0) {
            completasRadio.disabled = true;
        } else {
            completasRadio.disabled = false;
        }

        return totalCompletadas;
    }

    function mostrarFormulario(editar = false, tarea) {
        const modal = document.createElement('DIV');
        modal.classList.add('modal');
        modal.innerHTML = `
        <form class="formulario nueva-tarea">
        <legend>${editar ? 'Editar Tarea' : 'Agregar Tarea'}</legend>
        <div class="campo">
            <label for="tarea">Tarea:</label>
            <input
                type="text"
                id="tarea"
                name="tarea"
                placeholder="Ingrese la tarea" required
                value="${editar ? tarea.nombre : ''}"
            />
        </div>
        <div class="opciones">
            <input
                type="submit"
                class="submit-nueva-tarea"
                value="${editar ? 'Editar Tarea' : 'Guardar Cambios'}"
            />
            <button type="button" class="cerrar-modal">Cancelar</button>
        </div>
        </form>
        `;

        setTimeout(() => {
            const formulario = document.querySelector('.formulario');
            formulario.classList.add('animar');
        }, 0);

        modal.addEventListener('click', function (e) {
            e.preventDefault(); // Evitar que se envie el formulario por defecto al hacer click en el botón de submit

            if (e.target.classList.contains('cerrar-modal')) {
                const formulario = document.querySelector('.formulario');
                formulario.classList.add('cerrar');
                setTimeout(() => {
                    modal.remove();
                }, 500);
            } else if (e.target.classList.contains('submit-nueva-tarea')) {
                const nombreTarea = document.querySelector('#tarea').value.trim(); // Trim para quitar los espacios en blanco al inicio y al final

                if (nombreTarea === '') {
                    mostrarAlerta('La tarea no puede estar vacía', 'error', document.querySelector('.formulario legend'));
                    return;
                }

                if (editar) {
                    tarea.nombre = nombreTarea;
                    actualizarTarea(tarea);
                } else {
                    agregarTarea(nombreTarea);
                }
            }
        });

        document.querySelector('.dashboard').appendChild(modal);
    }

    // Muestra un mensaje en la interfaz
    function mostrarAlerta(mensaje, tipo, referencia) {
        // Prevenir que se muestre más de una alerta a la vez
        const alertaPrevia = document.querySelector('.alerta');
        if (alertaPrevia) {
            alertaPrevia.remove();
        }

        const alerta = document.createElement('DIV');
        alerta.classList.add('alerta', tipo);
        alerta.textContent = mensaje;

        // Insertar alerta
        // referencia.parentElement.insertBefore(alerta, referencia); // Insertar el elemento antes de la referencia
        referencia.parentElement.insertBefore(alerta, referencia.nextElementSibling); // Insertar el elemento después de la referencia

        // eliminar alerta
        setTimeout(() => {
            alerta.remove();
        }, 3000);

    }

    // Consultar el Servidor para añadir una tarea
    async function agregarTarea(tarea) {
        // Contruir la petición
        const datos = new FormData();
        datos.append('nombre', tarea);
        datos.append('proyectoId', obtenerIdProyectoURL());

        try {
            const url = 'http://localhost:3000/api/tarea';
            const respuesta = await fetch(url, {
                method: 'POST',
                body: datos
            });

            const resultado = await respuesta.json();

            mostrarAlerta(resultado.mensaje, resultado.tipo, document.querySelector('.formulario legend'));

            if (resultado.tipo === 'exito') {
                const modal = document.querySelector('.modal');
                setTimeout(() => {
                    modal.remove();
                }, 1500);

                // Agregar el objeto tarea al global de tareas
                const tareaObj = {
                    id: String(resultado.id),// Convertir el id a string
                    nombre: tarea,
                    estado: "0",
                    proyectoId: resultado.proyectoId
                }

                // tareas.push(tareaObj); // Agregar el objeto tarea al global de tareas
                tareas = [...tareas, tareaObj]; // Agregar el objeto tarea al global de tareas
                mostrarTareas();
            }

        } catch (error) {
            console.log(error);
        }
    }

    function cambiarEstadoTarea(tarea) {
        const nuevoEstado = tarea.estado === "1" ? "0" : "1";
        tarea.estado = nuevoEstado;
        actualizarTarea(tarea);

    }

    async function actualizarTarea(tarea) {
        const { id, estado, nombre } = tarea;

        const datos = new FormData();
        datos.append('id', id);
        datos.append('estado', estado);
        datos.append('nombre', nombre);
        datos.append('proyectoId', obtenerIdProyectoURL());

        // console.log([...datos]); // Leer el objeto FormData

        try {
            const url = `http://localhost:3000/api/tarea/actualizar`;

            const respuesta = await fetch(url, {
                method: 'POST',
                body: datos
            });
            const resultado = await respuesta.json();

            Swal.fire({
                title: resultado.respuesta.tipo === 'exito' ? 'Actualizado!' : 'Error',
                text: resultado.respuesta.mensaje,
                icon: resultado.respuesta.tipo === 'exito' ? 'success' : 'error',
                customClass: {
                    popup: 'popup-class'
                }
            });

            const modal = document.querySelector('.modal');
            if (modal) modal.remove();

            if (resultado.respuesta.tipo === 'exito') {

            tareas = tareas.map(tareaMemoria => { // map itera el arreglo de tareas y devuelve un nuevo arreglo con los elementos modificados
                if (tareaMemoria.id === id) {
                    tareaMemoria.estado = estado;
                    tareaMemoria.nombre = nombre;
                }
                return tareaMemoria; // Retornar el objeto tarea actualizado
            });
                filtrarTareas();
            }

        } catch (error) {
            console.log(error);
        }
    }

    function confirmarEliminarTarea(tarea) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "Esta tarea se eliminará permanentemente",
            icon: 'warning',
            customClass: {
                popup : 'popup-class'
            },
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, eliminar',
        }).then((result) => {
            if (result.isConfirmed) {
                eliminarTarea(tarea);
            }
        })
    }

    async function eliminarTarea(tarea) {
        const { id, estado, nombre } = tarea;

        const datos = new FormData();
        datos.append('id', id);
        datos.append('estado', estado);
        datos.append('nombre', nombre);
        datos.append('proyectoId', obtenerIdProyectoURL());

        try {
            const url = 'http://localhost:3000/api/tarea/eliminar';
            const respuesta = await fetch(url, {
                method: 'POST',
                body: datos
            });

            const resultado = await respuesta.json();

            Swal.fire({
                title: resultado.tipo === 'exito' ? 'Eliminado!' : 'Error',
                text: resultado.mensaje,
                icon: resultado.tipo === 'exito' ? 'success' : 'error',
                customClass: {
                    popup: 'popup-class'
                }
            });

            if (resultado.tipo === 'exito') {
                tareas = tareas.filter(tareaMemoria => tareaMemoria.id !== id); // Nos quedamos con los elementos que no tengan el id de la tarea a eliminar
                filtrarTareas(); // Actualizar el DOM
            }
        } catch (error) {
            console.log(error);
        }
    }

    function obtenerIdProyectoURL() {
        // const url = new URL(window.location.href);
        // const id = url.searchParams.get('id');
        // return id;
        // Leer datos de la URL
        const proyectoParams = new URLSearchParams(window.location.search); // Parámetros de la URL
        const proyecto = Object.fromEntries(proyectoParams); // Objeto con los parámetros de la URL
        return proyecto.id;
    }

    function limpiarTareas() {
        const listadoTareas = document.querySelector('#listado-tareas');
        // listadoTareas.innerHTML = ''; // Limpiar todo el contenido del elemento, pero de forma mas lenta
        // Mientras tenga elementos hijos, eliminar el primero.
        while (listadoTareas.firstChild) { // Limpiar todo el contenido del elemento, pero de forma más rápida
            listadoTareas.removeChild(listadoTareas.firstChild);
        }
    }

})();
