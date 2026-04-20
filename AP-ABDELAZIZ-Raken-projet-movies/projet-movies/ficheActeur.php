<?php require("header.php"); ?>
<?php require("fonctions.php"); ?>

<div class="container mt-5 pt-4">

<?php
if (isset($_GET['id']) && !empty($_GET['id'])) {

    $id     = $_GET['id'];
    $acteur = ficheActeur($id);
    $films  = filmsActeur($id);

    if (!empty($acteur['profile_path'])) {
        $photo = 'https://image.tmdb.org/t/p/w342' . $acteur['profile_path'];
    } else {
        $photo = 'https://via.placeholder.com/342x513?text=Pas+de+photo';
    }
?>

    <!-- Bloc principal : photo + infos -->
    <div class="row mb-5">
        <div class="col-md-4">
            <img src="<?php echo $photo; ?>" class="img-fluid rounded shadow" alt="<?php echo htmlspecialchars($acteur['name']); ?>">
        </div>
        <div class="col-md-8">
            <h3 class="text-center mb-3"><?php echo htmlspecialchars($acteur['name']); ?></h3>

            <!-- Tableau biographie -->
            <table class="table table-bordered text-center">
                <thead class="table-primary">
                    <tr><th>Biographie</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-start">
                        <?php
                        if (!empty($acteur['biography'])) {
                            echo htmlspecialchars($acteur['biography']);
                        } else {
                            echo "Biographie non disponible.";
                        }
                        ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Principaux films -->
    <h4 class="text-primary mb-3">Principaux films</h4>
    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-4">
    <?php
    // Compteur pour limiter l'affichage à 8 films
    $i = 0;
    foreach ($films as $film) {
        if ($i >= 8) break;

        // On vérifie que c'est bien un film (pas une série)
        if ($film['media_type'] != 'movie') continue;

        $titre  = $film['title'];
        $filmId = $film['id'];

        if (!empty($film['poster_path'])) {
            $poster = 'https://image.tmdb.org/t/p/w185' . $film['poster_path'];
        } else {
            $poster = 'https://via.placeholder.com/185x278?text=Pas+d+affiche';
        }
    ?>
        <div class="col">
          <div class="card shadow-sm h-100">
            <img src="<?php echo $poster; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($titre); ?>">
            <div class="card-body d-flex flex-column">
              <p class="card-text text-center"><?php echo htmlspecialchars($titre); ?></p>
              <a href="ficheFilm.php?id=<?php echo $filmId; ?>" class="btn btn-primary mt-auto btn-sm">View</a>
            </div>
          </div>
        </div>
    <?php
        $i++;
    }
    ?>
    </div>

<?php
} else {
    echo "<p>Aucun acteur sélectionné.</p>";
}
?>

</div>

<?php require("footer.php"); ?>
