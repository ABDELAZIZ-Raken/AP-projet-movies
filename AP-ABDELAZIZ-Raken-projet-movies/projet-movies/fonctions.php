<?php

// Retourne les 20 films les plus populaires
function popularMovies() {
    $key = "9e43f45f94705cc8e1d5a0400d19a7b7";
    $url = "https://api.themoviedb.org/3/movie/popular?api_key=$key&language=fr-FR";
    $response = file_get_contents($url);
    $result = json_decode($response, true);
    return $result['results'];
}

// Retourne les films les mieux notés
function topRatedMovies() {
    $key = "9e43f45f94705cc8e1d5a0400d19a7b7";
    $url = "https://api.themoviedb.org/3/movie/top_rated?api_key=$key&language=fr-FR";
    $response = file_get_contents($url);
    $result = json_decode($response, true);
    return $result['results'];
}

// Retourne les films d'un genre donné
function genreMovies($idGenre) {
    $key = "9e43f45f94705cc8e1d5a0400d19a7b7";
    $url = "https://api.themoviedb.org/3/discover/movie?api_key=$key&language=fr-FR&with_genres=$idGenre";
    $response = file_get_contents($url);
    $result = json_decode($response, true);
    return $result['results'];
}

// Recherche des acteurs par mot-clé
function searchActeurs($query) {
    $key = "9e43f45f94705cc8e1d5a0400d19a7b7";
    $query = urlencode($query);
    $url = "https://api.themoviedb.org/3/search/person?api_key=$key&query=$query&language=fr-FR";
    $response = file_get_contents($url);
    $result = json_decode($response, true);
    return $result['results'];
}

// Recherche des films par mot-clé
function searchMovies($query) {
    $key = "9e43f45f94705cc8e1d5a0400d19a7b7";
    $query = urlencode($query);
    $url = "https://api.themoviedb.org/3/search/movie?api_key=$key&query=$query&language=fr-FR";
    $response = file_get_contents($url);
    $result = json_decode($response, true);
    return $result['results'];
}

// Retourne les détails d'un film (titre, synopsis, genres...)
function ficheFilm($id) {
    $key = "9e43f45f94705cc8e1d5a0400d19a7b7";
    $url = "https://api.themoviedb.org/3/movie/$id?api_key=$key&language=fr-FR";
    $response = file_get_contents($url);
    $result = json_decode($response, true);
    return $result;
}

// Retourne les acteurs principaux d'un film
function acteursFilm($id) {
    $key = "9e43f45f94705cc8e1d5a0400d19a7b7";
    $url = "https://api.themoviedb.org/3/movie/$id/credits?api_key=$key";
    $response = file_get_contents($url);
    $result = json_decode($response, true);
    return $result['cast'];
}

// Retourne la clé YouTube de la bande annonce d'un film
function videoFilm($id) {
    $key = "9e43f45f94705cc8e1d5a0400d19a7b7";
    $url = "https://api.themoviedb.org/3/movie/$id/videos?api_key=$key&language=fr-FR";
    $response = file_get_contents($url);
    $result = json_decode($response, true);
    return $result['results'];
}

// Retourne les détails d'un acteur (nom, biographie, photo...)
function ficheActeur($id) {
    $key = "9e43f45f94705cc8e1d5a0400d19a7b7";
    $url = "https://api.themoviedb.org/3/person/$id?api_key=$key&language=fr-FR";
    $response = file_get_contents($url);
    $result = json_decode($response, true);
    return $result;
}

// Retourne les principaux films d'un acteur
function filmsActeur($id) {
    $key = "9e43f45f94705cc8e1d5a0400d19a7b7";
    $url = "https://api.themoviedb.org/3/person/$id/combined_credits?api_key=$key&language=fr-FR";
    $response = file_get_contents($url);
    $result = json_decode($response, true);
    return $result['cast'];
}

?>
