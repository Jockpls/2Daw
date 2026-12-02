## Contesta brevemente y justifica cada respuesta. Cada cuestión vale 0,5 puntos.
1. ¿Puede Turismo acceder directamente a la propiedad matricula declarada en Vehiculo? ¿Cómo puede
consultarla sin modificar la clase padre?
 - No puede acceder a ella ya que es una propiedad privada, puede acceder a ella al ser declarada en el constructor en invocando el constructor padre en su propio constructor

2. ¿Puede Turismo acceder directamente a precioDia? ¿Puede hacerlo el código externo de prueba.php?
Explica la diferencia entre private, protected y public. 
 - Puede acceder a ella porque es una propiedad protegida, aunque solo puede acceder ella, desde prueba.php no se puede.
 - Una propiedad o métodos privados solo pueden ser accedidos por la clase en los que se definen.
 - Una propiedad o métodos protegidos solo pueden ser accedidos por la clase que los define y sus hijos.
 - Una propiedad o métodos públicos son accesibles por todos las clases que la hereden o desde el código externo, 

3. ¿Se puede crear un objeto directamente con new Vehiculo(...)? ¿Puede Turismo sobrescribir
resumen()? Explica qué elemento del código determina cada respuesta.
 - No se puede excribir porque es una clase abstracta, es decir no la puedo instanciar, solo puedo heredar de ella. Cuando hablamos de métodos abstractos, quiere decir que ese método debe declararse de forma obligada por los hijos de la clase.
 - En el caso de resumen() no se puede modificar, ya que es un método que se ha declarado como "final", eso quiere decir que puedo heredarlo pero no puedo modificarlo de ninguna manera.

4. Considera este fragmento:
### $a = new Turismo('4444DDD', 40.0, false);
 - Creamos un objeto de clase turismo.

### $b = $a;
 - Clonamos la dirección de memoria del objeto $a. 

### $c = clone $a;
 - Clonamos el objeto $a.
 - 
Indica el resultado de $a === $b, $a === $c y $a == $c inmediatamente después de esas líneas. Si
existiera un método público que modificase una propiedad escalar de $b, ¿se observaría el cambio
mediante $a? ¿Y mediante $c? No necesitas implementar ese método.
 - Si modificamos $b, al ser una copia de la dirección de memoria de $a se modificarían los datos de los dos objetos.
 - Si modificamos $c, al ser un clon del objeto y no de la dirección de memoria, no modificaría $a, ya que son objetos distintos, aunque tengan las mismas propiedades-  