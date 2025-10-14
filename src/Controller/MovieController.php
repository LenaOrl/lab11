<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MovieController extends AbstractController
{
    private $movies = [
    [
        'id' => 1,
        'title' => 'Первый мститель',
        'year' => 2011,
        'description' => 'О Стиве Роджерсе, который превращается в суперсолдата Капитана Америку и сражается с нацисткой организацией ГИДРА.',
    ],
    [
        'id' => 2,
        'title' => 'Капитан марвел',
        'year' => 2019,
        'description' => 'О пилоте Кэрол Дэнверс, которая, обретя невероятные силы и потеряв память, возвращается на Землю, чтобы остановить межгалактический конфликт.',
    ],
    [
        'id' => 3,
        'title' => 'Железный человек',
        'year' => 2008,
        'description' => 'О гениальном изобретателе и миллиардере Тони Старке, который, после похищения и создания бронированного костюма, становится супергероем Железным человеком.',
    ],
    [
        'id' => 4,
        'title' => 'Тор',
        'year' => 2011,
        'description' => 'О могущественном, но высокомерном боге Торе, который был изгнан из Асгарда на Землю, где он учится смирению и становится истинным героем.',
    ]
    ];

    #[Route('/movies', name: 'app_movie')]
    public function index(): Response
    {   
        $mov = $this->movies;
        return $this->render('movie/index.html.twig', [
            'movies' => $mov,
        ]);
    }
    #[Route('/movies/{id}', name: 'movie', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $movie = null;
        foreach ($this->movies as $a) {
            if ($a['id'] === $id){
                $movie = $a;
                break;
            }
        }
        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
        ]);
    }
    #[Route('/movies/random', name: 'random')]
    public function random(): Response
    {
        $movie = $this->movies[array_rand($this->movies)];
        return $this->render('movie/show.html/twig', [
            'movie' => $movie,
        ]);
    }
}
