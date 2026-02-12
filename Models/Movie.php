<?php

trait Reviewable
{
    public int $votes = 0;

    public function addVote(): void
    {
        $this->votes++;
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
