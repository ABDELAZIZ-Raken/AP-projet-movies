<?php require("header.php"); ?>
<?php require("fonctions.php"); ?>

<div class="container mt-5 pt-4">

<?php
if (isset($_GET['id']) && !empty($_GET['id'])) {

    $id     = $_GET['id'];
    $film   = ficheFilm($id);
    $cast   = acteursFilm($id);
    $videos = videoFilm($id);

    if (!empty($film['poster_path'])) {
        $poster = 'https://image.tmdb.org/t/p/w342' . $film['poster_path'];
    } else {
        $poster = 'https://via.placeholder.com/342x513?text=Pas+d+affiche';
    }
?>

    <!-- Bloc principal : affiche + infos -->
    <div class="row mb-5">
        <div class="col-md-4">
            <img src="<?php echo $poster; ?>" class="img-fluid rounded shadow" alt="<?php echo htmlspecialchars($film['title']); ?>">
        </div>
        <div class="col-md-8">
            <h3 class="text-center mb-3"><?php echo htmlspecialchars($film['title']); ?></h3>
            <p><?php echo htmlspecialchars($film['overview']); ?></p>

            <!-- Tableau des genres -->
            <table class="table table-bordered text-center mt-3">
                <thead class="table-primary">
                    <tr><th>Genre</th></tr>
                </thead>
                <tbody>
                <?php foreach ($film['genres'] as $genre) : ?>
                    <tr><td><?php echo htmlspecialchars($genre['name']); ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bande annonce YouTube -->
    <?php
    // On cherche la première vidéo YouTube disponible
    $cleYoutube = "";
    foreach ($videos as $video) {
        if ($video['site'] == 'YouTube') {
            $cleYoutube = $video['key'];
            break;
        }
    }

    if (!empty($cleYoutube)) {
    ?>
    <h4 class="text-primary mb-3">Bande annonce</h4>
    <div class="mb-5">
        <iframe width="672" height="378" src="https://www.youtube.com/embed/<?php echo $cleYoutube; ?>" frameborder="0" allowfullscreen></iframe>
    </div>
    <?php } ?>

    <!-- Acteurs principaux -->
    <h4 class="text-primary mb-3">Principaux acteurs</h4>
    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-4">
    <?php
    $i = 0;
    foreach ($cast as $acteur) {
        if ($i >= 8) break;

        $nom      = $acteur['name'];
        $acteurId = $acteur['id'];

        if (!empty($acteur['profile_path'])) {
            $photo = 'https://image.tmdb.org/t/p/w185' . $acteur['profile_path'];
        } else {
            $photo = 'https://via.placeholder.com/185x278?text=Pas+de+photo';
        }
    ?>
        <div class="col">
          <div class="card shadow-sm h-100">
            <img src="<?php echo $photo; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($nom); ?>">
            <div class="card-body d-flex flex-column">
              <p class="card-text text-center"><?php echo htmlspecialchars($nom); ?></p>
              <a href="ficheActeur.php?id=<?php echo $acteurId; ?>" class="btn btn-primary mt-auto btn-sm">Read More</a>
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
    echo "<p>Aucun film sélectionné.</p>";
}
?>

</div>

<?php require("footer.php"); ?>
