<?php

function setup_career() {
    register_post_type("Career Page", [
        "label" => "Career Page",
        "labels" => [
            "name" => "Career Page",
            "singular_name" => "Career Page",
            "add_new_item" => "Add new Career Page",
            "edit_item" => "Edit Career Page",
            "view_item" => "View Career Page",
            "view_items" => "View Career Page",
            "search_items" => "Search Career Page",
            "not_found" => "No Career Page found",
            "all_items" => "All Career Page",
            "archives" => "Career Page archives"
        ],
        "description" => "Career Page provided by Netiapps",
        "public" => true,
        'has_archive' => true,
        "show_in_rest" => true,
        "career_icon" => "dashicons-twitch",
        "rewrite" => [
            "slug" => "career-page"
        ],
        "supports" => [
            "title", "editor", "revisions", "author", "excerpt", "page_attributes","thumbnail"
        ]
       

    ]);

   
}

add_action("init", "setup_career");


?>