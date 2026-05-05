<?php
/**
 * Template Name: 关于我们页模板
 * Template Post Type: page
 *
 * 这个文件是“关于我们”页面的自定义页面模板。
 *
 * 用途：
 * - 介绍网站或团队
 * - 展示工作理念
 * - 增强用户信任感
 *
 * 使用方式：
 * 进入 WordPress 后台 > 页面 > 关于我们 > 编辑，
 * 在右侧“模板”里选择“关于我们页模板”。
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
     * 用来获取当前页面的标题、正文等数据。
     */
    while ( have_posts() ) :
        the_post();
        ?>

        <!-- 关于我们页整体容器 -->
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'about-page' ); ?>>

            <!-- 关于我们页顶部 Hero 区域 -->
            <section class="about-hero">
                <div class="about-page__inner">

                    <!-- 页面小标签 -->
                    <p class="about-hero__label">About Us</p>

                    <!-- 输出当前页面标题，比如“关于我们” -->
                    <h1 class="about-hero__title">
                        <?php the_title(); ?>
                    </h1>

                    <!-- 页面简介 -->
                    <p class="about-hero__description">
                        我们专注于 WordPress 自定义主题开发、网站结构优化和轻量化页面建设，帮助网站拥有更清晰的结构、更稳定的模板和更好的访问体验。
                    </p>

                </div>
            </section>

            <?php
            /**
             * 页面后台正文内容区域
             *
             * 如果你在后台“关于我们”页面写了正文内容，
             * 这里会显示出来。
             *
             * 如果后台正文为空，则不显示这个区域，
             * 避免前台出现空白卡片。
             */
            if ( trim( get_the_content() ) ) :
                ?>

                <section class="about-content">
                    <div class="about-page__inner">
                        <?php the_content(); ?>
                    </div>
                </section>

            <?php endif; ?>

            <!-- 我们是谁区域 -->
            <section class="about-intro">
                <div class="about-page__inner about-intro__grid">

                    <!-- 左侧文字内容 -->
                    <div class="about-intro__content">

                        <p class="about-section-label">Who We Are</p>

                        <h2 class="about-intro__title">
                            我们做的是更清晰、更轻量的网站结构
                        </h2>

                        <p class="about-intro__text">
                            很多 WordPress 网站一开始使用拖拽编辑器快速搭建，但随着页面增加、插件变多、功能变复杂，网站会逐渐变得难维护、加载慢、结构混乱。
                        </p>

                        <p class="about-intro__text">
                            我们更关注网站底层结构，把首页、服务页、案例页、文章页、搜索页、404 页面等核心模板用代码整理清楚，让网站更容易维护，也更适合长期优化。
                        </p>

                    </div>

                    <!-- 右侧信息卡片 -->
                    <div class="about-intro__card">

                        <h3 class="about-intro__card-title">
                            我们关注的重点
                        </h3>

                        <ul class="about-intro__list">
                            <li>清晰的页面结构</li>
                            <li>轻量的主题代码</li>
                            <li>稳定的模板体系</li>
                            <li>更好的加载速度</li>
                            <li>更方便的后期维护</li>
                        </ul>

                    </div>

                </div>
            </section>

            <!-- 工作理念区域 -->
            <section class="about-values">
                <div class="about-page__inner">

                    <header class="about-section-header">
                        <p class="about-section-header__label">Our Values</p>
                        <h2 class="about-section-header__title">我们的工作理念</h2>
                        <p class="about-section-header__text">
                            我们不会只追求页面看起来复杂，而是优先保证结构清楚、代码可维护、用户能快速理解内容。
                        </p>
                    </header>

                    <!-- 理念卡片列表 -->
                    <div class="about-value-cards">

                        <div class="about-value-card">
                            <h3 class="about-value-card__title">结构优先</h3>
                            <p class="about-value-card__text">
                                先整理页面层级、内容模块和导航关系，再进入样式和细节优化。
                            </p>
                        </div>

                        <div class="about-value-card">
                            <h3 class="about-value-card__title">轻量开发</h3>
                            <p class="about-value-card__text">
                                减少不必要的插件和冗余代码，让网站更快、更稳定、更容易维护。
                            </p>
                        </div>

                        <div class="about-value-card">
                            <h3 class="about-value-card__title">长期可维护</h3>
                            <p class="about-value-card__text">
                                模板、样式和功能分工清楚，方便后续扩展服务页、案例页和内容页面。
                            </p>
                        </div>

                    </div>

                </div>
            </section>

            <!-- 工作方式区域 -->
            <section class="about-process">
                <div class="about-page__inner">

                    <header class="about-section-header">
                        <p class="about-section-header__label">How We Work</p>
                        <h2 class="about-section-header__title">我们如何推进项目</h2>
                    </header>

                    <!-- 工作步骤列表 -->
                    <div class="about-process-list">

                        <div class="about-process-item">
                            <span class="about-process-item__number">01</span>
                            <h3 class="about-process-item__title">理解目标</h3>
                            <p class="about-process-item__text">
                                先明确网站要解决什么问题，是展示服务、发布内容、获取询盘，还是优化已有结构。
                            </p>
                        </div>

                        <div class="about-process-item">
                            <span class="about-process-item__number">02</span>
                            <h3 class="about-process-item__title">规划模板</h3>
                            <p class="about-process-item__text">
                                根据页面类型规划首页、服务页、案例页、普通页面、文章页等模板结构。
                            </p>
                        </div>

                        <div class="about-process-item">
                            <span class="about-process-item__number">03</span>
                            <h3 class="about-process-item__title">开发优化</h3>
                            <p class="about-process-item__text">
                                完成主题开发、响应式适配、页面样式、基础 SEO 结构和性能优化。
                            </p>
                        </div>

                    </div>

                </div>
            </section>

            <!-- 联系引导区域 -->
            <section class="about-cta">
                <div class="about-page__inner">
                    <div class="about-cta__box">

                        <h2 class="about-cta__title">
                            想让网站结构变得更清楚？
                        </h2>

                        <p class="about-cta__text">
                            如果你正在搭建 WordPress 网站，或者想把现有网站改得更轻量、更稳定、更容易维护，可以通过联系页面进一步沟通。
                        </p>

                        <a class="about-cta__button" href="<?php echo esc_url( home_url( '/联系我们/' ) ); ?>">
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
