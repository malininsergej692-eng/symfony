<?php

namespace App\Controller;

use App\Entity\Game;
use App\Form\GameType;
use App\Repository\GameRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/game')]
final class GameController extends AbstractController
{
    // Список всех игр
    #[Route(name: 'app_game_index', methods: ['GET'])]
    public function index(GameRepository $gameRepository): Response
    {
        return $this->render('game/index.html.twig', [
            'games' => $gameRepository->findAll(),
        ]);
    }

    // Создание игры
    #[Route('/new', name: 'app_game_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $game = new Game();
        $form = $this->createForm(GameType::class, $game);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->saveCover($form, $game);

            $entityManager->persist($game);
            $entityManager->flush();

            $this->addFlash('success', 'Игра «' . $game->getTitle() . '» успешно создана');

            return $this->redirectToRoute('app_game_index');
        }

        // Если форма отправлена с ошибками, покажем сообщение
        if ($form->isSubmitted() && !$form->isValid()) {
            $this->addFlash('danger', 'Форма заполнена неверно, проверьте ошибки');
        }

        return $this->render('game/new.html.twig', [
            'game' => $game,
            'form' => $form,
        ]);
    }

    // Просмотр одной игры
    #[Route('/{id}', name: 'app_game_show', methods: ['GET'])]
    public function show(Game $game): Response
    {
        return $this->render('game/show.html.twig', [
            'game' => $game,
        ]);
    }

    // Редактирование игры
    #[Route('/{id}/edit', name: 'app_game_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Game $game, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(GameType::class, $game);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->saveCover($form, $game);

            $entityManager->flush();

            $this->addFlash('success', 'Игра «' . $game->getTitle() . '» обновлена');

            return $this->redirectToRoute('app_game_index');
        }

        if ($form->isSubmitted() && !$form->isValid()) {
            $this->addFlash('danger', 'Форма заполнена неверно, проверьте ошибки');
        }

        return $this->render('game/edit.html.twig', [
            'game' => $game,
            'form' => $form,
        ]);
    }

    // Удаление игры
    #[Route('/{id}', name: 'app_game_delete', methods: ['POST'])]
    public function delete(Request $request, Game $game, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $game->getId(), $request->getPayload()->getString('_token'))) {
            // Удаляем файл обложки с диска
            $this->deleteCoverFile($game->getCover());

            $entityManager->remove($game);
            $entityManager->flush();

            $this->addFlash('warning', 'Игра удалена');
        }

        return $this->redirectToRoute('app_game_index');
    }

    // Папка, куда сохраняются обложки
    private function getCoverDir(): string
    {
        return $this->getParameter('kernel.project_dir') . '/public/uploads/covers';
    }

    // Сохраняет загруженную обложку и записывает имя файла в игру
    private function saveCover(FormInterface $form, Game $game): void
    {
        $file = $form->get('coverFile')->getData();

        if ($file === null) {
            return;
        }

        try {
            // Если у игры уже была обложка, удаляем старый файл
            $this->deleteCoverFile($game->getCover());

            // Уникальное имя, чтобы файлы не перезаписывали друг друга
            $newName = uniqid() . '.' . $file->guessExtension();
            $file->move($this->getCoverDir(), $newName);

            $game->setCover($newName);
        } catch (FileException $e) {
            // Ошибка при работе с файловой системой
            $this->addFlash('danger', 'Не удалось сохранить обложку: ' . $e->getMessage());
        }
    }

    // Удаляет файл обложки из папки
    private function deleteCoverFile(?string $fileName): void
    {
        if ($fileName === null) {
            return;
        }

        $path = $this->getCoverDir() . '/' . $fileName;

        if (file_exists($path)) {
            unlink($path);
        }
    }
}