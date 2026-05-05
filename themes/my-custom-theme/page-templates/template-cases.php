<?php
/**
 * Template Name: 案例页模板
 * Template Post Type: page
 *
 * 这个文件是“案例”页面的自定义页面模板。
 *
 * 用途：
 * - 展示项目案例
 * - 展示服务成果
 * - 增强用户信任感
 *
 * 使用方式：
 * 进入 WordPress 后台 > 页面 > 案例 > 编辑，
 * 在右侧“模板”里选择“案例页模板”。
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
     * 当前模板虽然是自定义页面模板，
     * 但仍然需要通过主循环获取当前页面的标题、正文等数据。
     */
    while ( have_posts() ) :
        the_post();
        ?>

        <!-- 案例页整体容器 -->
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'cases-page' ); ?>>

            <!-- 案例页顶部 Hero 区域 -->
            <section class="cases-hero">
                <div class="cases-page__inner">

                    <!-- 页面小标签 -->
                    <p class="cases-hero__label">Cases</p>

                    <!-- 输出当前页面标题，比如“案例” -->
                    <h1 class="cases-hero__title">
                        <?php the_title(); ?>
                    </h1>

                    <!-- 案例页简介 -->
                    <p class="cases-hero__description">
                        通过真实项目案例，展示我们如何帮助网站优化结构、提升性能，并打造更清晰、更易维护的 WordPress 网站。
                    </p>

                </div>
            </section>

            <?php
            /**
             * 页面后台正文内容区域
             *
             * 如果你在后台“案例”页面写了正文内容，
             * 这里会显示出来。
             *
             * 如果后台正文为空，则不显示这个区域，
             * 避免前台出现空白卡片。
             */
            if ( trim( get_the_content() ) ) :
                ?>

                <section class="cases-content">
                    <div class="cases-page__inner">
                        <?php the_content(); ?>
                    </div>
                </section>

            <?php endif; ?>

            <!-- 案例列表区域 -->
            <section class="cases-list">
                <div class="cases-page__inner">

                    <!-- 区块标题 -->
                    <header class="cases-section-header">
                        <p class="cases-section-header__label">Selected Work</p>
                        <h2 class="cases-section-header__title">精选案例</h2>
                        <p class="cases-section-header__text">
                            以下是几个常见的网站优化和 WordPress 开发案例类型，用来展示服务成果和解决思路。
                        </p>
                    </header>

                    <!-- 案例卡片列表 -->
                    <div class="case-cards">

                        <!-- 案例卡片 1 -->
                        <article class="case-card">
                            <p class="case-card__category">WordPress Theme</p>

                            <h3 class="case-card__title">
                                轻量化 WordPress 自定义主题开发
                            </h3>

                            <p class="case-card__text">
                                为网站移除复杂拖拽编辑器依赖，改用自定义主题模板，让页面结构更清晰，代码更轻量，后期维护更方便。
                            </p>

                            <div class="case-card__meta">
                                <span>目标：减少冗余代码</span>
                                <span>结果：页面结构更稳定</span>
                            </div>
                        </article>

                        <!-- 案例卡片 2 -->
                        <article class="case-card">
                            <p class="case-card__category">SEO Structure</p>

                            <h3 class="case-card__title">
                                服务型网站页面结构优化
                            </h3>

                            <p class="case-card__text">
                                重新整理首页、服务页、案例页和文章页模板，让页面标题层级、内容模块和内部链接更加清楚。
                            </p>

                            <div class="case-card__meta">
                                <span>目标：优化内容层级</span>
                                <span>结果：页面逻辑更清楚</span>
                            </div>
                        </article>

                        <!-- 案例卡片 3 -->
                        <article class="case-card">
                            <p class="case-card__category">Performance</p>

                            <h3 class="case-card__title">
                                网站性能和加载速度优化
                            </h3>

                            <p class="case-card__text">
                                优化 CSS、JS、图片和模板结构，减少不必要的资源加载，让网站打开速度更快，用户体验更好。
                            </p>

                            <div class="case-card__meta">
                                <span>目标：提升加载速度</span>
                                <span>结果：访问体验更顺畅</span>
                            </div>
                        </article>

                    </div>

                </div>
            </section>

            <!-- 案例说明区域 -->
            <section class="cases-method">
                <div class="cases-page__inner">

                    <header class="cases-section-header">
                        <p class="cases-section-header__label">How We Think</p>
                        <h2 class="cases-section-header__title">我们的案例方法</h2>
                    </header>

                    <!-- 方法列表 -->
                    <div class="case-method-list">

                        <div class="case-method-item">
                            <span class="case-method-item__number">01</span>
                            <h3 class="case-method-item__title">先看问题</h3>
                            <p class="case-method-item__text">
                                先分析网站当前的问题，比如页面结构混乱、加载慢、内容层级不清晰等。
                            </p>
                        </div>

                        <div class="case-method-item">
                            <span class="case-method-item__number">02</span>
                            <h3 class="case-method-item__title">再定结构</h3>
                            <p class="case-method-item__text">
                                根据网站目标重新规划页面模板、内容模块、导航结构和内链路径。
                            </p>
                        </div>

                        <div class="case-method-item">
                            <span class="case-method-item__number">03</span>
                            <h3 class="case-method-item__title">最后优化</h3>
                            <p class="case-method-item__text">
                                在结构稳定后，再优化样式、响应式、加载速度和基础 SEO 细节。
                            </p>
                        </div>

                    </div>

                </div>
            </section>

            <!-- 联系引导区域 -->
            <section class="cases-cta">
                <div class="cases-page__inner">
                    <div class="cases-cta__box">

                        <h2 class="cases-cta__title">
                            想让你的网站也变得更清晰？
                        </h2>

                        <p class="cases-cta__text">
                            如果你的网站存在结构混乱、加载慢、页面难维护等问题，可以通过联系页面进一步沟通。
                        </p>

                        <a class="cases-cta__button" href="<?php echo esc_url( home_url( '/联系我们/' ) ); ?>">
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
