<?php

namespace RalfHortt\CustomPostTypePress\PostTypes;

use RalfHortt\CustomPostType\PostType;
use WP_Post;
use WP_Post_Type;

class PressRelease extends PostType
{
    protected string $slug = 'press';

    public function getConfig(): array
    {
        return [
            'public' => true,
            'publicly_queryable' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'query_var' => true,
            'rewrite' => [
                'slug' => _x('press-release', 'Post Type Slug', 'custom-post-type-press'),
                'with_front' => false,
            ],
            'capability_type' => 'post',
            'has_archive' => true,
            'hierarchical' => false,
            'menu_position' => null,
            'menu_icon' => 'dashicons-media-text',
            'supports' => [
                'title',
                'excerpt',
                'thumbnail',
                'editor',
            ],
            'show_in_rest' => true,
        ];
    }

    /**
     * Labels.
     *
     * @return array
     **/
    public function getLabels() : array
    {
        return [
            'name'                  => _x('Press Releases', 'post type general name', 'custom-post-type-press'),
            'singular_name'         => _x('Press Release', 'post type singular name', 'custom-post-type-press'),
            'add_new'               => _x('Add New', 'Press Release', 'custom-post-type-press'),
            'add_new_item'          => __('Add New Press Release', 'custom-post-type-press'),
            'edit_item'             => __('Edit Press Release', 'custom-post-type-press'),
            'new_item'              => __('New Press Release', 'custom-post-type-press'),
            'view_item'             => __('View Press Release', 'custom-post-type-press'),
            'view_items'            => __('View Press Releases', 'custom-post-type-press'),
            'search_items'          => __('Search Press Releases', 'custom-post-type-press'),
            'not_found'             => __('No Press Releases found', 'custom-post-type-press'),
            'not_found_in_trash'    => __('No Press Releases found in Trash', 'custom-post-type-press'),
            'parent_item_colon'     => __('Parent Press Release', 'custom-post-type-press'),
            'all_items'             => __('All Press Releases', 'custom-post-type-press'),
            'archives'              => __('Press Release Archives', 'custom-post-type-press'),
            'attributes'            => __('Press Release Attributes', 'custom-post-type-press'),
            'insert_into_item'      => __('Insert into press release', 'custom-post-type-press'),
            'uploaded_to_this_item' => __('Uploaded to this press release', 'custom-post-type-press'),
            'featured_image'        => __('Featured image', 'custom-post-type-press'),
            'set_featured_image'    => __('Set featured image', 'custom-post-type-press'),
            'remove_featured_image' => __('Remove featured image', 'custom-post-type-press'),
            'use_featured_image'    => __('Use as featured image', 'custom-post-type-press'),
            'menu_name'             => _x('Press Releases', 'post type general name', 'custom-post-type-press'),
            'filter_items_list'     => __('Press Releases', 'custom-post-type-press'),
            'items_list_navigation' => __('Press Releases', 'custom-post-type-press'),
            'items_list'            => __('Press Releases', 'custom-post-type-press'),
        ];
    }

    /**
     * Update messages.
     *
     * @param WP_Post      $post     Post object
     * @param string       $postType Post type slug
     * @param WP_Post_Type $postType Post type slug
     *
     * @return array Update messages
     **/
    public function getPostUpdateMessages(\WP_Post $post, string $postType, \WP_Post_Type $postTypeObjects) : array
    {
        $messages = [
            0  => '', // Unused. Messages start at index 1.
            1  => __('Press release updated.', 'custom-post-type-press'),
            2  => __('Custom field updated.'),
            3  => __('Custom field deleted.'),
            4  => __('Press release updated.', 'custom-post-type-press'),
            5  => isset($_GET['revision']) ? sprintf(__('Press release restored to revision from %s', 'custom-post-type-press'), wp_post_revision_title((int) $_GET['revision'], false)) : false,
            6  => __('Press release published.', 'custom-post-type-press'),
            7  => __('Press release saved.', 'custom-post-type-press'),
            8  => __('Press release submitted.', 'custom-post-type-press'),
            9  => sprintf(__('Press release scheduled for: <strong>%1$s</strong>.', 'custom-post-type-press'), date_i18n(__('M j, Y @ G:i', 'custom-post-type-press'), strtotime($post->post_date))),
            10 => __('Press release draft updated.', 'custom-post-type-press'),
        ];

        if (!$postTypeObjects->publicly_queryable) {
            return $messages;
        }

        $permalink = get_permalink($post->ID);
        $view_link = sprintf(' <a href="%s">%s</a>', esc_url($permalink), __('View press release', 'custom-post-type-press'));
        $messages[1] .= $view_link;
        $messages[6] .= $view_link;
        $messages[9] .= $view_link;

        $preview_permalink = add_query_arg('preview', 'true', $permalink);
        $preview_link = sprintf(' <a target="_blank" href="%s">%s</a>', esc_url($preview_permalink), __('Preview press release', 'custom-post-type-press'));
        $messages[8] .= $preview_link;
        $messages[10] .= $preview_link;

        return $messages;
    }
}
