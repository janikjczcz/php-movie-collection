<?php
require "movies.php";


$moviesToWatch = array_filter($movies, function ($movie) {
   return $movie;
});

require "index.view.php";