<?php

namespace App\Form;

use App\Dto\RegistrationData;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/** Définit le formulaire avec les champs requis, la validation et la protection CSRF. */
final class RegistrationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, ['label' => 'Nom'])
            ->add('prenom', TextType::class, ['label' => 'Prénom'])
            ->add('email', EmailType::class, ['label' => 'Adresse e-mail'])
            ->add('organisation', TextType::class, ['label' => 'Entreprise / organisation'])
            ->add('message', TextareaType::class, ['label' => 'Message', 'attr' => ['rows' => 5]])
            ->add('submit', SubmitType::class, ['label' => 'Envoyer et accéder au CV']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => RegistrationData::class,
            'csrf_protection' => true,
            'csrf_token_id' => 'registration_form',
        ]);
    }
}
