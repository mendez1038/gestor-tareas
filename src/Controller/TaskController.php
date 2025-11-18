<?php

namespace App\Controller;

use App\Entity\Task;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\taskType;

final class TaskController extends AbstractController
{
    public function index(EntityManagerInterface $em): Response
    {
        $taskRepository = $em->getRepository('App\Entity\Task');
        $tasks = $taskRepository->findBy([], ['id' => 'DESC']);

        $userRepository = $em->getRepository('App\Entity\User');
        $users = $userRepository->findAll();

        return $this->render('task/index.html.twig', [
            'tasks' => $tasks,
            'users' => $users,
            'controller_name' => 'TaskController',
        ]);
    }

    public function detail(Task $task): Response
    {
        if (!$task) {
            return $this->redirectToRoute('tasks');
        }
        return $this->render('task/detail.html.twig', [
            'task' => $task,
        ]);
    }

    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $task = new Task();
        $form = $this->createForm(\App\Form\taskType::class, $task);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $task->setUser($this->getUser());
            $task->setCreatedAt(new \DateTime());

            // Establecer estado por defecto si no se seleccionó ninguno
            if (!$task->getStatus()) {
                $task->setStatus('sin_empezar');
            }

            $em->persist($task);
            $em->flush();

            return $this->redirectToRoute('task_detail', ['id' => $task->getId()]);
        }
        return $this->render('task/create.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    public function delete(Task $task, EntityManagerInterface $em): Response
    {
        if ($this->getUser() && $task->getUser() === $this->getUser()) {
            $em->remove($task);
            $em->flush();
        }
        return $this->redirectToRoute('tasks');
    }

    public function edit(Task $task, Request $request, EntityManagerInterface $em): Response
    {
        if (!$task) {
            return $this->redirectToRoute('tasks');
        }

        $form = $this->createForm(\App\Form\taskType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($task);
            $em->flush();

            return $this->redirectToRoute('task_detail', ['id' => $task->getId()]);
        }

        return $this->render('task/create.html.twig', [
            'edit' => true,
            'form' => $form->createView(),
            'task' => $task,
        ]);
    }

    public function userTasks(EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        $taskRepository = $em->getRepository('App\Entity\Task');
        $tasks = $taskRepository->findBy(['user' => $user], ['id' => 'DESC']);

        return $this->render('task/user_tasks.html.twig', [
            'tasks' => $tasks,
            'controller_name' => 'TaskController',
        ]);
    }
}
