<?php
/**
 * Template Name: 联系我们页模板
 * Template Post Type: page
 *
 * 这个文件是“联系我们”页面的自定义页面模板。
 *
 * 用途：
 * - 展示联系方式
 * - 引导用户咨询服务
 * - 后期可以接入联系表单插件
 *
 * 使用方式：
 * 进入 WordPress 后台 > 页面 > 联系我们 > 编辑，
 * 在右侧“模板”里选择“联系我们页模板”。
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

        <!-- 联系页整体容器 -->
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'contact-page' ); ?>>

            <!-- 联系页顶部 Hero 区域 -->
            <section class="contact-hero">
                <div class="contact-page__inner">

                    <!-- 页面小标签 -->
                    <p class="contact-hero__label">Contact</p>

                    <!-- 输出当前页面标题，比如“联系我们” -->
                    <h1 class="contact-hero__title">
                        <?php the_title(); ?>
                    </h1>

                    <!-- 联系页简介 -->
                    <p class="contact-hero__description">
                        如果你正在准备搭建 WordPress 网站，或者想优化现有网站结构，可以通过下面的方式与我们联系。
                    </p>

                </div>
            </section>

            <?php
            /**
             * 页面后台正文内容区域
             *
             * 如果你在后台“联系我们”页面写了正文内容，
             * 这里会显示出来。
             *
             * 如果后台正文为空，则不显示这个区域，
             * 避免前台出现空白卡片。
             */
            if ( trim( get_the_content() ) ) :
                ?>

                <section class="contact-content">
                    <div class="contact-page__inner">
                        <?php the_content(); ?>
                    </div>
                </section>

            <?php endif; ?>

            <!-- 联系方式和表单区域 -->
            <section class="contact-main">
                <div class="contact-page__inner contact-main__grid">

                    <!-- 左侧：联系信息 -->
                    <div class="contact-info">

                        <header class="contact-section-header">
                            <p class="contact-section-header__label">Get in Touch</p>
                            <h2 class="contact-section-header__title">告诉我们你的需求</h2>
                            <p class="contact-section-header__text">
                                你可以简单说明网站类型、当前问题、希望实现的功能或页面结构，我们会根据情况进一步沟通。
                            </p>
                        </header>

                        <!-- 联系方式卡片列表 -->
                        <div class="contact-info__cards">

                            <div class="contact-info-card">
                                <h3 class="contact-info-card__title">项目咨询</h3>
                                <p class="contact-info-card__text">
                                    适合咨询 WordPress 网站开发、主题定制、页面结构优化等需求。
                                </p>
                            </div>

                            <div class="contact-info-card">
                                <h3 class="contact-info-card__title">优化诊断</h3>
                                <p class="contact-info-card__text">
                                    适合已有网站，但存在加载慢、结构乱、页面不好维护等问题。
                                </p>
                            </div>

                            <div class="contact-info-card">
                                <h3 class="contact-info-card__title">合作沟通</h3>
                                <p class="contact-info-card__text">
                                    适合长期维护、内容结构规划、模板扩展和后续功能开发。
                                </p>
                            </div>

                        </div>

                    </div>

                    <!-- 右侧：联系表单占位区域 -->
                    <div class="contact-form-box">

                        <h2 class="contact-form-box__title">
                            联系表单
                        </h2>

                        <p class="contact-form-box__text">
                            这里后期可以放联系表单插件的短代码，比如 Contact Form 7、WPForms 或其他表单插件。
                        </p>

                        <!--
                            表单插件短代码示例：

                            如果以后你安装 Contact Form 7，
                            可以把类似下面的短代码放到这里：

                            echo do_shortcode('[contact-form-7 id="123" title="Contact form"]');

                            现在先用静态占位内容，避免依赖插件。
                        -->

                        <div class="contact-form-placeholder">
                            <p class="contact-form-placeholder__text">
                                表单区域占位
                            </p>

                            <p class="contact-form-placeholder__hint">
                                后续安装表单插件后，将短代码放到这里即可。
                            </p>
                        </div>

                    </div>

                </div>
            </section>

            <!-- 沟通流程区域 -->
            <section class="contact-process">
                <div class="contact-page__inner">

                    <header class="contact-section-header contact-section-header--center">
                        <p class="contact-section-header__label">Before Contact</p>
                        <h2 class="contact-section-header__title">沟通前可以准备什么</h2>
                    </header>

                    <!-- 沟通提示列表 -->
                    <div class="contact-process-list">

                        <div class="contact-process-item">
                            <span class="contact-process-item__number">01</span>
                            <h3 class="contact-process-item__title">网站目标</h3>
                            <p class="contact-process-item__text">
                                说明你的网站主要用于展示服务、发布内容、获取询盘，还是其他用途。
                            </p>
                        </div>

                        <div class="contact-process-item">
                            <span class="contact-process-item__number">02</span>
                            <h3 class="contact-process-item__title">当前问题</h3>
                            <p class="contact-process-item__text">
                                如果已有网站，可以说明现在遇到的问题，比如速度慢、页面乱、维护困难等。
                            </p>
                        </div>

                        <div class="contact-process-item">
                            <span class="contact-process-item__number">03</span>
                            <h3 class="contact-process-item__title">期望效果</h3>
                            <p class="contact-process-item__text">
                                可以简单描述你希望网站最终达到什么效果，比如更清晰、更快、更容易编辑。
                            </p>
                        </div>

                    </div>

                </div>
            </section>

        </article>

    <?php endwhile; ?>

</main>

<?php
get_footer(); // 引入网站底部 footer.php
