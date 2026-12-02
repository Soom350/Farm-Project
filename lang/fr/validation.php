<?php

return [
    'required' => 'Veuillez remplir ce champ.',
    'lowercase' => 'Utilisez uniquement des minuscules.',
    'email' => 'Saisissez une adresse e-mail valide.',
    'string' => 'Saisissez du texte dans ce champ.',
    'max' => ['string' => 'Ce champ accepte au maximum :max caractères.'],
    'confirmed' => 'Les deux saisies du champ « :attribute » doivent être identiques.',
    'password' => [
        'mixed' => 'Le mot de passe doit contenir au moins une majuscule et une minuscule.',
        'numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
        'symbols' => 'Le mot de passe doit contenir au moins un caractère spécial.',
    ],
    'custom' => [
        'password' => [
            'confirmed' => 'Les deux mots de passe doivent être identiques.',
            'min' => 'Le mot de passe doit contenir au moins :min caractères.',
            'max' => 'Le mot de passe doit contenir au maximum :max caractères.',
        ],
    ],
    'attributes' => ['password' => 'mot de passe'],
];
