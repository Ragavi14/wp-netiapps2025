<?php

function setup_careers() {
    register_post_type("Careers", [
        "label" => "Careers",
        "labels" => [
            "name" => "Careers",
            "singular_name" => "Careers",
            "add_new_item" => "Add new Careers",
            "edit_item" => "Edit Careers",
            "view_item" => "View Careers",
            "view_items" => "View Careers",
            "search_items" => "Search Careers",
            "not_found" => "No Careers found",
            "all_items" => "All Careers",
            "archives" => "Careers archives"
        ],
        "description" => "Careers provided by Netiapps",
        "public" => true,
        'has_archive' => true,
        "show_in_rest" => true,
        "menu_icon" => "dashicons-images-alt2",
        "rewrite" => [
            "slug" => "careers"
        ],
        "supports" => [
            "title", "editor", "thumbnail", "revisions", "author", "excerpt", "page_attributes"
        ]
    ]);
}

add_action("init", "setup_careers");


?>