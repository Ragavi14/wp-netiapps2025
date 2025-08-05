<?php

function setup_service() {
    register_post_type("Service List", [
        "label" => "Service List",
        "labels" => [
            "name" => "Service Page",
            "singular_name" => "Service List",
            "add_new_item" => "Add new Service List",
            "edit_item" => "Edit Service List",
            "view_item" => "View Service List",
            "view_items" => "View Service List",
            "search_items" => "Search Service List",
            "not_found" => "No service found",
            "all_items" => "All Service List",
            "archives" => "Service List archives"
        ],
        "description" => "Service List provided by Netiapps",
        "public" => true,
        'has_archive' => true,
        "show_in_rest" => true,
        "service_icon" => "dashicons-twitch",
        "rewrite" => [
            "slug" => "service-list"
        ],
        "supports" => [
            "title", "editor", "revisions", "author", "excerpt", "page_attributes","thumbnail"
        ]
       

    ]);

   
}

add_action("init", "setup_service");


?>