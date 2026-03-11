<h1>Inventario de Equipos</h1>

<a href="index.php?action=create">Nuevo equipo</a>

<table border="1">

<tr>

<th>ID</th>
<th>Tipo</th>
<th>Marca</th>
<th>Modelo</th>
<th>Serial</th>
<th>Asignado a</th>
<th>Acciones</th>

</tr>

<?php while($e=$equipments->fetch_object()): ?>

<tr>

<td><?=$e->id?></td>
<td><?=$e->type?></td>
<td><?=$e->brand?></td>
<td><?=$e->model?></td>
<td><?=$e->serial_number?></td>
<td><?=$e->assigned_to?></td>

<td>

<a href="index.php?action=edit&id=<?=$e->id?>">Editar</a>

<a href="index.php?action=delete&id=<?=$e->id?>">Borrar</a>

</td>

</tr>

<?php endwhile; ?>

</table>