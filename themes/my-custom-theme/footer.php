<?php
/**
 * 网站底部模板
 *
 * 这个文件用于控制全站页脚区域。
 * 所有调用 get_footer() 的页面都会加载这里。
 *
 * 常见出现位置：
 * - 首页 front-page.php
 * - 普通页面 page.php
 * - 服务页模板
 * - 案例页模板
 * - 联系我们页模板
 * - 关于我们页模板
 * - 文章页 single.php
 * - 归档页 archive.php
 * - 搜索页 search.php
 * - 404 页面 404.php
 *
 * @package YourThemeName
 */
?>

<footer class="site-footer">

    <!-- 页脚主要内容区域 -->
    <div class="site-footer__inner">

        <!-- 左侧：网站介绍 -->
        <div class="site-footer__brand">

            <!-- 网站名称 -->
            <h2 class="site-footer__title">
                <?php bloginfo( 'name' ); ?>
            </h2>

            <!-- 网站简短说明 -->
            <p class="site-footer__description">
                专注于 WordPress 自定义主题开发、页面结构优化和轻量化网站建设。
            </p>

        </div>

        <!-- 中间：主要页面链接 -->
        <nav class="site-footer__nav" aria-label="Footer Navigation">

            <h3 class="site-footer__heading">
                页面导航
            </h3>

            <ul class="site-footer__links">
                <li>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                        首页
                    </a>
                </li>

                <li>
                    <a href="<?php echo esc_url( home_url( '/服务/' ) ); ?>">
                        服务
                    </a>
                </li>

                <li>
                    <a href="<?php echo esc_url( home_url( '/案例/' ) ); ?>">
                        案例
                    </a>
                </li>

                <li>
                    <a href="<?php echo esc_url( home_url( '/关于我们/' ) ); ?>">
                        关于我们
                    </a>
                </li>

                <li>
                    <a href="<?php echo esc_url( home_url( '/联系我们/' ) ); ?>">
                        联系我们
                    </a>
                </li>
            </ul>

        </nav>

        <!-- 右侧：服务入口 -->
        <div class="site-footer__services">

            <h3 class="site-footer__heading">
                服务方向
            </h3>

            <ul class="site-footer__links">
                <li>WordPress 主题开发</li>
                <li>页面结构优化</li>
                <li>网站性能优化</li>
                <li>基础 SEO 结构优化</li>
            </ul>

        </div>

    </div>

    <!-- 页脚底部版权区域 -->
    <div class="site-footer__bottom">
        <p class="site-footer__copyright">
            &copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.
        </p>
    </div>

</footer>

<?php
/**
 * wp_footer()
 *
 * 这是 WordPress 必须保留的函数。
 * 很多插件、脚本、后台工具栏都会依赖它输出代码。
 * 不要删除。
 */
wp_footer();
?>

</body>
</html>
