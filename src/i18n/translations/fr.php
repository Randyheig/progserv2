<?php
return [
    // Titres des pages (onglet du navigateur)
    'title_home' => 'Accueil',
    'title_map' => 'Map',
    'title_not_found' => 'Page introuvable',
    'title_park_not_found' => 'Skatepark introuvable',

    // Header
    'menu' => 'Menu',
    'menu_home' => 'Accueil',
    'menu_map' => 'Map',
    'logo_label' => 'Skatearth, accueil',

    // Footer
    'choose_language' => 'Choisir la langue',
    'legal_cgv' => "Conditions Générales de Vente (CGV) ou d'utilisation (CGU)",
    'legal_privacy' => 'Mentions légales et politique de confidentialité',

    // Accueil
    'home_heading' => 'Skatearth, les skateparks vaudois',
    'home_nearby' => 'Les skateparks les plus proches de toi',
    'home_latest' => 'Derniers skateparks ajoutés',
    'home_empty' => 'Aucun skatepark pour le moment.',

    // Recherche et filtres
    'search_label' => 'Rechercher un skatepark',
    'filters' => 'Filtres',
    'filter_size' => 'Taille',
    'filter_all' => 'Toutes',
    'filter_env' => 'Indoor / Outdoor',
    'filter_both' => 'Les deux',
    'filter_modules' => 'Modules',
    'filter_apply' => 'Appliquer',
    'filter_reset' => 'Réinitialiser',

    // Carte
    'map_heading' => 'CARTE',
    'map_label' => 'Carte des skateparks',
    'map_attribution' => '&copy; contributeurs OpenStreetMap',
    'map_count_one' => 'skatepark',
    'map_count_many' => 'skateparks',
    'map_empty' => 'Aucun skatepark ne correspond à cette recherche.',

    // Carte d'un skatepark (liste)
    'photo_of' => 'Photo de',
    'no_photo' => 'Pas de photo',
    'distance' => 'À %s km',

    // Fiche d'un skatepark
    'main_photo_of' => 'Photo principale de',
    'details' => 'Détails :',
    'modules' => 'Modules :',
    'modules_none' => 'Non renseignés',
    'address' => 'Adresse :',
    'park_map_label' => 'Carte du skatepark',

    // Comptes (connexion, création de compte)
    'title_register' => 'Créer un compte',
    'title_login' => 'Se connecter',
    'menu_login' => 'Se connecter',
    'menu_register' => 'Créer un compte',
    'menu_logout' => 'Se déconnecter',
    'register_heading' => 'CRÉER UN COMPTE',
    'login_heading' => 'SE CONNECTER',
    'field_nom' => 'Nom',
    'field_prenom' => 'Prénom',
    'field_mail_telephone' => 'E-mail ou téléphone',
    'field_npa' => 'NPA',
    'field_password' => 'Mot de passe',
    'field_password_min' => 'Mot de passe (min. 8 caractères)',
    'field_confirm_password' => 'Confirmer le mot de passe',
    'register_button' => 'Créer mon compte',
    'login_button' => 'Se connecter',
    'already_account' => 'Déjà un compte ?',
    'login_link' => 'Se connecter',
    'no_account' => 'Pas encore de compte ?',
    'register_link' => 'Créer un compte',
    'login_now' => 'Se connecter maintenant',
    'register_success' => 'Compte créé avec succès ! Tu peux maintenant te connecter.',
    'error_required' => 'Tous les champs sont obligatoires.',
    'error_password_match' => 'Les mots de passe ne correspondent pas.',
    'error_password_length' => 'Le mot de passe doit contenir au moins 8 caractères.',
    'error_account_exists' => 'Un compte existe déjà avec ce mail ou ce téléphone.',
    'error_login' => 'Mail / téléphone ou mot de passe incorrect.',

    // Profil et section admin
    'title_profile' => 'Profil',
    'title_forbidden' => 'Accès refusé',
    'forbidden_text' => "Tu n'as pas les droits nécessaires pour accéder à cette page.",
    'menu_profile' => 'Profil',
    'profile_heading' => 'PROFIL',
    'field_role' => 'Rôle',
    'admin_heading' => 'ADMINISTRATION',
    'admin_count' => 'À valider (%d)',
    'admin_accept' => 'Accepter',
    'admin_refuse' => 'Refuser',
    'admin_empty' => 'Aucun skatepark en attente.',

    // Contact et e-mails
    'title_contact' => 'Contact',
    'menu_contact' => 'Contact',
    'contact_heading' => 'NOUS CONTACTER',
    'field_name' => 'Nom',
    'field_email' => 'E-mail',
    'field_subject' => 'Sujet',
    'field_message' => 'Message',
    'contact_button' => 'Envoyer',
    'contact_success' => 'Message envoyé ! Nous te répondrons rapidement.',
    'error_email' => "L'adresse e-mail n'est pas valide.",
    'error_mail' => "Le message n'a pas pu être envoyé. Réessaie plus tard.",
    'mail_welcome_subject' => 'Bienvenue sur Skatearth !',
    'mail_welcome_body' => "Salut %s,\n\nTon compte Skatearth a bien été créé. Tu peux maintenant te connecter et ajouter tes skateparks préférés.\n\nÀ bientôt sur Skatearth !",

    // Page 404
    'not_found_text' => "Cette page n'existe pas ou n'est pas accessible.",
    'back_home' => "Retour à l'accueil",

    // Valeurs venant de la base de données
    'environnements' => [
        'outdoor' => 'Outdoor',
        'indoor' => 'Indoor',
    ],
    'module_names' => [
        'rampe' => 'Rampe',
        'box' => 'Box',
        'flat' => 'Flat',
        'quarter' => 'Quarter',
        'rail' => 'Rail',
        'curb' => 'Curb',
        'bowl' => 'Bowl',
        'autre' => 'Autre',
    ],
];
