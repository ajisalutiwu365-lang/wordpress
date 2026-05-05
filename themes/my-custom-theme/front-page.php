<?php get_header(); ?>

<main id="main" class="site-main">

    <section class="hero">
        <div class="container">
            <h1>这是我的代码开发首页</h1>
            <p>这个首页由 front-page.php 控制，不再依赖拖拽编辑器。</p>
        </div>
    </section>

    <section class="services">
        <div class="container">
            <h2>服务内容</h2>

            <div class="service-grid">

                <article class="service-card">
                    <h3>网站开发</h3>
                    <p>使用 WordPress 自定义主题开发轻量、可维护的网站。</p>
                </article>

                <article class="service-card">
                    <h3>功能定制</h3>
                    <p>通过 Hooks、自定义文章类型和插件实现复杂功能。</p>
                </article>

                <article class="service-card">
                    <h3>性能优化</h3>
                    <p>减少冗余代码，优化 CSS、JS、图片和页面结构。</p>
                </article>

            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
