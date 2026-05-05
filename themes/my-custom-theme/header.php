<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>

    <!-- 网站字符编码 -->
    <meta charset="<?php bloginfo( 'charset' ); ?>">

    <!-- 移动端响应式视口设置 -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php
    /**
     * wp_head()
     *
     * WordPress 必须保留的函数。
     * 主题样式、插件脚本、SEO 插件信息等，很多都会通过这里输出。
     */
    wp_head();
    ?>

</head>

<body <?php body_class(); ?>>

<?php
/**
 * wp_body_open()
 *
 * WordPress 推荐保留的函数。
 * 一些插件、统计代码、辅助功能脚本可能会用到它。
 */
wp_body_open();
?>

<header class="site-header">

    <div class="site-header__inner">

        <!-- 网站 Logo / 网站名称 -->
        <a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <?php bloginfo( 'name' ); ?>
        </a>

        <!-- 主导航 -->
        <nav class="site-nav" aria-label="主导航">

            <?php
            /**
             * 输出后台设置的主菜单
             *
             * theme_location => primary
             * 表示这里调用的是注册到 primary 位置的菜单。
             *
             * 所以导航链接不在 header.php 里改，
             * 而是在 WordPress 后台菜单里改。
             */
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'site-nav__list',
                    'fallback_cb'    => false,
                )
            );
            ?>

        </nav>

    </div>

</header>
