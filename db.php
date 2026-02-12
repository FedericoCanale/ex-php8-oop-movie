<?php

require_once __DIR__ . '/Models/Genre.php';
require_once __DIR__ . '/Models/Movie.php';

// Generi
$sciFi = new Genre('Fantascienza', 'Film ambientati in mondi futuristici o tecnologici');
$crime = new Genre('Crime', 'Film incentrati su attività criminali e indagini');
$drama = new Genre('Drammatico', 'Film con temi emotivi e profondi');
$action = new Genre('Azione', 'Film ricchi di scene spettacolari e adrenalina');
$horror = new Genre('Horror', 'Film pensati per spaventare e creare tensione');
$comedy = new Genre('Commedia', 'Film leggeri e divertenti');
$thriller = new Genre('Thriller', 'Film carichi di suspense e colpi di scena');

// Film
$movies = [
    new Movie('Blade Runner 2049', 'Denis Villeneuve', 2017, 8.0, [$sciFi, $drama]),
    new Movie('The Departed', 'Martin Scorsese', 2006, 8.5, [$crime, $thriller]),
    new Movie('Interstellar', 'Christopher Nolan', 2014, 8.7, [$sciFi, $drama]),
    new Movie('Pulp Fiction', 'Quentin Tarantino', 1994, 8.9, [$crime, $comedy]),
    new Movie('The Dark Knight', 'Christopher Nolan', 2008, 9.0, [$action, $crime]),
    new Movie('Get Out', 'Jordan Peele', 2017, 7.7, [$horror, $thriller]),
    new Movie('Parasite', 'Bong Joon-ho', 2019, 8.5, [$thriller, $drama]),
    new Movie('Mad Max: Fury Road', 'George Miller', 2015, 8.1, [$action, $sciFi]),
];
