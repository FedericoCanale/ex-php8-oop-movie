<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OOP Movie</title>
</head>

<body>
    <?php
    trait Reviewable
    {
        public int $votes = 0;

        public function addVote(): void
        {
            $this->votes++;
        }
    }

    class Genre
    {
        public string $name;
        public string $description;

        public function __construct(string $name, string $description)
        {
            $this->name = $name;
            $this->description = $description;
        }
    }

    class Movie
    {
        use Reviewable;

        public string $title;
        public string $director;
        public int $year;
        public float $rating;
        public array $genres;

        public function __construct(string $title, string $director, int $year, float $rating, array $genres)
        {
            $this->title = $title;
            $this->director = $director;
            $this->year = $year;
            $this->rating = $rating;
            $this->genres = $genres;
        }

        public function getInfo(): string
        {
            $genreNames = array_map(fn($g) => $g->name, $this->genres);
            return "$this->title ($this->year) - Regia: $this->director | Generi: " . implode(', ', $genreNames) . " | Voto: $this->rating/10";
        }
    }

    // Creo i generi
    $sciFi = new Genre('Fantascienza', 'Film ambientati in mondi futuristici o tecnologici');
    $crime = new Genre('Crime', 'Film incentrati su attività criminali e indagini');

    // Creo i film
    $movie1 = new Movie('Blade Runner 2049', 'Denis Villeneuve', 2017, 8.0, [$sciFi]);
    $movie2 = new Movie('The Departed', 'Martin Scorsese', 2006, 8.5, [$crime]);
    ?>

    <h1>I miei Film</h1>
    <ul>
        <li><?php echo $movie1->getInfo(); ?></li>
        <li><?php echo $movie2->getInfo(); ?></li>
    </ul>
</body>

</html>
