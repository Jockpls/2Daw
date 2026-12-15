<?php
namespace Biblioteca_MVC\mvc\vista;

class V_Libros extends Vista {
    public function generaSalida(mixed $datos = null): void {
        $this->inicioHtml('Catálogo de libros');
        ?>
        <form action="index.php" method="get">
            <input type="hidden" name="idp" value="libros">
            <label for="q">Buscar por título</label>
            <input id="q" name="q" type="search" value="<?= $this->escapar($datos['busqueda']) ?>">
            <button type="submit">Buscar</button>
        </form>
        <p>Libros encontrados: <?= count($datos['libros']) ?></p>
        <?php if ($datos['libros'] === []): ?>
            <p>No hay libros que coincidan con la búsqueda.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>Título</th><th>Autor</th><th>Ficha</th></tr></thead>
                <tbody>
                <?php foreach ($datos['libros'] as $libro): ?>
                    <tr>
                        <td><?= $this->escapar($libro['titulo']) ?></td>
                        <td><?= $this->escapar($libro['autor']) ?></td>
                        <td><a href="index.php?idp=libro&amp;id=<?= $libro['id'] ?>">Ver detalle</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif;
        $this->finHtml();
    }
}
