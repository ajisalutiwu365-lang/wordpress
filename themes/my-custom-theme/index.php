<?php get_header(); ?>

<main class="site-main">
    <section class="hero">
        <h1>我的自定义 WordPress 主题已经运行</h1>
        <p>这是你用代码开发的第一个 WordPress 主题。</p>
    </section>

    <?php if (have_posts()) : ?>
        <section class="post-list">
            <?php while (have_posts()) : the_post(); ?>
                <article class="post-card">
                    <h2 class="post-card__title">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h2>

                    <div class="post-card__excerpt">
                        <?php the_excerpt(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </section>
    <?php else : ?>
        <p>暂无内容。</p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
