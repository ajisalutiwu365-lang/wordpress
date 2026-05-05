<?php
/**
 * single.php
 *
 * 文章详情页模板。
 * 当用户打开一篇普通文章时，WordPress 会优先加载这个文件。
 *
 * SEO 作用：
 * - 使用 article 表示文章主体
 * - 使用 h1 输出文章唯一主标题
 * - 输出发布时间和更新时间
 * - 输出文章分类，方便用户和搜索引擎理解内容归属
 * - 使用语义化结构，让页面更适合搜索引擎抓取
 */
?>

<?php
// 加载 header.php，包含网站顶部结构、导航菜单和 wp_head()
get_header();
?>

<main id="main" class="site-main single-main">

    <?php
    /**
     * WordPress 主循环。
     *
     * have_posts()：判断当前页面是否有文章数据。
     * the_post()：准备当前文章数据，之后才能使用 the_title()、the_content() 等函数。
     */
    if (have_posts()) :
        while (have_posts()) :
            the_post();
    ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class('single-article'); ?>>

                <!-- 文章头部区域：放面包屑、标题、时间等重要信息 -->
                <header class="single-header">
                    <div class="container">

                        <!--
                            面包屑导航：
                            作用是告诉用户和搜索引擎当前文章所在的位置。
                            对 SEO 和用户体验都有帮助。
                        -->
                        <p class="breadcrumb">
                            <a href="<?php echo esc_url(home_url('/')); ?>">首页</a>
                            <span> / </span>

                            <?php
                            /**
                             * 获取当前文章所属分类。
                             * 一篇文章可以属于多个分类，这里先取第一个分类用于面包屑展示。
                             */
                            $categories = get_the_category();

                            if (!empty($categories)) :
                                $category = $categories[0];
                            ?>
                                <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
                                    <?php echo esc_html($category->name); ?>
                                </a>
                                <span> / </span>
                            <?php endif; ?>

                            <span><?php the_title(); ?></span>
                        </p>

                        <!--
                            文章主标题：
                            SEO 上每篇文章详情页建议有且只有一个核心 H1。
                        -->
                        <h1 class="single-title"><?php the_title(); ?></h1>

                        <!--
                            文章元信息：
                            发布时间和更新时间可以帮助用户判断内容新鲜度。
                            对教程、指南、SEO 内容类文章尤其重要。
                        -->
                        <div class="single-meta">
                            <span>发布于 <?php echo esc_html(get_the_date()); ?></span>
                            <span>更新于 <?php echo esc_html(get_the_modified_date()); ?></span>
                        </div>

                    </div>
                </header>

                <!--
                    文章正文区域：
                    the_content() 会输出后台文章编辑器里写的正文内容。
                -->
                <section class="single-content">
                    <div class="container">
                        <?php the_content(); ?>
                    </div>
                </section>

            </article>

    <?php
        endwhile;
    endif;
    ?>

</main>

<?php
// 加载 footer.php，包含页脚和 wp_footer()
get_footer();
?>
