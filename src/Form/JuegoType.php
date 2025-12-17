<?php

namespace App\Form;

use App\Entity\Api;
use App\Entity\Juego;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class JuegoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nombre')
            ->add('tipo')
            ->add('puntuacion')
            ->add('puntuacionMaxima')
            ->add('token')
            ->add('aplicacion', EntityType::class, [
                'class' => Api::class,
                'choice_label' => 'id',
            ])
            ->add('Jugando', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Juego::class,
        ]);
    }
}
