// Aventura de Super Mario
//
// SweetAlert2: la librería de los avisos de la página. Se importa como un
// módulo desde jsDelivr, con la versión fijada. Swal.fire({...}) abre un aviso.
import Swal from "https://cdn.jsdelivr.net/npm/sweetalert2@11.26.24/+esm";

//Esto va a entrar en el examen!!
//El segundo option no va a cargar hasta que el primero no haga la petición a la API

//Primero pido los tipos a la BBDD y creo una opción por cada uno, siempre la primera será "Escoge un tipo"

const selectTipo = document.querySelector("#tipoPersonaje");
const selectPersonaje = document.querySelector("#seleccionarPersonaje");
const botonAnadir = document.querySelector("#agregarPersonaje");
const equipo = document.querySelector("#personajesSeleccionados");
const table = document.querySelector("#tablaAventuras");
const campoMundo = document.querySelector("#nombreMundo");
const formulario = document.querySelector("#aventuraForm");



//definimos los personajes para cuando se los pedimos la primera vez al servidor ya tenerlos guardados
let personajes = [];

//Vamos a guardar los heroes y los enemigos que se pueda acceder desde todo mi código
let heroe1 = null;
let heroe2 = null;
let enemigo = null;

//Va a entrar en el examen una tabla

async function cargarTipos() {
    try {
        const respuesta = await fetch("/api/mario/tipos.php");
        //La api contesta en JSON también con los errores: se leen antes de mirar el ok
        const datos = await respuesta.json();
        if(!respuesta.ok){
            throw new Error(datos.error);    
        }
        //Comprobar qué es lo que te va a devolver
        //datos es un array de cadenas: ["Heroe", "Enemigo"]
        for (const tipo of datos){
            const opcion = document.createElement("option");
            opcion.textContent = tipo;  
            opcion.value = tipo; //hay que rellenar también la propiedad html value
            selectTipo.append(opcion);
        }

    } catch (error) {
        Swal.fire({
            icon: "error",
            title: "No se han podido cargar los tipos", 
            text: error.message
        })
    }
}

cargarTipos();


//Cargamos personajes que dependen de tipo
async function cargarPersonajes() {
    //Primero vaciamos al desplegable
    selectPersonaje.replaceChildren();
    
    const primeraOpcion = document.createElement("option")
    primeraOpcion.value = "";
    primeraOpcion.textContent = "Elige un personaje";
    selectPersonaje.append(primeraOpcion);

    //Comprobamos que tipo de personaje ha elegido
    if(selectTipo.value === ""){
    return;    
    }
    try {
        const respuesta = await fetch(`/api/mario/personajes.php?tipo=${selectTipo.value}`);
        //La api de personajes.php también devuelve errores en JSON
        const datos = await respuesta.json();

        if(!respuesta.ok){
            throw new Error(datos.error);
            
        }
        personajes = datos; //Aquí cargamos todos los datos de personajes para usarlos más alante


        //Aquí usamos para crear las opciones del select
        for (const personaje of datos){
            const opcion = document.createElement("option");
            opcion.value = personaje.nombre;
            opcion.textContent = personaje.nombre;
            selectPersonaje.append(opcion)
        }

    } catch (error) {
        Swal.fire({
            icon: "error",
            title: "No se han podido cargar los personajes", 
            text: error.message
        })
    }    
}

selectTipo.addEventListener("change", cargarPersonajes);

//Vamos a añadir el equipo los personajes

function pintarEquipo(){
    equipo.replaceChildren();
    
    //Para pintar un equipo necesitamos tener los personajes ya añadidos
    for (const pers of [heroe1, heroe2, enemigo]){
        if(pers === null){
            continue; //Continua con la siguiente iteración del for
        }
        const tarjeta = document.createElement("div");
        tarjeta.classList.add("tarjeta");
        const imagen = document.createElement("img");
        imagen.src = `img/${pers.imagen}`;
        imagen.alt = pers.nombre;

        const nombre = document.createElement("p");
        nombre.textContent = pers.nombre;

        tarjeta.append(imagen, nombre);

        equipo.append(tarjeta);
    }
}


//Tenemos que añadir los personajes antes de pintarlos
function addPersonajes(){
    const nombre = selectPersonaje.value;
    if(nombre === ""){
        Swal.fire({
            icon: "error",
            title: "Falta el personaje", 
            text: "Elige un personaje primero"
        })
        return;
    }

    const addPersonaje = personajes.find((p) => p.nombre === nombre);
    if(addPersonaje.tipo === "Héroe"){
        if(heroe1 === null){
            heroe1 = addPersonaje;
        } else if(heroe1.nombre === nombre){
            Swal.fire({
                icon: "warning",
                title: "Ese ya está", 
                text: 'No repitas '
                })
            return;
        } else if (heroe2 === null){
            heroe2 = addPersonaje;
        } else {//ya están los dos heroes completos
            Swal.fire({
                icon: "warning",
                title: "Equipo de heroes completos", 
                text: 'Ya hay dos heroes'
                })
            return;
        }
    } else { //aqui ya se que es un enemigo, solo hay dos tipos de personaje
        if(enemigo === null){
            enemigo = addPersonaje
        } else {
                    Swal.fire({
            icon: "warning",
            title: "Ya hay un enemigo", 
            text: 'Solo puede haber un enemigo'
            })
            return;
        }
    }
    pintarEquipo();
}

botonAnadir.addEventListener("click", addPersonajes);


async function cargarAventuras() {
    try {
        const respuesta = await fetch("/api/mario/aventuras.php");
        const datos = await respuesta.json();

        if(!respuesta.ok){
            throw new Error(datos.error);
        }

        table.replaceChildren();

        for (const aventura of datos){
            const fila = document.createElement("tr");
            
            const mundo = document.createElement("td");
            mundo.textContent = aventura.nombreMundo;
            
            const heroes = document.createElement("td");
            heroes.textContent = `${aventura.heroe1} y ${aventura.heroe2}`;

            const enemigo = document.createElement("td");
            enemigo.textContent = aventura.enemigo;

            //Tendremos en cada fila un boton de borrar la aventura
            const celdaBoton = document.createElement("td");
            const boton = document.createElement("button");
            boton.textContent = "Eliminar";
            boton.classList.add("eliminar");
            console.log("esto es una pista para el delete");
            
            //boton.addEventListener("Click", eliminarAventura);
            boton.addEventListener("click", () => eliminarAventura(aventura)); //No puedo pasar una función con parametros peri sí un arrow function que recoja la funcion con parametro
            
            celdaBoton.append(boton);
            fila.append(mundo, heroes, enemigo, celdaBoton);
            table.append(fila);
        }

    } catch (error) {
        Swal.fire({
            icon: "error",
            title: "No se han podido cargar las aventuras", 
            text: error.message
        })
    }
}

cargarAventuras();


async function eliminarAventura(aventura) { //recibe todo el elemento
        const respuestaBorrar = await Swal.fire({
            icon: "warning",
            title: "¿Seguro que quieres borrar la aventura?", 
            text: `Se va a eliminar: ${aventura.nombreMundo}: ${aventura.heroe1} y ${aventura.heroe2} y ${aventura.enemigo}`,
            showCancelButton: true,
            confirmButtonText: "Sí, eliminar",
            CancelButtonText: "Cancelar"
        });
        if(!respuestaBorrar.isConfirmed){
            return;
        }

        try {
            const respuesta = await fetch(`/api/mario/aventuras.php?id=${aventura.id}`, {
                method: "DELETE"
            })

            const datos = respuesta.json();
            if(!respuesta.ok){
                throw new Error(datos.error);
            }

        Swal.fire({
            icon: "success",
            title: "Aventura eliminada :<", 
            text: datos.mensaje
        })

        cargarAventuras();

        } catch (error) {
            Swal.fire({
                icon: "error",
                title: "No se ha podido borrar.", 
                text: 'Algo habrás hecho'
            })
        }
}

//Vamos a iniciar una nueva aventura :3, guardar los datos del formuilario en la BBDD
async function iniciarAventura(evento){
    evento.preventDefault();

    if(campoMundo.value.length < 5){
        Swal.fire({
            icon: "error",
            title: "Nombre demasiado corto", 
            text: 'El nombre del mundo tiene que ser de al menos 5 caracteres'
        })
        return;
    }

    if(heroe1 === null || heroe2 === null || enemigo === null ){
        Swal.fire({
            icon: "error",
            title: "Faltan personajes.", 
            text: 'Debes añadir dos heroes y un enemigo'
        })
        return;
    }
    //vamos a contruir el BODY de nuestra petición, los datos que quiero enviar a mi servidor
    const aventura = {
        nombreMundo: campoMundo.value,
        heroe1: heroe1.nombre,
        heroe2: heroe2.nombre,
        enemigo: enemigo.nombre
    };
    try {
        const respuesta = await fetch("/api/mario/aventuras.php", {
            method: "POST",
            headers: { "Content-Type": "application/json"},
            body: JSON.stringify(aventura),
        })
        
        const datos = await respuesta.json();
        if(!respuesta.ok){
            throw new Error(datos.error);
        }        

        Swal.fire({
            icon: "success",
            title: "Aventura guardada!", 
            text: `${datos.nombreMundo}: ${datos.heroe1} y ${datos.heroe2} contra ${datos.enemigo}`,
        })
    
        formulario.reset();
        cargarPersonajes();
        heroe1 = null;
        heroe2 = null;
        enemigo = null;
        pintarEquipo();
        cargarAventuras();

    } catch (error) {
        Swal.fire({
            icon: "error",
            title: "Faltan personajes.", 
            text: 'Debes añadir dos heroes y un enemigo'
        })
    }

    formulario.reset();
    cargarPersonajes();
    heroe1 = null;
    heroe2 = null;
    enemigo = null;
    pintarEquipo();
}


formulario.addEventListener("submit", iniciarAventura);


