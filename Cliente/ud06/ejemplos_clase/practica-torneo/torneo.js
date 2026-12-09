// Torneo de pares o nones
//
// SweetAlert2: la librería de los avisos de la página. Se importa como un
// módulo desde jsDelivr, con la versión fijada. Swal.fire({...}) abre un aviso.
import Swal from "https://cdn.jsdelivr.net/npm/sweetalert2@11.26.24/+esm";


const formulario = document.querySelector("#ronda");
const selectPais = document.querySelector("#pais");
const personaje = document.querySelector("#personaje");
const comenzarCombate = document.querySelector("#comenzarCombate");
const combate = document.querySelector("#combate");
//const  = document.querySelector("#");
//const  = document.querySelector("#");
//const  = document.querySelector("#");
//const  = document.querySelector("#");
//const  = document.querySelector("#");

let jugador = null;
let oponente = null;

let rondasJugador = 0;
let rondasOponente = 0;


//Cargar países

async function cargarPaises() {
    try {
        const respuesta = await fetch("/api/torneo/paises.php")

        const datos = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(datos.error);
        }

        for (const pais of datos){
            const opcion = document.createElement("option");
            opcion.value = pais.id;
            opcion.textContent = pais.nombre;

            selectPais.append(opcion);
        }

    } catch (error) {
        Swal.fire({
            icon: "error",
            title: "No se han podido cargar los paises", 
            text: error.message
        })
    }
    
}


cargarPaises();