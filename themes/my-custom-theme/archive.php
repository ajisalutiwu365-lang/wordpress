<?php
/**
 * archive.php
 *
 * 文章归档页模板。
 *
 * 当用户访问文章列表、分类页、标签页、日期归档页时，
 * WordPress 会优先尝试加载 archive.php。
 *
 * SEO 作用：
 * - 展示一组相关文章，形成内容聚合页
 * - 帮助搜索引擎理解某个分类或主题下有哪些内容
 * - 通过文章卡片内链，引导用户和搜索引擎进入 single.php 文章详情页
 */
?>

<?php
// 加载 header.php，包含网站顶部结构、导航菜单和 wp_head()
get_header();
?>

<main id="main" class="site-main archive-main">

    <!-- 归档页头部区域：显示当前列表页标题和说明 -->
    <header class="archive-header">
        <div class="container">

                    <?php
            /**
             * 获取当前归档页标题。
             *
             * SEO 目的：
             * - 分类页标题更简洁，不显示默认的“分类：”
             * - 标签页标题更简洁，不显示默认的“标签：”
             * - 其他归档页继续使用 WordPress 默认标题
             */
            if (is_category()) {
                $archive_title = single_cat_title('', false);
            } elseif (is_tag()) {
                $archive_title = single_tag_title('', false);
            } else {
                $archive_title = get_the_archive_title();
            }
            ?>

            <!--
                面包屑导航：
                告诉用户当前在文章列表或分类列表中。
            -->
            <p class="breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>">首页</a>
                <span> / </span>
                <span><?php echo esc_html($archive_title); ?></span>

            </p>

            <!--
                归档页主标题：
                如果是分类页，会显示分类名称；
                如果是标签页，会显示标签名称；
                如果是日期归档，会显示日期。
            -->
            <h1 class="archive-title"><?php echo esc_html($archive_title); ?></h1>

  
            <?php
            /**
             * 归档描述：
             * 分类和标签可以在后台填写描述。
             * 对 SEO 来说，分类描述可以帮助搜索引擎理解这个列表页的主题。
             */
            $archive_description = get_the_archive_description();

            if (!empty($archive_description)) :
            ?>
                <div class="archive-description">
                    <?php echo wp_kses_post(wpautop($archive_description)); ?>
                </div>
            <?php endif; ?>

        </div>
    </header>

    <!-- 文章列表区域 -->
    <section class="archive-content">
        <div class="container">

            <?php if (have_posts()) : ?>

                <div class="post-grid">

                    <?php
                    /**
                     * WordPress 主循环。
                     * 这里会循环输出当前归档页里的多篇文章。
                     */
                    while (have_posts()) :
                        the_post();
                    ?>

                        <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>

                            <!-- 文章卡片标题，点击后进入 single.php 文章详情页 -->
                            <h2 class="post-card__title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <!-- 文章卡片元信息：发布时间和分类 -->
                            <div class="post-card__meta">
                                <span><?php echo esc_html(get_the_date()); ?></span>

                                <?php
                                /**
                                 * 显示文章分类。
                                 * get_the_category_list() 会输出当前文章所属分类链接。
                                 */
                                $category_list = get_the_category_list('、');

                                if (!empty($category_list)) :
                                ?>
                                    <span><?php echo wp_kses_post($category_list); ?></span>
                                <?php endif; ?>
                            </div>

                            <!--
                                文章摘要：
                                the_excerpt() 会输出文章摘要。
                                如果后台没有手动填写摘要，WordPress 会自动截取正文前面一部分。
                            -->
                            <div class="post-card__excerpt">
                                <?php the_excerpt(); ?>
                            </div>

                            <!-- 阅读更多链接，引导用户进入文章详情页 -->
                            <a class="post-card__readmore" href="<?php the_permalink(); ?>">
                                阅读全文
                            </a>

                        </article>

                    <?php endwhile; ?>

                </div>

                <!--
                    分页导航：
                    当文章数量超过后台设置的每页显示数量时，会显示上一页/下一页。
                -->
                <div class="archive-pagination">
                    <?php
                    the_posts_pagination([
                        'mid_size'  => 2,
                        'prev_text' => '上一页',
                        'next_text' => '下一页',
                    ]);
                    ?>
                </div>

            <?php else : ?>

                <!-- 如果当前归档页没有文章，就显示提示 -->
                <div class="archive-empty">
                    <p>暂时没有文章。</p>
                </div>

            <?php endif; ?>

        </div>
    </section>

</main>

<?php
// 加载 footer.php，包含页脚和 wp_footer()
get_footer();
?>
