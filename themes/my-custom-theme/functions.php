<?php
/**
 * 主题功能文件
 *
 * 这个文件用于：
 * - 开启主题基础功能
 * - 注册导航菜单
 * - 加载 CSS 和 JS
 * - 调整搜索结果
 * - 调整文章摘要
 *
 * @package MyCustomTheme
 */

/**
 * 开启主题基础功能
 */
function my_custom_theme_setup() {

    // 让 WordPress 自动管理页面 <title>
    add_theme_support( 'title-tag' );

    // 开启文章和页面的特色图片功能
    add_theme_support( 'post-thumbnails' );

    // 开启 HTML5 输出支持，让搜索表单、评论、图库等结构更标准
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    // 注册主导航菜单位置
    register_nav_menus(
        array(
            'primary' => '主导航',
        )
    );
}
add_action( 'after_setup_theme', 'my_custom_theme_setup' );

/**
 * 加载主题样式和脚本
 *
 * 当前加载：
 * - style.css
 * - assets/css/main.css
 * - assets/js/main.js
 */
function my_custom_theme_assets() {

    // 加载主题根目录下的 style.css
    wp_enqueue_style(
        'my-custom-theme-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' )
    );

    // 加载 assets/css/main.css
    wp_enqueue_style(
        'my-custom-theme-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array(),
        wp_get_theme()->get( 'Version' )
    );

    // 加载 assets/js/main.js
    wp_enqueue_script(
        'my-custom-theme-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        wp_get_theme()->get( 'Version' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'my_custom_theme_assets' );

/**
 * 隐藏前台顶部管理工具栏
 *
 * 如果你想前台看起来更干净，可以保留。
 * 如果你想在前台快速进入后台编辑页面，可以删除这一行。
 */
add_filter( 'show_admin_bar', '__return_false' );

/**
 * 搜索结果排除首页
 *
 * 避免用户搜索时把“首页”作为普通搜索结果显示出来。
 */
function my_custom_theme_exclude_front_page_from_search( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
        $front_page_id = (int) get_option( 'page_on_front' );

        if ( $front_page_id ) {
            $query->set( 'post__not_in', array( $front_page_id ) );
        }
    }
}
add_action( 'pre_get_posts', 'my_custom_theme_exclude_front_page_from_search' );

/**
 * 设置文章摘要长度
 *
 * 影响 search.php、archive.php 等模板中 the_excerpt() 的输出长度。
 */
function my_custom_theme_excerpt_length( $length ) {
    return 32;
}
add_filter( 'excerpt_length', 'my_custom_theme_excerpt_length' );

/**
 * 修改文章摘要结尾符号
 */
function my_custom_theme_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'my_custom_theme_excerpt_more' );
