 <?php
require '/home/bouchrarmz/Downloads/veillehub-front-6b255138c046c572778752/veillehub-front/config/database.php';
$req='SELECT sujets.id ,sujets.titre, sujets.Catgorie, sujets.Difficulte , formateurs.Nom_prenom from sujets LEFT join formateurs ON sujets.Formateur_id = formateurs.id';
$sujets = $pdo->query($req)->fetchAll();

?> 
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sujets · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
 
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Sujets de veille</h1>
        <p class="subtitle">Les sujets proposés par l'équipe pédagogique.</p>
    </div>
    <a class="btn" href="../sujets/create.php">+ Ajouter un sujet</a>
</div>

<!-- Message de succès -->
 <?php if(isset($_GET['message']) && $_GET['message']==='ajout') {?>
<div class="alert alert-success">Le sujet a bien été enregistré.</div>
<?php } ?>
<?php
if (isset($_GET['message']) && $_GET['message'] === 'erreur') {
?>
<div class="alert alert-error">Ce sujet a déjà été présenté : il ne peut pas être supprimé.</div>
<?php } ?>
<!-- Tableau des sujets -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Difficulté</th>
                <th>Proposé par</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <?php foreach ($sujets as $sujet):?>
                <td><?= $sujet['titre']?></td>
                <td><span class="badge"><?= $sujet['Catgorie']?></span></td>
                <?php
[$classeBadge, $texteDifficulte] = match ((int) $sujet["Difficulte"]) {
    1 => ["badge-green", "Facile"],
    2 => ["badge-yellow", "Moyen"],
    3 => ["badge-red", "Difficile"],
    default => ["badge-gray", "Inconnue"]
};
?>
                <td>
    <span class="badge <?= $classeBadge ?>">
        <?= $texteDifficulte ?>
    </span>
</td>
                <td><?= $sujet['Nom_prenom']?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../sujets/edit.php?id=<?= $sujet['id']?>">Modifier</a>
                    <form method="post" action="DELETE.php">
                        <input type="hidden" name="id" value="<?= $sujet['id']?>">
                        <button class="btn btn-danger btn-sm" type="submit" >Supprimer</button>
                    </form>
                     
                </td>
            </tr>
           <?php endforeach ; ?>
            
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
