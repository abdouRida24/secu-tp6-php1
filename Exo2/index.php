<?php
// Script PHP ouvert avec <?php (slide 58)
// Tableau associatif dont chaque valeur est aussi un tableau associatif (slide 64)
$serveurs = array(
    "api-01"   => array("cpu" => 45, "ram" => 60, "status" => "1"),
    "api-02"   => array("cpu" => 92, "ram" => 78, "status" => "1"),
    "db-prod"  => array("cpu" => 70, "ram" => 95, "status" => "1"),
    "web-01"   => array("cpu" => 30, "ram" => 40, "status" => "1"),
    "web-02"   => array("cpu" => 55, "ram" => 65, "status" => "0"),
    "cache-01" => array("cpu" => 88, "ram" => 92, "status" => "1")
);

// Fonction avec paramètres et valeur de retour (slide 71)
function calculerScore($cpu, $ram) {
    // Opérateurs arithmétiques - + / (slide 66)
    return 100 - ($cpu + $ram) / 2;
}

// Fonction qui retourne un booléen (slides 60 et 71)
function estCritique($cpu, $ram) {
    // Comparaison > et OU logique 
    // 
    //  (slide 66)
    return $cpu > 85 || $ram > 90;
}

// Initialisation de variables globales : entiers et chaîne (slides 60 et 73)
$totalOnline = 0;
$sommeScores = 0;
$meilleurServeur = "";
$meilleurScore = -1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>
    <!-- PHP mélangé avec du HTML : tableau dynamique (slides 27 et 58) -->
    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>État</th>
        </tr>
        <?php
        // Boucle foreach avec clé => valeur (slide 69)
        foreach ($serveurs as $nom => $infos) {
            // Accès au contenu d'un tableau associatif par sa clé (slide 64)
            $cpu = $infos["cpu"];
            $ram = $infos["ram"];
            // Appel d'une fonction et affectation du résultat (slides 59 et 71)
            $score = calculerScore($cpu, $ram);

            // Condition if / else avec l'égalité == (slides 66 et 67)
            if ($infos["status"] == "1") {
                $status = "online";
                // Incrémentation de 1 avec ++ (slide 66)
                $totalOnline++;
            } else {
                $status = "offline";
            }

            // Condition if / elseif / else (slide 67)
            if (estCritique($cpu, $ram)) {
                $etat = "CRITIQUE";
            } elseif ($score >= 50) {
                $etat = "OK";
            } else {
                $etat = "ATTENTION";
            }

            // Choix de la couleur avec if / elseif / else (slide 67)
            if ($status == "offline") {
                $couleur = "rgb(200,200,200)";
            } elseif ($etat == "CRITIQUE") {
                $couleur = "rgb(255,180,180)";
            } elseif ($etat == "OK") {
                $couleur = "rgb(180,255,180)";
            } else {
                $couleur = "rgb(255,220,150)";
            }

            // Cumul avec l'addition + (slide 66)
            $sommeScores = $sommeScores + $score;

            // Recherche du maximum avec if et > (slides 66 et 67)
            if ($score > $meilleurScore) {
                $meilleurScore = $score;
                $meilleurServeur = $nom;
            }

           
            // Concaténation avec le point . (slide 60)
            echo '<tr class="row" style="background-color: ' . $couleur . ';">';
            echo '<td class="serveur">' . $nom . '</td>';
            echo '<td class="cpu">' . $cpu . '</td>';
            echo '<td class="ram">' . $ram . '</td>';
            echo '<td class="status">' . $status . '</td>';
            echo '<td class="score">' . $score . '</td>';
            echo '<td class="etat">' . $etat . '</td>';
            echo '</tr>';
        }
        // Division (slide 66) et fonction native count() (slide 65)
        $moyenne = $sommeScores / count($serveurs);
        ?>
    </table>

    <h3>Résumé</h3>
    <!-- Affichage de variables PHP dans le HTML avec echo(slides 25 et 58) -->
    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo $moyenne; ?></span></p>
    <!-- Entre guillemets doubles les variables sont remplacées par leurs valeurs (slide 61) -->
    <p>Meilleur serveur: <span id="best_serv"><?php echo "$meilleurServeur ($meilleurScore)"; ?></span></p>
</body>
</html>