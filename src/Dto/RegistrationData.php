<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

/** Objet temporaire : les réponses ne sont ni enregistrées en base ni envoyées par e-mail. */
final class RegistrationData
{
    #[Assert\NotBlank(message: 'Indiquez votre nom.')]
    public string $nom = '';

    #[Assert\NotBlank(message: 'Indiquez votre prénom.')]
    public string $prenom = '';

    #[Assert\NotBlank(message: 'Indiquez votre adresse e-mail.')]
    #[Assert\Email(message: 'Saisissez une adresse e-mail valide.')]
    public string $email = '';

    #[Assert\NotBlank(message: 'Indiquez votre entreprise ou organisation.')]
    public string $organisation = '';

    #[Assert\NotBlank(message: 'Écrivez un court message.')]
    public string $message = '';
}
