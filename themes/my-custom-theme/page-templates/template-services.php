<?php
/**
 * Template Name: 服务页模板
 * Template Post Type: page
 *
 * 这个文件是一个“自定义页面模板”。
 * 它不会自动控制所有页面，而是需要你在 WordPress 后台手动选择。
 *
 * 使用场景：
 * - 服务页面
 * - 业务介绍页面
 * - 网站开发服务页
 *
 * 好处：
 * - 不依赖页面 URL
 * - 页面别名是中文或英文都可以使用
 * - 可以给服务页做专门布局
 *
 * @package YourThemeName
 */

get_header(); // 引入网站顶部 header.php
?>

<main id="primary" class="site-main">

    <?php
    /**
     * WordPress 主循环
     *
     * 即使这是自定义页面模板，也仍然需要主循环。
     * 因为页面标题、正文内容都来自 WordPress 后台当前页面。
     */
    while ( have_posts() ) :
        the_post();
        ?>

        <!-- 服务页整体容器 -->
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'service-page' ); ?>>

            <!-- 服务页顶部 Hero 区域 -->
            <section class="service-hero">
                <div class="service-page__inner">

                    <!-- 小标签，用来提示当前页面类型 -->
                    <p class="service-hero__label">Services</p>

                    <!-- 输出当前页面标题，比如“服务” -->
                    <h1 class="service-hero__title">
                        <?php the_title(); ?>
                    </h1>

                    <!-- 服务页简介文字 -->
                    <p class="service-hero__description">
                        我们提供 WordPress 自定义主题开发、页面结构优化和网站性能优化服务，帮助网站拥有更清晰的结构、更快的加载速度和更好的用户体验。
                    </p>

                </div>
            </section>

           <?php
/**
 * 页面后台正文内容区域
 *
 * 只有当后台编辑器里真的写了内容时，才显示这个区域。
 * 这样可以避免前台出现一块空白卡片。
 */
if ( trim( get_the_content() ) ) :
    ?>

    <section class="service-content">
        <div class="service-page__inner">

            <?php
            /**
             * 输出后台编辑器里的页面正文内容
             *
             * 这里会显示你在 WordPress 后台“服务”页面里写的内容。
             */
            the_content();
            ?>

        </div>
    </section>

<?php endif; ?>


            <!-- 服务项目卡片区域 -->
            <section class="service-list">
                <div class="service-page__inner">

                    <!-- 区块标题 -->
                    <header class="service-section-header">
                        <p class="service-section-header__label">What We Do</p>
                        <h2 class="service-section-header__title">服务内容</h2>
                        <p class="service-section-header__text">
                            根据网站不同阶段的需求，提供从主题开发到结构优化的一体化服务。
                        </p>
                    </header>

                    <!-- 服务卡片列表 -->
                    <div class="service-cards">

                        <!-- 服务卡片 1 -->
                        <div class="service-card">
                            <h3 class="service-card__title">WordPress 主题开发</h3>
                            <p class="service-card__text">
                                根据网站需求开发轻量、清晰、可维护的 WordPress 自定义主题，减少对复杂拖拽编辑器的依赖。
                            </p>
                        </div>

                        <!-- 服务卡片 2 -->
                        <div class="service-card">
                            <h3 class="service-card__title">页面结构优化</h3>
                            <p class="service-card__text">
                                优化首页、服务页、文章页、分类页等核心页面结构，让内容层级更清楚，也更利于搜索引擎理解。
                            </p>
                        </div>

                        <!-- 服务卡片 3 -->
                        <div class="service-card">
                            <h3 class="service-card__title">性能优化</h3>
                            <p class="service-card__text">
                                优化 CSS、JS、图片和页面加载结构，减少冗余资源，让网站打开速度更快。
                            </p>
                        </div>

                    </div>

                </div>
            </section>

            <!-- 工作流程区域 -->
            <section class="service-process">
                <div class="service-page__inner">

                    <header class="service-section-header">
                        <p class="service-section-header__label">Process</p>
                        <h2 class="service-section-header__title">服务流程</h2>
                    </header>

                    <!-- 流程列表 -->
                    <div class="process-list">

                        <div class="process-item">
                            <span class="process-item__number">01</span>
                            <h3 class="process-item__title">需求沟通</h3>
                            <p class="process-item__text">
                                了解网站目标、页面需求、内容结构和当前问题。
                            </p>
                        </div>

                        <div class="process-item">
                            <span class="process-item__number">02</span>
                            <h3 class="process-item__title">结构设计</h3>
                            <p class="process-item__text">
                                规划页面模板、导航结构、内容模块和基础 SEO 结构。
                            </p>
                        </div>

                        <div class="process-item">
                            <span class="process-item__number">03</span>
                            <h3 class="process-item__title">开发上线</h3>
                            <p class="process-item__text">
                                完成主题开发、页面调试、响应式适配和基础性能优化。
                            </p>
                        </div>

                    </div>

                </div>
            </section>

            <!-- 联系引导区域 -->
            <section class="service-cta">
                <div class="service-page__inner">
                    <div class="service-cta__box">

                        <h2 class="service-cta__title">
                            需要一个更清晰、更轻量的网站？
                        </h2>

                        <p class="service-cta__text">
                            如果你正在准备搭建 WordPress 网站，或者想优化现有网站结构，可以通过联系页面进一步沟通。
                        </p>

                        <a class="service-cta__button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
                            联系我们
                        </a>

                    </div>
                </div>
            </section>

        </article>

    <?php endwhile; ?>

</main>

<?php
get_footer(); // 引入网站底部 footer.php
