=== WenTao ===
Contributors: Andyccr
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: blog, three-columns, custom-menu, custom-colors, featured-images, editor-style, translation-ready, threaded-comments, right-sidebar, wide-blocks

问道（WenTao）— 完整的中文博客 WordPress 主题。

== Description ==

WenTao 的版式参考 BYVoid（Journal / hugo-theme-diary）与 wendao（Hugo）：

* 桌面端三栏：左侧固定导航（标题、副标题、导航、语言切换、社交图标、版权、夜间模式），中间文章流，右侧搜索、目录卡片与竖向翻页。
* 移动端：透明顶栏（滚动渐显）、视差标题区、抽屉菜单（搜索、导航、目录、语言、社交）、卡片式文章列表与 BYVoid 风格底部分页条。
* 单篇：封面大图/纯文字头图、副标题、原文链接、h2/h3 目录、代码复制、系列导航、相关文章、最后修改时间、上一篇/下一篇、标签与评论。
* 索引：按年归档、分类列表、标签云、系列列表，以及分类/标签/系列归档面包屑。
* 内置 简体 / 正體 / English 三语切换（OpenCC 字符+短语转换，无需插件；安装 Polylang/WPML 后自动改用插件）。
* 夜间模式：跟随系统 / 浅色 / 深色，支持手动切换并记忆。
* 支持 WordPress 自定义菜单、特色图片、自定义 Logo 区域标题、可视化编辑器样式、theme.json、评论区、翻译就绪、SEO（Open Graph、canonical、hreflang、JSON-LD）。
* 文章自定义字段：`_wentao_subtitle`、`_wentao_original_url`、`_wentao_hero`（cover / text）。
* 内置 `series`（系列）分类法。

== Installation ==

1. 将主题文件夹放入 `wp-content/themes/`，或在后台「外观 → 主题 → 添加新主题」上传 zip。
2. 启用主题。
3. 打开「设置 → 固定链接」，点击保存以刷新 `/archives/`、`/categories/`、`/tags/`、`/series/` 的重写规则。
4. 在「外观 → 自定义」中配置副标题、强调色、默认配色、头图样式与社交链接。

== Frequently Asked Questions ==

= 导航菜单如何自定义？ =

外观 → 菜单，创建菜单并分配到「主导航」。未分配时自动显示文章、分类、标签、系列、归档以及关于（若存在 about 页面）。

= 语言切换如何工作？ =

主题内置简体、正體、English 三种界面语言：点击侧栏或抽屉中的语言链接即可切换（`?lang=zht` 或 `?lang=en`，并写入 Cookie）。正體中文使用 OpenCC 词典对正文、标题、摘要、分类名与界面文案做逐字转换，代码块不转换；English 提供完整界面文案。安装 Polylang 或 WPML 后自动使用插件链接。

= 如何添加关于页面？ =

新建页面，标题随意，别名设为 `about`，或选择「关于 About」页面模板。左侧导航会自动出现「关于」。

= 如何设置封面头图？ =

为文章设置特色图片即可；「外观 → 自定义 → WenTao 主题选项 → 外观与显示」可切换自动/封面/纯文字，也可在文章自定义字段 `_wentao_hero` 中填入 `cover` 或 `text` 单独覆盖。

== Changelog ==

= 1.1.1 =
* 页脚新增主题署名角标（WenTao · Made by Andy Chen），链接至 https://andyccr.com/，适配桌面侧栏、移动端底栏与抽屉的浅色/夜间模式。
* 修复二级导航菜单闭合标签。

= 1.1.0 =
* 内置 简体 / 正體 / English 三语切换与 hreflang/canonical 支持。
* 新增夜间模式。
* 单篇重构：封面/纯文字头图、副标题、原文链接、最后修改时间、系列导航、相关文章、底部上一篇/下一篇。
* 目录解析改为正则安全注入；移动端抽屉同步目录。
* 新增代码复制、归档面包屑、底部分页条、移动端顶栏渐显与头部视差。
* 分类/系列索引改为轻量列表；标签索引改为上标计数。
* 增强 SEO（Open Graph、canonical、hreflang、JSON-LD、robots）。
* 修复朴素固定链接索引地址与后台工具栏偏移。
* 新增文章自定义字段并支持 REST。

= 1.0.0 =
* 初始版本。
