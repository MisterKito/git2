<link rel="stylesheet" href="style.css">
<a href="index.php">Acceuil</a>
<form action="" method="post">
    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom">
    <button class="btnAdd" type="submit">Valider</button>
    <buton class="btnDelete" type="reset">Annuler</button>
</form>
<?php
if(isset($_post['nom'])){
    echo $_post['nom'];
}
?>