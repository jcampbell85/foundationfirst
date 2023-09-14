<?php
namespace FFV\options_pages;

if(!defined('ABSPATH')){ exit; }

function create_options_pages(){
  if(function_exists('acf_add_options_page')){
    acf_add_options_page(array(
      'page_title' => esc_html__('FFV Settings', 'ffv'),
      'menu_title' => esc_html__('FFV Settings', 'ffv'),
      'menu_slug' => 'ffv-settings',
      'parent_slug' => '',
      'capability' => 'customize'
    ));

    acf_add_options_sub_page(array(
      'page_title' => esc_html__('Company Information', 'ffv'),
      'menu_title' => esc_html__('Company Information', 'ffv'),
      'parent_slug' => 'ffv-settings'
    ));

    acf_add_options_sub_page(array(
      'page_title' => esc_html__('Header Settings', 'ffv'),
      'menu_title' => esc_html__('Header Settings', 'ffv'),
      'parent_slug' => 'ffv-settings'
    ));

    acf_add_options_sub_page(array(
      'page_title' => esc_html__('Footer Settings', 'ffv'),
      'menu_title' => esc_html__('Footer Settings', 'ffv'),
      'parent_slug' => 'ffv-settings'
    ));

    acf_add_options_sub_page(array(
      'page_title' => esc_html__('Site Defaults', 'ffv'),
      'menu_title' => esc_html__('Site Defaults', 'ffv'),
      'parent_slug' => 'ffv-settings'
    ));

    acf_add_options_sub_page(array(
      'page_title' => esc_html__('Events Page Intro Settings', 'ffv'),
      'menu_title' => esc_html__('Events Page Intro', 'ffv'),
      'parent_slug' => 'edit.php?post_type=tribe_events'
    ));
  }
}