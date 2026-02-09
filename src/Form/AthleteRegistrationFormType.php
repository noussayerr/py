<?php
// src/Form/AthleteRegistrationFormType.php

namespace App\Form;

use App\Entity\Athlete;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AthleteRegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('age', IntegerType::class, [
                'label' => 'Âge',
                'attr' => [
                    'class' => 'form-control',
                    'min' => 10,
                    'max' => 70,
                    'placeholder' => 'Votre âge'
                ]
            ])
            ->add('niveau', ChoiceType::class, [
                'label' => 'Niveau',
                'choices' => [
                    'Débutant' => 'débutant',
                    'Intermédiaire' => 'intermédiaire',
                    'Avancé' => 'avancé',
                    'Professionnel' => 'professionnel',
                ],
                'attr' => ['class' => 'form-select']
            ])
            ->add('poids', NumberType::class, [
                'label' => 'Poids (kg)',
                'html5' => true,
                'attr' => [
                    'class' => 'form-control',
                    'step' => '0.1',
                    'min' => 30,
                    'max' => 200,
                    'placeholder' => 'Votre poids en kg'
                ]
            ])
            ->add('taille', NumberType::class, [
                'label' => 'Taille (m)',
                'html5' => true,
                'attr' => [
                    'class' => 'form-control',
                    'step' => '0.01',
                    'min' => 1.2,
                    'max' => 2.5,
                    'placeholder' => 'Votre taille en mètres'
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Athlete::class,
        ]);
    }
}