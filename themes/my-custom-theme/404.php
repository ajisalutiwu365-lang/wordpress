<?php
/**
 * The template for displaying 404 pages.
 *
 * @package YourThemeName
 */

get_header();
?>

<main id="primary" class="site-main">

    <section class="error-404 not-found">
        <div class="error-404__inner">

            <p class="error-404__label">404</p>

            <h1 class="error-404__title">
                页面没有找到
            </h1>

            <p class="error-404__text">
                抱歉，你访问的页面不存在，可能是链接输入错误，或者该页面已经被移动或删除。
            </p>

            <div class="error-404__search">
                <?php get_search_form(); ?>
            </div>

            <div class="error-404__actions">
                <a class="error-404__button" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    返回首页
                </a>

                <a class="error-404__link" href="<?php echo esc_url( home_url( '/services/' ) ); ?>">
                    查看服务
                </a>

                <a class="error-404__link" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">
                    浏览文章
                </a>

                <a class="error-404__link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
                    联系我们
                </a>
            </div>

        </div>
    </section>

</main>

<?php
get_footer();
