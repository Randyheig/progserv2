<?php
return [
    // Titres des pages (onglet du navigateur)
    'title_home' => 'Home',
    'title_map' => 'Map',
    'title_not_found' => 'Page not found',
    'title_park_not_found' => 'Skatepark not found',

    // Header
    'menu' => 'Menu',
    'menu_home' => 'Home',
    'menu_map' => 'Map',
    'logo_label' => 'Skatearth, home',

    // Footer
    'choose_language' => 'Choose the language',
    'legal_cgv' => 'Terms and Conditions of Sale or Use',
    'legal_privacy' => 'Legal notice and privacy policy',

    // Accueil
    'home_heading' => 'Skatearth, the skateparks of Vaud',
    'home_nearby' => 'The skateparks closest to you',
    'home_latest' => 'Latest skateparks added',
    'home_empty' => 'No skatepark yet.',

    // Recherche et filtres
    'search_label' => 'Search for a skatepark',
    'filters' => 'Filters',
    'filter_size' => 'Size',
    'filter_all' => 'All',
    'filter_env' => 'Indoor / Outdoor',
    'filter_both' => 'Both',
    'filter_modules' => 'Features',
    'filter_apply' => 'Apply',
    'filter_reset' => 'Reset',

    // Carte
    'map_heading' => 'MAP',
    'map_label' => 'Map of the skateparks',
    'map_attribution' => '&copy; OpenStreetMap contributors',
    'map_count_one' => 'skatepark',
    'map_count_many' => 'skateparks',
    'map_empty' => 'No skatepark matches this search.',

    // Carte d'un skatepark (liste)
    'photo_of' => 'Photo of',
    'no_photo' => 'No photo',
    'distance' => '%s km away',

    // Fiche d'un skatepark
    'main_photo_of' => 'Main photo of',
    'details' => 'Details:',
    'modules' => 'Features:',
    'modules_none' => 'Not specified',
    'address' => 'Address:',
    'park_map_label' => 'Map of the skatepark',

    // Accounts (login, sign up)
    'title_register' => 'Create an account',
    'title_login' => 'Log in',
    'menu_login' => 'Log in',
    'menu_register' => 'Create an account',
    'menu_logout' => 'Log out',
    'register_heading' => 'CREATE AN ACCOUNT',
    'login_heading' => 'LOG IN',
    'field_nom' => 'Last name',
    'field_prenom' => 'First name',
    'field_mail_telephone' => 'E-mail or phone',
    'field_npa' => 'Postcode',
    'field_password' => 'Password',
    'field_password_min' => 'Password (min. 8 characters)',
    'field_confirm_password' => 'Confirm password',
    'register_button' => 'Create my account',
    'login_button' => 'Log in',
    'already_account' => 'Already have an account?',
    'login_link' => 'Log in',
    'no_account' => 'No account yet?',
    'register_link' => 'Create an account',
    'login_now' => 'Log in now',
    'register_success' => 'Account created! You can now log in.',
    'error_required' => 'All fields are required.',
    'error_password_match' => 'The passwords do not match.',
    'error_password_length' => 'The password must be at least 8 characters long.',
    'error_account_exists' => 'An account already exists with this e-mail or phone.',
    'error_login' => 'Wrong e-mail / phone or password.',

    // Profile and admin section
    'title_profile' => 'Profile',
    'title_forbidden' => 'Access denied',
    'forbidden_text' => "You don't have permission to access this page.",
    'menu_profile' => 'Profile',
    'profile_heading' => 'PROFILE',
    'field_role' => 'Role',
    'admin_heading' => 'ADMINISTRATION',
    'admin_count' => 'To review (%d)',
    'admin_accept' => 'Accept',
    'admin_refuse' => 'Refuse',
    'admin_empty' => 'No skatepark waiting for review.',

    // Contact and e-mails
    'title_contact' => 'Contact',
    'menu_contact' => 'Contact',
    'contact_heading' => 'CONTACT US',
    'field_name' => 'Name',
    'field_email' => 'E-mail',
    'field_subject' => 'Subject',
    'field_message' => 'Message',
    'contact_button' => 'Send',
    'contact_success' => 'Message sent! We will get back to you soon.',
    'error_email' => 'The e-mail address is not valid.',
    'error_mail' => 'The message could not be sent. Please try again later.',
    'mail_welcome_subject' => 'Welcome to Skatearth!',
    'mail_welcome_body' => "Hi %s,\n\nYour Skatearth account has been created. You can now log in and add your favourite skateparks.\n\nSee you soon on Skatearth!",

    // Page 404
    'not_found_text' => 'This page does not exist or is not available.',
    'back_home' => 'Back to home',

    // Valeurs venant de la base de données
    'environnements' => [
        'outdoor' => 'Outdoor',
        'indoor' => 'Indoor',
    ],
    'module_names' => [
        'rampe' => 'Ramp',
        'box' => 'Box',
        'flat' => 'Flat',
        'quarter' => 'Quarter pipe',
        'rail' => 'Rail',
        'curb' => 'Curb',
        'bowl' => 'Bowl',
        'autre' => 'Other',
    ],
];
