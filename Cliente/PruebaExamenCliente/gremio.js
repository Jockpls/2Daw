// Misiones del tablón del gremio.
// Cada misión tiene un título, la plata que paga y una descripción.
const misiones = [
  { titulo: "Recoger hierbas en el bosque de Fittoa", plata: 2, descripcion: "La curandera de la aldea necesita hierbas medicinales." },
  { titulo: "Escoltar un carro hasta Roa", plata: 4, descripcion: "Un mercader teme a los bandidos del camino." },
  { titulo: "Buscar piedras mágicas en la cueva", plata: 5, descripcion: "Las piedras brillan en la oscuridad. Llevar antorcha." },
  { titulo: "Cazar lobos de los colmillos", plata: 7, descripcion: "Una manada ataca el ganado de las aldeas." },
  { titulo: "Acompañar a una niña noble a Roa", plata: 12, descripcion: "Se busca escolta con paciencia. Mucha paciencia." },
  { titulo: "Abatir un dragón rojo", plata: 45, descripcion: "Solo para aventureros de mucha experiencia." },
];

const botonTema = document.querySelector("#tema");
const formulario = document.querySelector("#formulario");
const registro = document.querySelector("#registro");
const tablon = document.querySelector("#tablon");
const campoPueblo = document.querySelector("#pueblo");
const ficha = document.querySelector("#ficha");
const listaMisiones = document.querySelector("#misiones");
const pergamino = document.querySelector("#pergamino");
const listaCompletadas = document.querySelector("#completadas");
const bolsa = document.querySelector("#bolsa");
const retirarse = document.querySelector("#retirarse");
const campos = document.querySelectorAll("input, select");
const patronPueblo = /^[A-ZÁÉÍÓÚÑ][a-záéíóúñ]{2,19}$/;

if(localStorage.getItem("tema") === "oscuro"){
  document.body.classList.add("oscuro")
}

 botonTema.addEventListener("click", () => {
  document.querySelector("body").classList.toggle("oscuro")
  if (document.body.classList.contains("oscuro")){
    localStorage.setItem("tema", "oscuro")
  } else{
    localStorage.setItem("tema", "claro")
    }
  })

/*
botonTema.addEventListener("click", () => {
    const oscuro = document.body.classList.toggle("oscuro");
    localStorage.setItem("tema", oscuro ? "oscuro" : "claro");
    }
  );
*/

const aventureroGuardado = localStorage.getItem("aventurero")
let aventurero = aventureroGuardado === null ? null : JSON.parse(aventureroGuardado);

const completadasGuardadas = localStorage.getItem("completadas");
let completadas = completadasGuardadas === null ? misiones.map(() => false) : JSON.parse(completadasGuardadas);

function comprobar(campo){
  const error = campo.closest("p").querySelector(".error");

  if (campo.validity.valueMissing){
    error.textContent = "Este campo es obligatorio";
  }else if (campo === campoPueblo && !patronPueblo.test(campo.value)){
    error.textContent = "La primera letra debe ser una mayúscula, solo letras, mínimo 3 y máximo 20";
  } else {
    error.textContent = "";
  }
}


function pintar(){
  if(aventurero === null){
    registro.classList.remove("oculto");
    tablon.classList.add("oculto");
    return; //Ese return corta la ejecución, si no, sigue el resto del script
  }

  registro.classList.add('oculto');
  tablon.classList.remove('oculto');

  const {nombre, raza, pueblo} = aventurero;
  ficha.textContent = `${nombre} - ${raza} - ${pueblo}`

  for (let item of listaMisiones.querySelectorAll("li")){item.remove()}
  listaCompletadas.replaceChildren(); //Es otra forma de borrar, también se podría usar en caso de cambiar algo 


  
  for (let i = 0; i < misiones.length; i++){
    const item = document.createElement("li");
    item.textContent = `${misiones[i].titulo} - ${misiones[i].plata} monedas de plata`;

    item.addEventListener("mouseenter", () =>{
      pergamino.textContent = `${misiones[i].descripcion}`
    })

    item.addEventListener("mouseleave", () =>{
      pergamino.textContent = `Pasa el ratón por una misión para leerla.`
    })

    if(!completadas[i]){
        const botonCompletar = document.createElement("button");
        botonCompletar.textContent = "Completar"
        
        botonCompletar.addEventListener("click", () => {
          botonCompletar.classList.add("oculto");
          completadas[i] = true;
          guardar();
          pintar();
        })
      item.append(botonCompletar);
    }
    listaMisiones.append(item);
  }

  let plata = 0;

  for (let j = 0; j < misiones.length; j++){
    if (completadas[j]){
      const fila = document.createElement("tr");

      const columna1 = document.createElement("td");
      columna1.textContent = misiones[j].titulo;
      
      const columna2 = document.createElement("td");
      columna2.textContent = misiones[j].plata;
      
      plata += misiones[j].plata;
      fila.append(columna1, columna2);
      listaCompletadas.append(fila);
  }}

    bolsa.textContent = `${plata} monedas de plata`

}
pintar();

function guardar(){
  localStorage.setItem("aventurero", JSON.stringify(aventurero));
  localStorage.setItem("completadas", JSON.stringify(completadas));
}

formulario.addEventListener("submit", (evento) => {
  evento.preventDefault();

  for (const campo of campos){
    comprobar(campo);
  }

  if(!formulario.checkValidity() || !patronPueblo.test(pueblo.value))return;
    aventurero = Object.fromEntries(new FormData(formulario));
    
    guardar();
    pintar();

    formulario.reset();
  }
)

retirarse.addEventListener("click", () => {
  if(!confirm("¿Seguro que te quieres retirar?")) return;
  aventurero = null;
  completadas = misiones.map(() => false);

  guardar();
  pintar();
})