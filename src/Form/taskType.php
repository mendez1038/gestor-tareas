<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class taskType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Título de la Tarea',
                'attr' => ['class' => 'form-control']
            ])
            ->add('content', TextareaType::class, [
                'label' => 'Descripción de la Tarea',
                'attr' => ['class' => 'form-control']
            ])
            ->add('priority', ChoiceType::class, [
                'label' => 'Prioridad',
                'choices' => [
                    'Alta' => 'high',
                    'Media' => 'medium',
                    'Baja' => 'low',
                ],
                'attr' => ['class' => 'form-control']
            ])
            ->add('hours', TextType::class, [
                'label' => 'Horas Estimadas',
                'attr' => ['class' => 'form-control']
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Estado',
                'choices' => [
                    'Sin empezar' => 'sin_empezar',
                    'Haciendo' => 'haciendo',
                    'Terminada' => 'terminada',
                ],
                'attr' => ['class' => 'form-control'],
                'required' => false
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Registrar',
                'attr' => ['class' => 'btn btn-primary mt-3']
            ]);
    }
}
