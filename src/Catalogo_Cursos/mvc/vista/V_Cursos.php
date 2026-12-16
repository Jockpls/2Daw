<?php
namespace mvc\vista;

use mvc\vista\Vista;

class V_Cursos extends Vista {
    public function generarSalida(mixed $datos = null): void
    {
        $this->inicioHtml('Catalogo de Cursos');
        ?>
        <form action="index.php" method="GET">
            <input type="hidden" name="idp" value="cursos">
            <label for="q"> Buscar por título</label>
            <input id="q" name="q" type="search" value="<?= $this->escapar($datos["busqueda"]) ?>">
            <button type="submit">Buscar</button>
        </form>
        <p>Libros encontrados: <?= count($datos['cursos']) ?></p>
        <?php if ($datos["cursos"] === []): ?>
            <p>No hay libros que coincidan con la búsqueda.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>Título</th><th>Nivel</th><th>Duración</th><th>Mostrar más</th></tr></thead>
                <tbody>
                <?php foreach ($datos["cursos"] as $curso): ?>
                    <tr>
                        <td><?= $this->escapar($curso['titulo']) ?></td>
                        <td><?= $this->escapar($curso['nivel']) ?></td>
                        <td><?=$this->escapar($curso['horas']) ?></td>
                        <td><a href="index.php?idp=curso&amp;id=<?= $curso['id'] ?>">Ver detalle</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif;
            $this->finHtml();
    }
}