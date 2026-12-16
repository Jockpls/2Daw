import Swal from "https://cdn.jsdelivr.net/npm/sweetalert2@11.26.24/+esm";

const tablaCombates = document.querySelector("#tablaCombates");
const selectPais = document.querySelector("#pais");
const selectPersonaje = document.querySelector("#personaje");
const botonComenzarCombate = document.querySelector("#comenzarCombate");
const seleccion = document.querySelector("#seleccion");
const combate = document.querySelector("#combate");
const formRonda = document.querySelector("#ronda");
const imgJugador = document.querySelector("#imgJugador");
const imgOponente = document.querySelector("#imgOponente");
const nombreJugador = document.querySelector("#nombreJugador");
const nombreOponente = document.querySelector("#nombreOponente");
const campoNumero = document.querySelector("#numero");
const resultadoTexto = document.querySelector("#resultadoTexto");
const marcador = document.querySelector("#marcador");
//const  = document.querySelector("#");
//const  = document.querySelector("#");
//const  = document.querySelector("#");

let jugador = null;
let oponente = null;
let ganador = null;

let rondasJugador = 0;
let rondasOponente = 0;

async function seleccionPais() {
    try {
        const respuesta = await fetch("/api/torneo/paises.php")

        const datos = await respuesta.json();
        if(!respuesta.ok){
            throw new Error(datos.error);
            }

        for (const country of datos){
            const opcion = document.createElement("option");
            opcion.value = country.id;
            opcion.textContent = country.nombre;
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

seleccionPais();


async function cargarPersonajes() {
    selectPersonaje.replaceChildren();

    const primera = document.createElement("option");
    primera.value = "";
    primera.textContent = "Elige un luchador";

    selectPersonaje.append(primera);
    
    if (selectPais.value === ""){
        return;
    }

    try {
        const respuesta = await fetch(`/api/torneo/personajes.php?pais_id=${selectPais.value}`)

        const datos = await respuesta.json();
        if(!respuesta.ok){
            throw new Error(datos.error);
            }

        for (const character of datos){
            const opcion = document.createElement("option");
            opcion.value = character.id;
            opcion.textContent = character.nombre;

            selectPersonaje.append(opcion);
        }

    } catch (error) {
        Swal.fire({
            icon: "error",
            title: "No se han podido cargar los personajes", 
            text: error.message
        })       
    }
}

selectPais.addEventListener("change", cargarPersonajes);

function mostrarCombate(){
    imgJugador.src = `img/${jugador.imagen}`;
    imgJugador.alt = jugador.nombre;
    nombreJugador.textContent = jugador.nombre;

    imgOponente.src = `img/${oponente.imagen}`;
    imgJugador.alt = oponente.nombre;
    nombreOponente.textContent = oponente.nombre;

    combate.classList.remove("oculto");
    seleccion.classList.add("oculto");
    formRonda.classList.remove("oculto");
}

async function comenzarCombate() {
    if ( selectPais.value === "" || selectPersonaje.value === ""){
        Swal.fire({
            icon: "error",
            title: "Faltan campos por rellenar", 
            text: "Debes elegir un país y un personaje"
        })       
    }
    
    try {
        const respuesta = await fetch("/api/torneo/personajes.php")

        const datos = await respuesta.json();
        if(!respuesta.ok){
            throw new Error(datos.error);
            }
        
        const idJugador = selectPersonaje.value;
        jugador = datos.find( p => p.id === Number(idJugador))

        const posibles = datos.filter(p => p.id !== Number(idJugador));

        const posicion = Math.floor(Math.random() * posibles.length);
        oponente = posibles[posicion];

        mostrarCombate();
        
    } catch (error) {
        Swal.fire({
            icon: "error",
            title: "No se ha podido iniciar el combate", 
            text: error.message
        })
    }
}

botonComenzarCombate.addEventListener("click", comenzarCombate)


function terminarCombate(){
    formRonda.classList.add("oculto");
    seleccion.classList.remove("oculto");
    //guardarCombate();
}

function jugarRonda(evento) {
    evento.preventDefault();

    const marcado = document.querySelector('input[name="eleccion"]:checked');
    const jugada = marcado.value;
    const numero = Number(campoNumero.value);

    const numeroOponente = Math.floor(Math.random() * 5) + 1;
    const suma = numero + numeroOponente;
    let paridad = "";

    if(suma%2 === 0){
        paridad = "pares";
    } else {
        paridad = "nones";
    }
    
    if (paridad === jugada){
        rondasJugador++;
        resultadoTexto.textContent = "Ha ganado el jugador";
    } else {
        rondasOponente++;
        resultadoTexto.textContent = "Ha ganado el oponente";
    }
    marcador.textContent = `Jugador: ${rondasJugador} | Oponente: ${rondasOponente}`;
    formRonda.reset();

    if (rondasJugador === 2){
        ganador = jugador;
        terminarCombate();
    } else if(rondasOponente === 2){
        ganador = oponente;
        terminarCombate();
    }
}

formRonda.addEventListener("submit", jugarRonda);

async function cargarHistorial() {
    tablaCombates.replaceChildren();

    try {
        const respuesta = await fetch("/api/torneo/combates.php")

        const datos = await respuesta.json();
        if(!respuesta.ok){
            throw new Error(datos.error);
        }

        for (const game of datos){
            const fila = document.createElement("tr");
            
            const fecha = document.createElement("td");
            fecha.textContent = game.fecha;

            const celdaJugador = document.createElement("td"); 
            celdaJugador.textContent = game.jugador;
            
            const celdaOponente = document.createElement("td"); 
            celdaOponente.textContent = game.oponente;
            
            const celdaGanador = document.createElement("td"); 
            celdaGanador.textContent = game.ganador;
            
            const celdaRevancha = document.createElement("td");
            const botonRevancha = document.createElement("button"); 
            botonRevancha.classList.add("revancha")
            botonRevancha.textContent = "Revancha";
            celdaRevancha.append(botonRevancha);

            const celdaEliminar = document.createElement("td");
            const botonEliminar = document.createElement("button");
            botonEliminar.textContent = "Eliminar";
            celdaEliminar.append(botonEliminar);

            fila.append(fecha, celdaJugador, celdaOponente, celdaGanador, celdaRevancha, celdaEliminar);
            tablaCombates.append(fila);
        }

    } catch (error) {
        Swal.fire({
            icon: "error",
            title: "No se ha podido cargar el historial", 
            text: error.message
        })
    }
}
cargarHistorial();