<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MovieController extends AbstractController
{
    #[Route('/movies', name: 'app_movies')]
    public function index(): Response
    {
        return $this->render('index.html.twig', [
            'movies' => $this->getMovies(),
        ]);
    }

    #[Route('/movies/{id}', name: 'app_movie_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $movie = $this->findMovie($id);

        if (null === $movie) {
            throw $this->createNotFoundException('Фильм с таким идентификатором не найден.');
        }

        return $this->render('show.html.twig', [
            'movie' => $movie,
        ]);
    }

    #[Route('/movies/random', name: 'app_movie_random')]
    public function random(): Response
    {
        $movies = $this->getMovies();
        $movie = $movies[array_rand($movies)];

        return $this->redirectToRoute('app_movie_show', ['id' => $movie['id']]);
    }

    /**
     * Каталог фильмов.
     */
    private function getMovies(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Inception',
                'year' => 2010,
                'description' => 'Опытный вор по похищению информации проникает в сны людей, чтобы украсть их секреты.',
            ],
            [
                'id' => 2,
                'title' => 'The Matrix',
                'year' => 1999,
                'description' => 'Хакер узнаёт, что реальность — это симуляция, и присоединяется к борьбе против машин.',
            ],
            [
                'id' => 3,
                'title' => 'Interstellar',
                'year' => 2014,
                'description' => 'Команда исследователей путешествует через червоточину в поисках нового дома для человечества.',
            ],
            [
                'id' => 4,
                'title' => 'The Godfather',
                'year' => 1972,
                'description' => 'История криминальной династии Корлеоне и передачи власти от отца к сыну.',
            ],
            [
                'id' => 5,
                'title' => 'Pulp Fiction',
                'year' => 1994,
                'description' => 'Переплетающиеся истории криминального мира Лос-Анджелеса.',
            ],
        ];
    }

    private function findMovie(int $id): ?array
    {
        foreach ($this->getMovies() as $movie) {
            if ($movie['id'] === $id) {
                return $movie;
            }
        }

        return null;
    }
}
