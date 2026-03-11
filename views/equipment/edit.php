<h1>Editar equipo</h1>

<form action="index.php?action=update" method="POST">

<input type="hidden" name="id" value="<?=$equipment->id?>">

Tipo
<input type="text" name="type" value="<?=$equipment->type?>" required>

Marca
<input type="text" name="brand" value="<?=$equipment->brand?>">

Modelo
<input type="text" name="model" value="<?=$equipment->model?>">

Número de serie
<input type="text" name="serial" value="<?=$equipment->serial_number?>" required>

Asignado a
<input type="text" name="assigned" value="<?=$equipment->assigned_to?>">

<button type="submit">Actualizar</button>

</form>