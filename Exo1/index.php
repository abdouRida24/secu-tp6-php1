<?php
// Script PHP ouvert avec <?php (slide 58)
// Tableau associatif : nom => note (slide 64)
$etudiantsNote = array('JOHN' => 9, 'BOB' => 15.5, 'RAYANE' => 7, 'ROSIE' => 13);

// Fonction avec un paramètre et une valeur de retour (slide 71)
function estAdmissible($note) {
    // Opérateur de comparaison >= (slide 66)
    return $note >= 10;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Etudiants-Note</title>
</head>
<body>
    <!-- PHP mélangé avec du HTML : tableau dynamique (slides 27 et 58) -->
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php
        // Boucle foreach avec clé => valeur (slide 69)
        foreach ($etudiantsNote as $etudiant => $note) {
            // Condition if / else et appel de fonction (slides 67 et 71)
            if (estAdmissible($note)) {
                // Affectation d'une chaîne à une variable (slides 59 et 60)
                $couleur = "rgb(136,248,136)";
            } else {
                $couleur = "rgb(251,173,173)";
            }

            // echo génère des éléments HTML (slide 26)
            // Concaténation avec le point . (slide 60)
            echo '<tr class="row">';
            echo '<td class="etud">' . $etudiant . '</td>';
            echo '<td class="note" style="background-color: ' . $couleur . ';">' . $note . '</td>';
            echo '</tr>';
        }
        ?>
    </table>
</body>
</html>