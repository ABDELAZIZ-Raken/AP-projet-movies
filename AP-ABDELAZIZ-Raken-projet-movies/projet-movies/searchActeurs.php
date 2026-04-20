<?php require("header.php"); ?>
<?php require("fonctions.php"); ?>

<div class="container mt-5 pt-4">

<?php
// Vérification que le paramètre query existe et n'est pas vide
if (isset($_GET['query']) && !empty($_GET['query'])) {

    $query = $_GET['query'];
    $acteurs = searchActeurs($query);

    echo "<h4>Résultats pour : <em>" . htmlspecialchars($query) . "</em></h4>";

    if (empty($acteurs)) {
        echo "<p>Aucun acteur trouvé.</p>";
    } else {
        echo '<div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-4 mt-2">';
        foreach ($acteurs as $acteur) {
            $nom = $acteur['name'];
            $id  = $acteur['id'];

            // Si l'acteur a une photo on l'affiche, sinon on met une image par défaut
            if (!empty($acteur['profile_path'])) {
                $photo = 'https://image.tmdb.org/t/p/w185' . $acteur['profile_path'];
            } else {
                $photo = 'https://via.placeholder.com/185x278?text=Pas+de+photo';
            }
            ?>
            <div class="col">
              <div class="card shadow-sm h-100">
                <img src="<?php echo $photo; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($nom); ?>">
                <div class="card-body">
                  <p class="card-text text-center">
                    <a href="ficheActeur.php?id=<?php echo $id; ?>"><?php echo htmlspecialchars($nom); ?></a>
                  </p>
                </div>
              </div>
            </div>
            <?php
        }
        echo '</div>';
    }

} else {
    echo "<p>Veuillez entrer un nom d'acteur dans la barre de recherche.</p>";
}
?>

</div>

<?php require("footer.php"); ?>
