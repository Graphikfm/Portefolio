<?php
function astra_child_enqueue_styles() {
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('child-style', get_stylesheet_uri(), array('parent-style'));
}
add_action('wp_enqueue_scripts', 'astra_child_enqueue_styles');

function lh_admin_scripts() {
    wp_enqueue_media();
    wp_enqueue_script('jquery');
}
add_action('admin_enqueue_scripts', 'lh_admin_scripts');


// DECLARATION MENU
function portfolio_register_menus() {

    register_nav_menus([
        'Main nav' => 'Menu principal'
    ]);

}
add_action('after_setup_theme', 'portfolio_register_menus');


// CPT

function create_cpt_projets() {
    register_post_type('projet', [
         'labels' => [
            'name' => 'Projets',
            'singular_name' => 'Projet',
            'add_new' => 'Ajouter',
            'add_new_item' => 'Ajouter un projet',
            'edit_item' => 'Modifier le projet',
            'new_item' => 'Nouveau projet',
            'view_item' => 'Voir le projet',
            'all_items' => 'Tous les projets',
            'menu_name' => 'Projets',
        ],
        'public' => true,
        'menu_icon' => 'dashicons-portfolio',
        'supports' => ['title', 'editor', 'thumbnail'],
        'has_archive' => true,
        'rewrite' => ['slug' => 'projets'],
        'show_in_rest' => true
    ]);
}

// LES TAXOS

// TYPE DE PROJET 
function create_taxonomie_projet() {
    register_taxonomy('type_projet', 'projet', [
        'label' => 'Types de projets',
        'hierarchical' => true,
        'show_in_rest' => true
    ]);
}

// CONTEXTE PRO OU SCOLAIRE
function create_taxonomie_contexte() {
    register_taxonomy('contexte_projet', 'projet', [
        'label' => 'Contexte du projet',
        'hierarchical' => true,
        'show_in_rest' => true
    ]);
}


// TECHNOS UTILISEES
function create_taxonomie_technologies() {

    $labels = [
        'name'              => 'Technologies',
        'singular_name'     => 'Technologie',
        'search_items'      => 'Rechercher une technologie',
        'all_items'         => 'Toutes les technologies',
        'edit_item'         => 'Modifier la technologie',
        'update_item'       => 'Mettre à jour la technologie',
        'add_new_item'      => 'Ajouter une technologie',
        'new_item_name'     => 'Nouvelle technologie',
        'menu_name'         => 'Technologies',
    ];

    register_taxonomy('technologie', ['projet'], [
        'labels'            => $labels,
        'hierarchical'      => false,
        'public'            => true,
        'show_ui'           => true, 
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => ['slug' => 'technologie'],
    ]);
}
// Scripts
function fm_enqueue_scripts() {

    wp_enqueue_script(
        'fm-scripts',
        get_stylesheet_directory_uri() . '/scripts.js',
        array(),
        '1.0',
        true
    );

}

add_action('init', 'create_cpt_projets');
add_action('init', 'create_taxonomie_projet');
add_action('init', 'create_taxonomie_contexte');
add_action('init', 'create_taxonomie_technologies');
add_action('wp_enqueue_scripts', 'fm_enqueue_scripts');


