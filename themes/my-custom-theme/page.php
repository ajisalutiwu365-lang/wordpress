<?php
/**
 * 普通页面模板
 *
 * 这个文件用于控制 WordPress 里的“页面”类型。
 * 比如：关于我们、服务、案例、联系我们等页面。
 *
 * 注意：
 * - 首页通常由 front-page.php 控制
 * - 文章详情页通常由 single.php 控制
 * - 普通页面由 page.php 控制
 *
 * @package YourThemeName
 */

get_header(); // 引入 header.php，也就是网站顶部区域
?>

<main id="primary" class="site-main">

    <?php
    /**
     * WordPress 主循环
     *
     * have_posts()：判断当前页面是否有内容
     * the_post()：准备当前页面的数据，比如标题、正文、发布时间等
     */
    while ( have_posts() ) :
        the_post();
        ?>

        <!-- 当前页面的主体内容容器 -->
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'page-content' ); ?>>

            <!-- 页面顶部标题区域 -->
            <header class="page-content__header">
                <div class="page-content__inner">

                    <!-- 页面类型标签，仅用于视觉提示 -->
                    <p class="page-content__label">Page</p>

                    <!-- 输出当前页面标题 -->
                    <h1 class="page-content__title">
                        <?php the_title(); ?>
                    </h1>

                </div>
            </header>

            <!-- 页面正文区域 -->
            <div class="page-content__body">
                <div class="page-content__inner">

                    <?php
                    /**
                     * 输出页面正文内容
                     *
                     * 这里会显示你在 WordPress 后台页面编辑器里写的内容。
                     * 比如段落、图片、列表、按钮、短代码等。
                     */
                    the_content();
                    ?>

                </div>
            </div>

        </article>

    <?php endwhile; ?>

</main>

<?php
get_footer(); // 引入 footer.php，也就是网站底部区域
