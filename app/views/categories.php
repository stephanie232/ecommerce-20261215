<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catégories</title>
</head>
<body>

    <h1>Liste des catégories</h1>

    <?php foreach ($categories as $categorie) { ?>

        <p>
            <?= htmlspecialchars($categorie['nom']) ?>
        </p>

    <?php } ?>

</body>
</html>