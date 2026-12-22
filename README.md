# WenTao（问道）

一款完整的最新版 WordPress 经典主题，版式与交互设计参考：

- [BYVoid](https://byvoid.com/)（Journal / hugo-theme-diary 风格）
- [wendao](https://github.com/Andyccr/wendao)（Hugo 问道）

## 设计要点

- **三栏桌面布局**：左侧 25% 固定侧栏（站点标题/副标题、导航、语言切换、社交图标、版权、夜间模式切换）、中间白色文章流、右侧 25% 固定工具区（搜索、目录卡片、小工具、竖向翻页）。
- **视觉变量**：强调色 `#1976d2`，背景 `#fcfcfc`，面板 `#ffffff`，UI 字体 Montserrat，文章标题与正文 Lora + 中文衬线回退，等宽字体 Fira Mono；支持夜间模式（跟随系统 / 浅色 / 深色）。
- **移动端**：≤1020px 切换为透明顶部导航（滚动后显示站点标题）、带视差淡出的居中站点标题、左侧抽屉菜单（搜索、导航、目录、语言、社交）、卡片式文章列表、BYVoid 风格底部分页条与上一篇/下一篇。
- **单篇阅读**：
  - 封面大图 / 纯文字两种头图（可按文章 `_wentao_hero` 覆盖），支持副标题 `_wentao_subtitle`、原文链接 `_wentao_original_url`。
  - 自动解析 h2/h3 生成目录（右侧卡片 + 移动端抽屉内同步显示），滚动高亮；代码块一键复制；表格横向滚动。
  - 系列导航框、相关文章（系列 → 分类 → 标签）、最后修改时间、上一篇/下一篇、标签、评论。
- **索引视图**：`/archives/` 按年归档（日期 + 标题两列），`/categories/` 分类列表，`/tags/` 标签云（上标计数），`/series/` 系列列表；也可作为页面模板在后台选用。分类/标签/系列归档带面包屑。
- **内置三语切换**：简体 / 正體 / English，无需插件即可在侧栏与抽屉切换（`?lang=zht` 持久化到 Cookie）。正體中文使用 OpenCC 字符 + 短语词典做逐字转换（正文、标题、摘要、分类名、UI 文案，代码块保持不变），English 提供完整 UI 文案。安装 Polylang 或 WPML 后自动让位给插件。
- **WordPress 集成**：自定义菜单（未设置时自动生成默认导航）、特色图片、评论、自定义器、theme.json、编辑器样式、区块样式、响应式嵌入、翻译就绪、SEO（description / Open Graph / Twitter Card / canonical / hreflang / robots / JSON-LD）、文章自定义字段 REST 支持。

## 安装

1. 将本目录复制到 `wp-content/themes/wentao`（或后台「外观 → 主题 → 添加新主题 → 上传主题」上传打包好的 zip）。
2. 启用「WenTao」。
3. 访问「设置 → 固定链接」并保存一次（主题更新后也会自动刷新重写规则）：
   - `/archives/`
   - `/categories/`
   - `/tags/`
   - `/series/`
4. 按需在「外观 → 自定义 → WenTao 主题选项」中配置：
   - 外观与显示：强调色、默认配色（自动/浅色/深色）、文章头图样式、摘要/特色图片/阅读时间/目录/最后修改时间/相关文章/系列导航开关、目录最少标题数、语言切换开关
   - 社交链接：GitHub、Telegram、Facebook、X、Instagram、LinkedIn、微博、邮箱、RSS
   - 站点身份：侧栏副标题、页脚版权文字（支持 `{year}`、`{site}` 占位符）
5. 可选：在「外观 → 菜单」分配「主导航」；新建别名 `about` 的页面并选用「关于 About」模板；为文章设置特色图片与「系列」分类。
6. 文章自定义字段（也可在区块编辑器「文章 → 文章设置 → 自定义字段」中编辑）：
   - `_wentao_subtitle`：文章副标题
   - `_wentao_original_url`：原文地址（同时兼容 `original_url`）
   - `_wentao_hero`：`cover` 或 `text`，覆盖全局头图样式

## 目录结构

```
.
├── style.css                  # 主题声明
├── theme.json                 # 编辑器与全局样式配置
├── functions.php              # 入口，加载 inc/*
├── header.php / footer.php    # 站点骨架
├── sidebar.php                # 桌面左侧栏
├── index.php                  # 文章列表
├── archive.php                # 分类/标签/系列/日期/作者归档
├── search.php / searchform.php / 404.php
├── single.php / page.php / template-about.php
├── comments.php
├── template-archives.php      # 归档索引 + 页面模板
├── template-categories.php    # 分类索引 + 页面模板
├── template-tags.php          # 标签索引 + 页面模板
├── template-series.php        # 系列索引 + 页面模板
├── inc/
│   ├── setup.php              # 主题支持、series 分类法、文章自定义字段、小工具区
│   ├── enqueue.php            # 资源加载、强调色动态 CSS、夜间模式初始化脚本、favicon
│   ├── template-tags.php      # 图标、导航、社交、语言、阅读时间、相关文章、系列等辅助函数
│   ├── toc.php                # 安全的 h2/h3 目录解析与渲染
│   ├── walker-nav-menu.php    # 侧栏/抽屉菜单 Walker
│   ├── customizer.php         # 自定义器选项
│   ├── rewrites.php           # /archives/ /categories/ /tags/ /series/ 路由与自动刷新
│   ├── seo.php                # description / Open Graph / Twitter / canonical / hreflang / JSON-LD
│   ├── i18n.php               # 内置 简体/正體/English 切换、OpenCC 转换与 UI 翻译过滤
│   ├── locale-en.php          # English UI 文案
│   ├── locale-zht.php         # 正體中文 UI 文案覆盖
│   ├── s2t-map.php            # OpenCC STCharacters 字符映射（Apache-2.0）
│   └── s2t-phrases.php        # OpenCC STPhrases 歧义短语覆盖（Apache-2.0）
├── template-parts/
│   ├── mobile-nav.php         # 顶部栏、抽屉、移动端目录
│   ├── extra.php              # 右侧搜索、目录、小工具、翻页
│   ├── content.php            # 列表文章卡片
│   ├── content-none.php       # 空状态
│   └── terms-index.php        # 分类/系列列表行
├── assets/
│   ├── css/main.css           # 前台样式（含夜间模式与响应式）
│   ├── css/editor.css         # 编辑器样式
│   ├── js/main.js             # 抽屉、夜间模式、移动端头部视差、目录高亮、代码复制
│   └── images/favicon.svg     # 默认站点图标（未设置 Site Icon 时使用）
└── languages/wentao.pot       # 翻译模板
```

## 开发与扩展

- **新增导航项**：后台分配自定义菜单，或通过 `wentao_default_nav_items` 调整。默认导航使用 `wentao_view_url()` 生成索引地址（兼容朴素固定链接）。
- **多语言**：不装插件时使用内置 简体/正體/English 切换；安装 Polylang 或 WPML 后自动改用插件链接，也可用 `wentao_language_links` 过滤器注入自定义语言链接。OpenCC 词典来源：[BYVoid/OpenCC](https://github.com/BYVoid/OpenCC)（Apache-2.0）。
- **社交链接**：`wentao_social_links` 过滤器可追加图标项（图标需在 `wentao_icon()` 中定义）。
- **样式覆盖**：子主题中加载 `assets/css/main.css` 后覆盖 CSS 变量即可，例如 `--color-accent`；夜间模式变量位于 `html.night`。
- **字母/别名**：文本域为 `wentao`，函数前缀 `wentao_`。

## 更新日志

### 1.1.1
- 页脚新增主题署名角标（`WenTao · Made by Andy Chen`），链接至 [andyccr.com](https://andyccr.com/)，适配桌面侧栏、移动端底栏与抽屉菜单的浅色/夜间模式。
- 修复二级导航菜单闭合标签，更新 `Tested up to: 7.1`。

### 1.1.0
- 内置 简体 / 正體 / English 三语切换（OpenCC 字符 + 短语转换，hreflang 与 canonical 同步）。
- 新增夜间模式（自动/浅色/深色 + 手动切换，Cookie/localStorage 记忆）。
- 单篇重构为 BYVoid 风格：封面/纯文字头图、副标题、原文链接、最后修改时间、系列导航、相关文章、底部上一篇/下一篇。
- 目录改用正则安全注入锚点，避免 DOMDocument 破坏区块标记；移动端抽屉内同步显示目录。
- 新增代码块复制按钮、分类/标签/系列归档面包屑、BYVoid 风格底部分页条、移动端头部视差与顶栏渐显。
- 分类/系列索引改为轻量列表（移除逐项查询），标签索引改为上标计数样式。
- 增强 SEO：canonical、hreflang、article 元数据、JSON-LD、搜索/404 noindex、CJK 摘要截断。
- 修复固定链接为朴素模式时的索引地址、归档路由状态与后台工具栏下移动端偏移。
- 新增文章自定义字段 `_wentao_subtitle`、`_wentao_original_url`、`_wentao_hero`，支持 REST。

### 1.0.0
- 初始版本。

## 许可

GNU General Public License v2 or later。
