<?php
/**
 * The template for displaying search results pages.
 *
 * @package YourThemeName
 */

get_header();
?>

<main id="primary" class="site-main">

    <section class="search-page">
        <div class="search-page__inner">

            <header class="search-page__header">
                <p class="search-page__label">Search</p>

                <h1 class="search-page__title">
                    <?php
                    printf(
                        esc_html__( '搜索结果：%s', 'your-theme-name' ),
                        '<span>' . esc_html( get_search_query() ) . '</span>'
                    );
                    ?>
                </h1>

                <p class="search-page__description">
                    下面是与你搜索内容相关的站内文章和页面。
                </p>

                <div class="search-page__form">
                    <?php get_search_form(); ?>
                </div>
            </header>

            <?php if ( have_posts() ) : ?>

                <div class="search-results-list">

                    <?php
                    while ( have_posts() ) :
                        the_post();
                        ?>

                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'search-result-card' ); ?>>

                            <h2 class="search-result-card__title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <div class="search-result-card__meta">
                                <span><?php echo esc_html( get_the_date() ); ?></span>
                                <span><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></span>
                            </div>

                            <div class="search-result-card__excerpt">
                                <?php the_excerpt(); ?>
                            </div>

                            <a class="search-result-card__more" href="<?php the_permalink(); ?>">
                                阅读更多
                            </a>

                        </article>

                    <?php endwhile; ?>

                </div>

                <div class="search-page__pagination">
                    <?php
                    the_posts_pagination(
                        array(
                            'mid_size'  => 2,
                            'prev_text' => '上一页',
                            'next_text' => '下一页',
                        )
                    );
                    ?>
                </div>

            <?php else : ?>

                <section class="search-no-results">
                    <h2 class="search-no-results__title">
                        没有找到相关内容
                    </h2>

                    <p class="search-no-results__text">
                        你可以尝试换一个关键词，或者返回首页浏览其他内容。
                    </p>

                    <div class="search-no-results__form">
                        <?php get_search_form(); ?>
                    </div>

                    <a class="search-no-results__button" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                        返回首页
                    </a>
                </section>

            <?php endif; ?>

        </div>
    </section>

</main>

<?php
get_footer();
