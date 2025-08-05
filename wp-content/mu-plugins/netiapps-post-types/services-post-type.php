<?php

function setup_services() {
    register_post_type("Services", [
        "label" => "Services",
        "labels" => [
            "name" => "Services",
            "singular_name" => "Services",
            "add_new_item" => "Add new Services",
            "edit_item" => "Edit Services",
            "view_item" => "View Services",
            "view_items" => "View Services",
            "search_items" => "Search Services",
            "not_found" => "No Services found",
            "all_items" => "All Services",
            "archives" => "Services archives"
        ],
        "description" => "Services provided by Netiapps",
        "public" => true,
        'has_archive' => true,
        "show_in_rest" => true,
        "menu_icon" => "dashicons-images-alt2",
        "rewrite" => [
            "slug" => "services"
        ],
        "supports" => [
            "title", "editor", "thumbnail", "revisions", "author", "excerpt", "page_attributes"
        ]
    ]);
}

add_action("init", "setup_services");


?>