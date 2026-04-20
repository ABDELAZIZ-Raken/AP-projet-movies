<?php require("header.php"); ?>
<?php require("fonctions.php"); ?>

<div class="container mt-5 pt-4">

<?php
// Vérification que le paramètre query existe et n'est pas vide
if (isset($_GET['query']) && !empty($_GET['query'])) {

    $query = $_GET['query'];
    $films = searchMovies($query);

    echo "<h4>Résultats pour : <em>" . htmlspecialchars($query) . "</em></h4>";

    if (empty($films)) {
        echo "<p>Aucun film trouvé.</p>";
    } else {
        echo '<div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-4 mt-2">';
        foreach ($films as $film) {
            $titre = $film['title'];
            $id    = $film['id'];

            // Si le film a une affiche on l'affiche, sinon on met une image par défaut
            if (!empty($film['poster_path'])) {
                $poster = 'https://image.tmdb.org/t/p/w342' . $film['poster_path'];
            } else {
                $poster = 'https://via.placeholder.com/342x513?text=Pas+d+affiche';
            }
            ?>
            <div class="col">
              <div class="card shadow-sm h-100">
                <img src="<?php echo $poster; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($titre); ?>">
                <div class="card-body d-flex flex-column">
                  <p class="card-text"><strong><?php echo htmlspecialchars($titre); ?></strong></p>
                  <a href="ficheFilm.php?id=<?php echo $id; ?>" class="btn btn-primary mt-auto">View</a>
                </div>
              </div>
            </div>
            <?php
        }
        echo '</div>';
    }

} else {
    echo "<p>Veuillez entrer un titre de film dans la barre de recherche.</p>";
}
?>

</div>

<?php require("footer.php"); ?>
