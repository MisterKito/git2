<link rel="stylesheet" href="style.css">
<a href="add.php" class="btnAdd">Nouveau</a>

<table>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th colspan="2">Action</th>
    </tr>

    <?php foreach ($liste as $lt) { ?>
        <tr>
            <td><?php echo $lt['id']; ?></td>
            <td><?php echo $lt['nom']; ?></td>
            <td><a href="edit.php?id=<?php echo $lt['id']; ?>" class="btnEdit">Modifier</a></td>
            <td><a href="delete.php?id=<?php echo $lt['id']; ?>" class="btnDelete">Supprimer</a></td>
        </tr>
    <?php } ?>
</table>