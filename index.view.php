<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Movies I want to watch</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Movies I want to watch</h1>
<section class="movies">
    <?php foreach ($moviesToWatch as $movie) : ?>

    <div class="single-movie">
        <div class="movie-info">
            <h2><?= $movie['name'] ?></h2>
            <ul class="movie-details">
                <li><?= $movie['year'] ?></li>
                <li><?= $movie['country'] ?></li>
                <li><?= $movie['runtime'] ?>m</li>
            </ul>
            <a href="<?= $movie['imdb_link'] ?>" aria-label="Open IMDB page for movie <?= $movie['name'] . ' (' . $movie['year'] ?>) in new tab" class="btn" target="blank">imdb</a>
        </div>
        <div class="movie-poster">
            <img src="<?= $movie['poster'] ?>" alt=""/>
        </div>
    </div>
    <?php endforeach; ?>
</section>
</body>
</html>