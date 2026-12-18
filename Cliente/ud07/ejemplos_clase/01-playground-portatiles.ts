/*
  Ejemplo 01 · De TypeScript a JavaScript
  Se escribe y se ejecuta en https://www.typescriptlang.org/es/play/
  El Playground no guarda archivos: el código se copia aquí para conservarlo.
*/

const centro = "IEWS. GC";
console.log(`Portatiles del ${centro}`);

//función con tipos

function ficha(codigo:string, disponible:boolean): string{
    return disponible ? `${codigo} - disponible` : `${codigo} - prestado`;
}

console.log(ficha("GC-01", true));
console.log(ficha("GC-02", false));

//nos imaginamos que cometemos un error
console.log(ficha("GC-3", 'no'));

//definimos una función con argumentos opcionales.
function fichaOpcional(codigo:string, alumno?: string): string {
    if (alumno === undefined){
        return `${codigo} - disponible`
    }
    return `${codigo} - lo tiene ${alumno}`;
} 


console.log(fichaOpcional("GC-3"));
console.log(fichaOpcional("GC-4", "Carmen"));


//Usamos la inferencia para aplicar un tipo a una variable
let disponibles = 3;


//Arrays
const prestados: string[] = [];
prestados.push("GC-02");
prestados.push("GC-07");

function mostrarTodos(codigos: string[]): void{
    for (const codigo of codigos){
        console.log(`Prestado: ${codigo}`)
    }
}

mostrarTodos(prestados);

const baterias = [80, 40, 100, 20];
const bajas = baterias.filter( b => b < 50);
console.log(`Portatiles con poca batería: ${bajas.length}`);


//Errores que no va a permitir
disponibles = "cinco";
prestados.push(12);
console.log(ficha(gc45))