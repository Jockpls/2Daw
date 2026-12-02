//Vamos a editar y borrar con Put y Deleta

const resultado = document.querySelector("#resultado");
const campoNombre = document.querySelector("#nombre");
const campoId = document.querySelector("#id");
const lista = document.querySelector("#lista");
const botonPrestar = document.querySelector("#prestar");
const botonBorrar = document.querySelector("#borrar");


function limpiarLista(){
    const items = lista.querySelectorAll("li");
    for (const item of items){
        item.remove();
    }
}

//Comprobar accediendo desde localhost lo que vas a recibir y el acceso desde la api
async function cargarLista() {
    try {
        const respuesta = await fetch("/api/portatiles.php"); //Se usa GET por defecto
        //Primero JSON y después el OK, si algo falla, portatiles.php manda
        //{error: "..."} un json con el motivo del fallo, y eso es lo que mostramos
        const datos = await respuesta.json();
        if(!respuesta.ok){
            throw new Error(datos.error)
        }
        //Lo primero es vaciar la lista anterior, si es que había algo
        limpiarLista();

        //Cargamos los elementos de la BBDD
        for (const portatil of datos){
            const li = document.createElement("li");
            li.textContent = `${portatil.id} - ${portatil.codigo} - ${portatil.modelo} - ${portatil.estado}`;
            lista.append(li);
        }
    
    } catch (error) {
        resultado.textContent = `No se ha podido mostrar la lista. ${error.message}`;
    }
}

cargarLista();


//Vamos a prestar un portatil con PUT

async function prestar() {
    //Comprobar que los campos vienen correctos
    
    //Después hacemos el cambio en la BBDD
    const cambios = {estado: "prestado", prestado_a: campoNombre.value}
    try{
    const respuesta = await fetch(`/api/portatiles.php?id=${campoId.value}`,
        {
            method: "PUT",
            headers: {"Content-type": "application/json"},
            body: JSON.stringify(cambios)
        })
    //Se lee el JSON antes de mirar ok; si algo falla, portatiles.php nos manda el error
    const datos = await respuesta.json(); //comprobamos que nos ha ocntestado el servidor de estos cambuis
    
    if(!respuesta.ok){
        throw new Error(datos.error);
    }

    //Mostramos los datos de la BBDD, no los de mi formulario
    resultado.textContent = `${datos.codigo} prestado a ${datos.prestado_a}`;
    cargarLista();
    } catch(error){
        resultado.textContent = `Error. ${error.message}`
    }

}

botonPrestar.addEventListener("click", prestar);


//Vamos a BORRAR un elemento con DELETE

async function borrar() {
    //Cuando voy a eliminar algo de la BBDD tengo que pedir confirmación
    if(!confirm(`¿Seguro que quieres borrar el portatil ${campoId.value}`)){return;}
    try {
        const respuesta = await fetch(`/api/portatiles.php?id=${campoId.value}`,
            {
                method: "DELETE"
            });
        const datos = await respuesta.json();

        if(!respuesta.ok){
            throw new Error(datos.error)
        }
        console.log(datos);
        
        resultado.textContent = datos.mensaje;
        cargarLista();

    } catch (error) {
        resultado.textContent = `Error. ${error.message}`
    }
}

botonBorrar.addEventListener("click", borrar);

