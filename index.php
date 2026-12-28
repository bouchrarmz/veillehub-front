<?php
require __DIR__ . '/config/database.php';

$req = 'SELECT COUNT(*) FROM apprenants';
$sujet = 'SELECT COUNT(*) FROM sujets';
$pres = 'SELECT COUNT(*) FROM presentations';
$note = 'SELECT  ROUND(AVG(Note) , 2) FROM presentations';

$countapprenent = $pdo->query($req)->fetchColumn();
$countsujet = $pdo->query($sujet)->fetchColumn();
$counpresnat = $pdo->query($pres)->fetchColumn();
$countnote = $pdo->query($note)->fetchColumn();


$mouyansujet = $pdo->query("
    SELECT 
        sujets.titre AS titre,
        ROUND(AVG(presentations.Note), 2) AS mouyan
    FROM sujets
    INNER JOIN presentations 
        ON sujets.id = presentations.sujet_id
    GROUP BY sujets.id, sujets.titre
");

$topapp = $pdo->query("
SELECT
presentations.Note AS note  ,
       apprenants.Nom_prenom  as nom 
    FROM presentations 
    INNER JOIN apprenants 
        ON apprenants.id = presentations .apprenant_id
    order by note DESC LIMIT 3 

");

$cate = $pdo->query("
SELECT
count(presentations.id) AS sujet_presentation   ,
      sujets.Catgorie  as Catgorie_presentation
    FROM presentations 
    INNER JOIN sujets 
        ON sujets.id = presentations.sujet_id
    GROUP BY sujets.Catgorie;

");

$jamiapresente = $pdo->query("
    SELECT
        sujets.titre,
        sujets.Difficulte
    FROM sujets
    LEFT JOIN presentations
        ON sujets.id = presentations.sujet_id
    WHERE presentations.sujet_id IS NULL
")->fetchAll();


$appsans = $pdo->query("
    SELECT
        apprenants.Nom_prenom
    FROM apprenants 
    LEFT JOIN presentations
        ON apprenants.id = presentations.apprenant_id
    WHERE presentations.apprenant_id IS NULL
")->fetchAll();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques · VeilleHub</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="index.php">Statistiques</a>
            <a href="sujets/index.php">Sujets</a>
            <a href="apprenants/index.php">Apprenants</a>
            <a href="presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Statistiques</h1>
        <p class="subtitle">Le suivi des veilles de la classe en un coup d'œil.</p>
    </div>
</div>

<!-- Chiffres clés -->
<section class="kpis">
    <div class="kpi">
        <div class="kpi-value"><?=$countapprenent?></div>
        <div class="kpi-label">Apprenants</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= $countsujet?></div>
        <div class="kpi-label">Sujets de veille</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= $counpresnat?></div>
        <div class="kpi-label">Présentations</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= $countnote ?></div>
        <div class="kpi-label">Note moyenne / 20</div>
    </div>
</section>

<!-- Statistiques détaillées -->
<div class="grid-2">
    <section class="card">
        <h2>Note moyenne par sujet</h2>
        <ul class="list">
            <?php foreach ($mouyansujet as $m) :?>
            <li><span><?= $m['titre']?> </span><strong><?=$m['mouyan']?></strong></li>
           <?php endforeach ;?>
        </ul>
    </section>

    <section class="card">
        <h2>Top 3 des apprenants</h2>
        <ul class="list">
            <?php foreach($topapp as $top):?>
            <li><span>1. <?= $top['nom']?></span><strong> <?= $top['note']?></strong></li>
            <?php endforeach ?>
        </ul>
    </section>

    <section class="card">
        <h2>Présentations par catégorie</h2>
        <ul class="list">
            <?php foreach($cate as $c):?>
            <li><span><?= $c['Catgorie_presentation']?></span><strong><?= $c['sujet_presentation']?></strong></li>
            <?php endforeach ;?>
        </ul>
    </section>

    <section class="card">
        <h2>Sujets jamais présentés</h2>
        <ul class="list">
            <?php foreach ( $jamiapresente as $c): ?>

    <li>
        <span><?= $c['titre'] ?></span>

        <span class="badge 
            <?= $c['Difficulte'] == 1 ? 'badge-green' : 
                ($c['Difficulte'] == 2 ? 'badge-amber' : 'badge-red') ?>">
            
            <?= $c['Difficulte'] == 1 ? 'Facile' : 
                ($c['Difficulte'] == 2 ? 'Moyen' : 'Difficile') ?>
                

        </span>
    </li>

<?php endforeach; ?>
        </ul>
    </section>

    <section class="card">
        <h2>Apprenants sans présentation</h2>
        <ul class="list">
            <?php foreach ($appsans as $a): ?>
            <li><span><?= $a['Nom_prenom']?></span><span class="badge badge-red">0 présentation</span></li>
            <?php endforeach ;?>
        </ul>
    </section>
</div>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
