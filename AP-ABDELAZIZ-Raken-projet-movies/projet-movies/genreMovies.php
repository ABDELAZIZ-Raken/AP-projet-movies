<?php require("header.php"); ?>
<?php require("fonctions.php"); ?>

<?php
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $idGenre = $_GET['id'];
    $genreMovies = genreMovies($idGenre);
} else {
    $genreMovies = [];
}
?>

<div class="album py-5 bg-body-tertiary">
  <div class="container">
    <h4>Films par genre</h4>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
    <?php foreach($genreMovies as $movie) : ?>
        <div class="d-flex align-items-stretch">
          <div class="card shadow-sm">
            <?php
            if (!empty($movie['poster_path'])) {
                $poster = 'https://image.tmdb.org/t/p/w342/' . $movie['poster_path'];
            } else {
                $poster = 'https://via.placeholder.com/342x513?text=Pas+d+affiche';
            }
            ?>
            <img src="<?php echo $poster; ?>">
            <div class="card-body lh-sm d-flex flex-column">
              <p class="lh-sm">
                <strong><?php echo $movie['title']; ?></strong>
              </p>
              <a href="ficheFilm.php?id=<?php echo $movie['id']; ?>" class="btn btn-primary mt-auto">View</a>
            </div>
          </div>
        </div>
    <?php endforeach; ?>
    </div>
  </div>
</div>

<?php require("footer.php"); ?>
