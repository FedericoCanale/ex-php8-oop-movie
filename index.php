<?php require_once __DIR__ . '/db.php'; ?>
<?php require __DIR__ . '/partials/header.php'; ?>

<h1>I miei Film</h1>
<div class="movie-grid">
    <?php foreach ($movies as $movie) : ?>
        <div class="movie-card">
            <div class="movie-rating"><?php echo $movie->rating; ?></div>
            <h2 class="movie-title"><?php echo $movie->title; ?></h2>
            <p class="movie-director"><?php echo $movie->director; ?> &middot; <?php echo $movie->year; ?></p>
            <div class="movie-genres">
                <?php foreach ($movie->genres as $genre) : ?>
                    <span class="genre-tag"><?php echo $genre->name; ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
