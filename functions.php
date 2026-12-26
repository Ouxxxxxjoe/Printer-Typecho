<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

// 子系统拆分：LLM 可读内容 / Schema 结构化数据 / 正文 H1 降级
// 加载发生在所有模板之前，子文件中的函数在模板调用时已就绪。
// 注：站内访问统计子系统已移除，统计改由第三方平台（analyticsCode 字段注入）实现。
require_once __DIR__ . '/inc/llm.php';
require_once __DIR__ . '/inc/schema.php';
require_once __DIR__ . '/inc/content-h1-demotion.php';

// Typecho 类声明（用于 IDE 智能提示）
if (false) {
    /** @SuppressWarnings(PHPMD) */
    class Typecho_Widget_Helper_Form {
        public function addItem($item) {}
        public function addInput($input) {}
    }
    /** @SuppressWarnings(PHPMD) */
    class Typecho_Widget_Helper_Layout {
        public function html($html) {}
    }
    /** @SuppressWarnings(PHPMD) */
    class Typecho_Widget_Helper_Form_Element_Text {
        public function __construct($name, $value = null, $default = null, $label = '', $description = '') {}
    }
    /** @SuppressWarnings(PHPMD) */
    class Typecho_Widget_Helper_Form_Element_Textarea {
        public function __construct($name, $value = null, $default = null, $label = '', $description = '') {}
    }
    /** @SuppressWarnings(PHPMD) */
    class Typecho_Widget_Helper_Form_Element_Select {
        public function __construct($name, $options = [], $value = null, $default = null, $label = '', $description = '') {}
    }
    /** @SuppressWarnings(PHPMD) */
    class Typecho_Widget_Helper_Form_Element_Checkbox {
        public function __construct($name, $options = [], $value = null, $default = null, $label = '', $description = '') {}
    }
    /** @SuppressWarnings(PHPMD) */
    class Helper {
        public static function options() {}
    }
    /** @SuppressWarnings(PHPMD) */
    class Typecho_Db {
        const SORT_DESC = 'DESC';
        const LEFT_JOIN = 'LEFT JOIN';
        /**
         * @return static|null
         */
        public static function get() {}
        public function getPrefix() {}
        /**
         * @return \Typecho_Db_Query
         */
        public function select($columns = '*') {}
        public function from($table) {}
        public function where($condition, $value = null) {}
        public function order($field, $direction = self::SORT_DESC) {}
        public function limit($limit) {}
        /**
         * @return \Typecho_Db_Query
         */
        public function join($table, $on, $type = self::LEFT_JOIN) {}
        public function group($field) {}
        /**
         * @return array<int, array<string, mixed>>
         */
        public function fetchAll($select) {}
    }
}

function themeConfig($form) {
  /** @var Typecho_Widget_Helper_Form $form */
  
  // 主题设置页专属样式：沿用 Typecho 表单结构，建立清晰的分组与说明层级。
  echo '<style>
    .printer-config-intro {
      margin: 0 0 24px;
      padding: 18px 20px;
      border: 1px solid #dce3d9;
      border-radius: 6px;
      background: #f4f7f2;
      color: #344239;
    }
    .printer-config-intro strong {
      display: block;
      margin-bottom: 4px;
      color: #263b2d;
      font-size: 15px;
    }
    .printer-config-intro p {
      margin: 0;
      color: #56635a;
      font-size: 12px;
      line-height: 1.7;
    }
    .config-group-title {
      display: flex;
      align-items: baseline;
      gap: 10px;
      margin: 30px 0 10px;
      padding: 0 0 9px;
      border-bottom: 2px solid #dce3d9;
      color: #263b2d;
      font-size: 15px;
      font-weight: 700;
    }
    .printer-config-intro + .config-group-title {
      margin-top: 0;
    }
    .config-group-title small {
      color: #70766f;
      font-size: 12px;
      font-weight: 400;
    }
    .typecho-option:not(.typecho-option-submit) {
      margin: 8px 0;
      padding: 14px 16px;
      border: 1px solid #e5e1d8;
      border-radius: 6px;
      background: #fff;
    }
    .typecho-option label.typecho-label {
      margin-bottom: 7px;
      color: #2f332f;
      font-size: 13px;
    }
    .typecho-option .description {
      margin-top: 7px;
      color: #66685f;
      font-size: 12px;
      line-height: 1.7;
    }
    .typecho-option input.text,
    .typecho-option textarea,
    .typecho-option select {
      border-color: #d6d1c6;
      border-radius: 4px;
    }
    .typecho-option input.text:focus,
    .typecho-option textarea:focus,
    .typecho-option select:focus {
      border-color: #6c8a70;
      outline: 2px solid rgba(108, 138, 112, 0.18);
      outline-offset: 1px;
    }
    @media (max-width: 767px) {
      .config-group-title {
        display: block;
      }
      .config-group-title small {
        display: block;
        margin-top: 3px;
      }
    }
  </style>';

  $intro = new Typecho_Widget_Helper_Layout();
  $intro->html('<div class="printer-config-intro"><strong>Printer 主题设置</strong><p>先设置站点标识与阅读外观，再按需开启 AI 出口和第三方服务。留空的输入通常会沿用 Typecho 站点信息或隐藏对应入口；已有内容不会受影响。</p></div>');
  $form->addItem($intro);

  // ===== 基础设置 =====
  $basicTitle = new Typecho_Widget_Helper_Layout();
  $basicTitle->html('<div class="config-group-title">站点标识 <small>名称、图标与页脚署名</small></div>');
  $form->addItem($basicTitle);

  $logoUrl = new Typecho_Widget_Helper_Form_Element_Text(
    'logoUrl',
    NULL,
    '',
    _t('Logo 图片'),
    _t('替换左上角的默认圆形图标。填写可公开访问的图片地址，推荐正方形 PNG、WebP 或 SVG，尺寸约 100 × 100 像素。留空保留默认设备指示灯。')
  );
  $form->addInput($logoUrl);

  $logoText = new Typecho_Widget_Helper_Form_Element_Text(
    'logoText',
    NULL,
    '',
    _t('站点显示名称'),
    _t('显示在 Logo 右侧，并作为页脚版权、结构化数据和 LLM 索引的默认名称。留空使用 Typecho 后台的站点标题。')
  );
  $form->addInput($logoText);

  $subTitle = new Typecho_Widget_Helper_Form_Element_Text(
    'subTitle',
    NULL,
    '',
    _t('站点副标题'),
    _t('显示在站点名称下方，也作为结构化数据与 AI 摘要的后备描述。留空使用 Typecho 后台的站点描述。')
  );
  $form->addInput($subTitle);

  $faviconUrl = new Typecho_Widget_Helper_Form_Element_Text(
    'faviconUrl',
    NULL,
    '',
    _t('浏览器图标（Favicon）'),
    _t('显示在浏览器标签页和收藏夹中。填写可公开访问的图片地址，推荐 ICO、PNG 或 SVG，尺寸不低于 32 × 32 像素。留空不输出自定义图标。')
  );
  $form->addInput($faviconUrl);

  $footerCopyright = new Typecho_Widget_Helper_Form_Element_Text(
    'footerCopyright',
    NULL,
    '',
    _t('页脚版权文字'),
    _t('显示在页脚卡片底部，按纯文本输出。可填写如 “© 2026 你的站点名”。留空自动显示 “© 当前年份 + Typecho 站点标题”。')
  );
  $form->addInput($footerCopyright);

  // ===== 内容设置 =====
  $contentTitle = new Typecho_Widget_Helper_Layout();
  $contentTitle->html('<div class="config-group-title">内容与阅读 <small>首页入口与文章信息</small></div>');
  $form->addItem($contentTitle);

  $randomReadCategories = new Typecho_Widget_Helper_Form_Element_Text(
    'randomReadCategories',
    NULL,
    '',
    _t('随机阅读的分类范围'),
    _t('填写分类的 slug（别名），多个用英文逗号分隔，例如 life,tech。首页“随机阅读”会从中抽取并尽量避开最新文章；留空从全站已发布文章中抽取。')
  );
  $form->addInput($randomReadCategories);

  $showReadingTime = new Typecho_Widget_Helper_Form_Element_Select(
    'showReadingTime',
    array('1' => _t('显示'), '0' => _t('隐藏')),
    '1',
    _t('显示预计阅读时长'),
    _t('在文章页日期后显示“约 N 分钟读完”，由浏览器按正文约 200 字/分钟估算，至少显示 1 分钟。')
  );
  $form->addInput($showReadingTime);

  // ===== AI 可读内容出口 =====
  $aiTitle = new Typecho_Widget_Helper_Layout();
  $aiTitle->html('<div class="config-group-title">AI 与结构化数据 <small>搜索摘要、LLM 索引与引用规则</small></div>');
  $form->addItem($aiTitle);

  $enableStructuredData = new Typecho_Widget_Helper_Form_Element_Select(
    'enableStructuredData',
    array('1' => _t('启用'), '0' => _t('关闭')),
    '1',
    _t('输出结构化数据（JSON-LD）'),
    _t('在首页和文章页输出 Schema.org 标记，帮助搜索引擎理解站点名称、发布者、文章标题与作者。关闭后仅停止主题输出的 JSON-LD。')
  );
  $form->addInput($enableStructuredData);

  $aiSiteSummary = new Typecho_Widget_Helper_Form_Element_Textarea(
    'aiSiteSummary',
    NULL,
    '',
    _t('站点摘要（供搜索与 AI 使用）'),
    _t('用一两句话说明本站的主题、内容范围与主要受众。会用于结构化数据和 LLM 索引；留空回退到站点副标题或 Typecho 站点描述。')
  );
  $form->addInput($aiSiteSummary);

  $schemaPublisherName = new Typecho_Widget_Helper_Form_Element_Text(
    'schemaPublisherName',
    NULL,
    '',
    _t('发布者名称（结构化数据）'),
    _t('对应 Schema.org 中的 publisher.name。适合填写个人姓名或组织全称；留空使用站点显示名称。')
  );
  $form->addInput($schemaPublisherName);

  $schemaPublisherLogo = new Typecho_Widget_Helper_Form_Element_Text(
    'schemaPublisherLogo',
    NULL,
    '',
    _t('发布者 Logo（结构化数据）'),
    _t('对应 publisher.logo，建议使用可公开访问的正方形 PNG 或 WebP。留空使用上方 Logo 图片；两者都未填写时不输出该字段。')
  );
  $form->addInput($schemaPublisherLogo);

  $enableLlmIndex = new Typecho_Widget_Helper_Form_Element_Select(
    'enableLlmIndex',
    array('1' => _t('启用'), '0' => _t('关闭')),
    '1',
    _t('启用 LLM 页面模板'),
    _t('控制选择 LLM.php 模板的独立页面是否输出机器可读索引。关闭后页面返回禁用说明，主题不再向页头和页脚输出 LLM 发现入口。')
  );
  $form->addInput($enableLlmIndex);

  $llmIndexUrl = new Typecho_Widget_Helper_Form_Element_Text(
    'llmIndexUrl',
    NULL,
    '/llms.txt',
    _t('LLM 索引访问地址'),
    _t('指向实际可访问的机器可读索引，用于页头的 alternate 链接和页脚 LLM 图标。使用配套插件 Printerllm 时通常为 /llms.txt；使用 LLM.php 动态页面时填写该页面的地址（常见为 /llms.html）。支持站内路径或完整 URL，留空隐藏发现入口。')
  );
  $form->addInput($llmIndexUrl);

  $llmIndexTitle = new Typecho_Widget_Helper_Form_Element_Text(
    'llmIndexTitle',
    NULL,
    'AI Readable Index',
    _t('LLM 索引导航标题'),
    _t('输出为 Markdown 文档的一级标题。默认 “AI Readable Index”；留空也会使用该默认值。')
  );
  $form->addInput($llmIndexTitle);

  $llmReadInstructions = new Typecho_Widget_Helper_Form_Element_Textarea(
    'llmReadInstructions',
    NULL,
    '',
    _t('推荐读取顺序'),
    _t('每行一条，告诉 AI 如何浏览和核验本站内容。留空使用默认说明：先读索引，再通过 RSS 或站点地图发现文章，引用时保留原标题与原始链接。')
  );
  $form->addInput($llmReadInstructions);

  $llmScopeNotes = new Typecho_Widget_Helper_Form_Element_Textarea(
    'llmScopeNotes',
    NULL,
    '',
    _t('适合回答的问题'),
    _t('每行一条，说明本站内容可以支持哪些主题、问题或任务，会输出在 “Good uses” 段。留空时省略该段。')
  );
  $form->addInput($llmScopeNotes);

  $llmNotServedNotes = new Typecho_Widget_Helper_Form_Element_Textarea(
    'llmNotServedNotes',
    NULL,
    '',
    _t('不作为知识来源的内容'),
    _t('每行一条，例如评论区、后台页面、动态统计或站内搜索结果。应用于 “What’s not served” 段；留空使用主题内置说明。')
  );
  $form->addInput($llmNotServedNotes);

  $llmCitationNotes = new Typecho_Widget_Helper_Form_Element_Textarea(
    'llmCitationNotes',
    NULL,
    '',
    _t('引用与署名规则'),
    _t('每行一条，说明引用本站内容时如何署名、附链接或标注来源。留空使用默认规则：保留文章标题与原始 URL。')
  );
  $form->addInput($llmCitationNotes);

  $llmRecentPostsLimit = new Typecho_Widget_Helper_Form_Element_Text(
    'llmRecentPostsLimit',
    NULL,
    '20',
    _t('最近文章数量'),
    _t('LLM 索引列出的最新文章条数，范围 1–100。推荐 10–50，数量越大文档越长；超出范围时运行时会自动收回到有效区间。')
  );
  $form->addInput($llmRecentPostsLimit);

  $llmPostOutputMode = new Typecho_Widget_Helper_Form_Element_Select(
    'llmPostOutputMode',
    array(
      'summary' => _t('标题、链接和摘要'),
      'link' => _t('仅标题和链接'),
      'full' => _t('包含正文摘录')
    ),
    'summary',
    _t('最近文章的输出内容'),
    _t('“标题、链接和摘要”使用约 180 字摘要；“仅标题和链接”最轻量；“包含正文摘录”最多取约 600 字纯文本。此项只影响最近文章列表。')
  );
  $form->addInput($llmPostOutputMode);

  $llmIncludeCategories = new Typecho_Widget_Helper_Form_Element_Select(
    'llmIncludeCategories',
    array('1' => _t('包含'), '0' => _t('不包含')),
    '1',
    _t('包含分类目录'),
    _t('在 LLM 索引中输出公开分类、文章数量和分类描述，便于 AI 按主题查找内容。')
  );
  $form->addInput($llmIncludeCategories);

  $llmIncludePages = new Typecho_Widget_Helper_Form_Element_Select(
    'llmIncludePages',
    array('1' => _t('包含'), '0' => _t('不包含')),
    '1',
    _t('包含独立页面'),
    _t('在 LLM 索引中列出已发布的 Typecho 独立页面及简短文本摘录，例如关于、投稿说明等。')
  );
  $form->addInput($llmIncludePages);

  $llmFeedUrl = new Typecho_Widget_Helper_Form_Element_Text(
    'llmFeedUrl',
    NULL,
    '/feed/',
    _t('RSS 订阅地址'),
    _t('“Recommended sources” 中 RSS 的来源地址，支持站内路径（默认 /feed/）或完整 URL。留空时省略该入口。')
  );
  $form->addInput($llmFeedUrl);

  $llmSitemapUrl = new Typecho_Widget_Helper_Form_Element_Text(
    'llmSitemapUrl',
    NULL,
    '/sitemap.xml',
    _t('站点地图地址'),
    _t('“Recommended sources” 中 Sitemap 的来源地址，支持站内路径（默认 /sitemap.xml）或完整 URL。站点没有站点地图时请留空。')
  );
  $form->addInput($llmSitemapUrl);

  // ===== 外观样式 =====
  $styleTitle = new Typecho_Widget_Helper_Layout();
  $styleTitle->html('<div class="config-group-title">字体、配色与背景 <small>阅读外观与品牌强调色</small></div>');
  $form->addItem($styleTitle);

  $cnFontCssUrl = new Typecho_Widget_Helper_Form_Element_Text(
    'cnFontCssUrl',
    NULL,
    '',
    _t('Web 字体样式表地址'),
    _t('使用中文网字计划、自建字库等第三方服务时，粘贴服务提供的 CSS 链接（仅支持 HTTP/HTTPS）。需要与下方字体名称成对填写；留空使用系统默认宋体回退链。')
  );
  $form->addInput($cnFontCssUrl);

  $cnFontFamily = new Typecho_Widget_Helper_Form_Element_Text(
    'cnFontFamily',
    NULL,
    '',
    _t('Web 字体名称'),
    _t('填写上方 CSS 中声明的 font-family，例如 LXGW WenKai 或 "Source Han Serif"。名称含空格时可保留引号；只填名称也可使用本机已安装字体。留空不启用自定义字体。')
  );
  $form->addInput($cnFontFamily);

  $cnFontScope = new Typecho_Widget_Helper_Form_Element_Select(
    'cnFontScope',
    array(
      'article' => _t('仅文章内容（推荐）'),
      'paper'   => _t('纸张区域（含列表页）'),
      'all'     => _t('全站所有文字')
    ),
    'article',
    _t('字体应用范围'),
    _t('“文章区域”覆盖文章与独立页面的标题、正文和附带信息，推荐日常使用；“纸张区域”还包括首页列表；“全站”还包括导航、页脚等界面文字，可能改变界面观感并增加字体请求。')
  );
  $form->addInput($cnFontScope);

  $externalLinkColor = new Typecho_Widget_Helper_Form_Element_Text(
    'externalLinkColor',
    NULL,
    '#c17856',
    _t('外部链接强调色'),
    _t('控制正文中 http:// 或 https:// 链接的强调色。主题会把它与当前墨色自动调和，兼顾浅色与深色模式的对比度。填写 3 位或 6 位十六进制颜色，默认温陶棕 #c17856。')
  );
  $form->addInput($externalLinkColor);

  $postCategoryColor = new Typecho_Widget_Helper_Form_Element_Text(
    'postCategoryColor',
    NULL,
    '#c17856',
    _t('文章分类标签强调色'),
    _t('控制文章页顶部分类标签的文字、细边与浅底色。主题会自动匹配浅色和深色模式的明度，不再直接使用刺眼原色。填写 3 位或 6 位十六进制颜色，默认温陶棕 #c17856。')
  );
  $form->addInput($postCategoryColor);

  $customBgUrl = new Typecho_Widget_Helper_Form_Element_Text(
    'customBgUrl',
    NULL,
    '',
    _t('整页背景图片'),
    _t('用小图片铺满浏览器背景的纸面之外区域。填写可公开访问的 PNG、JPG、WebP 等图片地址，建议宽度不小于 1920 像素；留空使用主题自带网格纸背景。')
  );
  $form->addInput($customBgUrl);

  $customBgDarkOverlay = new Typecho_Widget_Helper_Form_Element_Text(
    'customBgDarkOverlay',
    NULL,
    '0.65',
    _t('深色模式背景压暗强度'),
    _t('仅在上方填写了背景图片时生效。范围 0–1，默认 0.65；数值越大背景越暗，0 保持原图，1 完全压成深色，确保纸面文字仍然清楚。')
  );
  $form->addInput($customBgDarkOverlay);

  // ===== 统计与追踪 =====
  $analyticsTitle = new Typecho_Widget_Helper_Layout();
  $analyticsTitle->html('<div class="config-group-title">统计与分析代码 <small>可选，仅对访客输出</small></div>');
  $form->addItem($analyticsTitle);

  $analyticsCode = new Typecho_Widget_Helper_Form_Element_Textarea(
    'analyticsCode',
    NULL,
    '',
    _t('网站统计代码'),
    _t('粘贴第三方平台提供的完整脚本（含 script 标签），例如 Google Analytics、百度统计、Umami 或 Plausible。主题会在所有前台页面底部原样输出，不写入数据库统计表；留空不加载任何统计脚本。')
  );
  $form->addInput($analyticsCode);

  // ===== 社交链接 =====
  $socialTitle = new Typecho_Widget_Helper_Layout();
  $socialTitle->html('<div class="config-group-title">社交链接 <small>留空的项目不会显示在页脚</small></div>');
  $form->addItem($socialTitle);

  $socialGithub = new Typecho_Widget_Helper_Form_Element_Text(
    'socialGithub',
    NULL,
    '',
    _t('GitHub'),
    _t('填写以 https:// 开头的 GitHub 个人主页或组织主页地址。保存后在页脚显示 GitHub 图标，并在结构化数据的 sameAs 中引用。')
  );
  $form->addInput($socialGithub);

  $socialTwitter = new Typecho_Widget_Helper_Form_Element_Text(
    'socialTwitter',
    NULL,
    '',
    _t('Twitter / X'),
    _t('填写以 https:// 开头的 X（Twitter）个人主页或组织主页地址。保存后在页脚显示 X 图标，并在结构化数据的 sameAs 中引用。')
  );
  $form->addInput($socialTwitter);

  $socialWeibo = new Typecho_Widget_Helper_Form_Element_Text(
    'socialWeibo',
    NULL,
    '',
    _t('微博'),
    _t('填写以 https:// 开头的微博个人主页或机构主页地址。保存后在页脚显示微博图标，并在结构化数据的 sameAs 中引用。')
  );
  $form->addInput($socialWeibo);

  $socialEmail = new Typecho_Widget_Helper_Form_Element_Text(
    'socialEmail',
    NULL,
    '',
    _t('邮箱'),
    _t('填写完整的联系邮箱地址，例如 name@example.com。保存后生成 mailto 链接；格式无效或留空时不显示邮箱图标。')
  );
  $form->addInput($socialEmail);

  $socialRss = new Typecho_Widget_Helper_Form_Element_Text(
    'socialRss',
    NULL,
    '',
    _t('RSS 订阅地址'),
    _t('填写可订阅的 RSS / Atom 地址，支持站内路径或完整 URL，例如 /feed/。留空不显示 RSS 图标；输入 http/https 外的协议不会输出。')
  );
  $form->addInput($socialRss);

  // 为输入框补充浏览器原生约束和输入法提示；设置名与已保存的值保持不变。
  if (method_exists($form, 'getInput')) {
    $printerUrlFields = array(
      'logoUrl', 'faviconUrl', 'cnFontCssUrl', 'customBgUrl', 'socialGithub',
      'socialTwitter', 'socialWeibo', 'socialRss', 'llmIndexUrl', 'llmFeedUrl', 'llmSitemapUrl'
    );
    foreach ($printerUrlFields as $printerFieldName) {
      $printerField = $form->getInput($printerFieldName);
      if (!$printerField || empty($printerField->input)) {
        continue;
      }
      $printerField->input->setAttribute('inputmode', 'url');
      $printerField->input->setAttribute('autocomplete', 'off');
      $printerField->input->setAttribute('spellcheck', 'false');
      $printerField->input->setAttribute('placeholder', 'https://… 或 /path');
    }

    foreach (array('externalLinkColor' => '#c17856', 'postCategoryColor' => '#c17856') as $printerFieldName => $printerPlaceholder) {
      $printerField = $form->getInput($printerFieldName);
      if (!$printerField || empty($printerField->input)) {
        continue;
      }
      $printerField->input->setAttribute('pattern', '^#?[0-9a-fA-F]{3}([0-9a-fA-F]{3})?$');
      $printerField->input->setAttribute('maxlength', '7');
      $printerField->input->setAttribute('placeholder', $printerPlaceholder);
      $printerField->input->setAttribute('autocomplete', 'off');
      $printerField->input->setAttribute('spellcheck', 'false');
    }

    $printerEmailField = $form->getInput('socialEmail');
    if ($printerEmailField && !empty($printerEmailField->input)) {
      $printerEmailField->input->setAttribute('type', 'email');
      $printerEmailField->input->setAttribute('inputmode', 'email');
      $printerEmailField->input->setAttribute('autocomplete', 'email');
      $printerEmailField->input->setAttribute('placeholder', 'name@example.com');
    }

    $printerField = $form->getInput('llmRecentPostsLimit');
    if ($printerField && !empty($printerField->input)) {
      $printerField->input->setAttribute('type', 'number');
      $printerField->input->setAttribute('min', '1');
      $printerField->input->setAttribute('max', '100');
      $printerField->input->setAttribute('step', '1');
      $printerField->input->setAttribute('inputmode', 'numeric');
    }

    $printerField = $form->getInput('customBgDarkOverlay');
    if ($printerField && !empty($printerField->input)) {
      $printerField->input->setAttribute('type', 'number');
      $printerField->input->setAttribute('min', '0');
      $printerField->input->setAttribute('max', '1');
      $printerField->input->setAttribute('step', '0.05');
      $printerField->input->setAttribute('inputmode', 'decimal');
    }

    foreach (array('aiSiteSummary' => 3, 'analyticsCode' => 6, 'llmReadInstructions' => 4, 'llmScopeNotes' => 3, 'llmNotServedNotes' => 3, 'llmCitationNotes' => 3) as $printerFieldName => $printerRows) {
      $printerField = $form->getInput($printerFieldName);
      if ($printerField && !empty($printerField->input)) {
        $printerField->input->setAttribute('rows', (string) $printerRows);
      }
    }
  }
}

function printerPaperOptionValue($options, $name, $default = '') {
  if (!$options) {
    return $default;
  }

  if (is_array($options) && array_key_exists($name, $options)) {
    return $options[$name] === null ? $default : $options[$name];
  }

  if ($options instanceof ArrayAccess && isset($options[$name])) {
    return $options[$name] === null ? $default : $options[$name];
  }

  if (is_object($options)) {
    if (isset($options->$name)) {
      return $options->$name === null ? $default : $options->$name;
    }

    if (method_exists($options, '__get')) {
      try {
        $value = $options->__get($name);
        return $value === null ? $default : $value;
      } catch (Exception $e) {
        return $default;
      }
    }

    if (method_exists($options, $name)) {
      try {
        ob_start();
        $result = $options->$name();
        $output = ob_get_clean();
        if ($output !== '') {
          return $output;
        }
        return $result === null ? $default : $result;
      } catch (Exception $e) {
        if (ob_get_level() > 0) {
          ob_end_clean();
        }
        return $default;
      }
    }
  }

  return $default;
}

function printerPaperGetOptions($fallback = null) {
  if (class_exists('Helper') && method_exists('Helper', 'options')) {
    try {
      $options = Helper::options();
      if ($options) {
        return $options;
      }
    } catch (Exception $e) {
      // Fall back to the current archive options below.
    }
  }

  return $fallback;
}

function printerPaperSanitizeWebUrl($url, $siteUrl = '', $allowRelative = true) {
  $url = trim((string) $url);
  if ($url === '') {
    return '';
  }

  if (preg_match('/[\x00-\x1F\x7F<>"\']/u', $url)) {
    return '';
  }

  if (preg_match('/^https?:\/\//i', $url)) {
    return $url;
  }

  if (strpos($url, '//') === 0) {
    $scheme = preg_match('/^https:\/\//i', (string) $siteUrl) ? 'https:' : 'http:';
    return $scheme . $url;
  }

  if (!$allowRelative) {
    return '';
  }

  if ($url[0] === '/') {
    return printerPaperAbsoluteUrl($url, $siteUrl);
  }

  if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $url)) {
    return '';
  }

  return printerPaperAbsoluteUrl($url, $siteUrl);
}

function printerPaperSanitizeLinkUrl($url, $siteUrl = '', $allowRelative = true) {
  $url = trim((string) $url);
  if ($url === '') {
    return '';
  }

  if (preg_match('/[\x00-\x1F\x7F<>"\']/u', $url)) {
    return '';
  }

  if (preg_match('/^https?:\/\//i', $url)) {
    return $url;
  }

  if (strpos($url, '//') === 0) {
    $scheme = preg_match('/^https:\/\//i', (string) $siteUrl) ? 'https:' : 'http:';
    return $scheme . $url;
  }

  if (!$allowRelative) {
    return '';
  }

  if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $url)) {
    return '';
  }

  return $url;
}

function printerPaperCssUrlValue($url, $siteUrl = '') {
  $url = printerPaperSanitizeWebUrl($url, $siteUrl, true);
  if ($url === '') {
    return '';
  }

  return 'url("' . addcslashes($url, "\\\"\n\r\f") . '")';
}

function printerPaperPlainText($value, $limit = 0) {
  $text = (string) $value;
  // 块级标签边界先转空格，避免 strip_tags 把相邻文字粘在一起（如 "a<br>b" → "ab"）
  $text = preg_replace('/<br\s*\/?>/i', ' ', $text);
  $text = preg_replace('/<\/(?:p|div|li|h[1-6]|blockquote|pre|tr|td|th|section|article|figure|figcaption)>\s*/i', ' ', $text);
  $text = html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8');
  $text = preg_replace('/\s+/u', ' ', $text);
  $text = trim($text);

  if ($limit > 0) {
    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
      if (mb_strlen($text, 'UTF-8') > $limit) {
        return rtrim(mb_substr($text, 0, $limit, 'UTF-8')) . '...';
      }
    } elseif (strlen($text) > $limit) {
      return rtrim(substr($text, 0, $limit)) . '...';
    }
  }

  return $text;
}

function printerPaperMarkdownText($value, $limit = 0) {
  $text = printerPaperPlainText($value, $limit);
  $text = str_replace(array("\r", "\n"), ' ', $text);
  return trim($text);
}

function printerPaperMarkdownMultiline($value) {
  $text = html_entity_decode(strip_tags((string) $value), ENT_QUOTES, 'UTF-8');
  $text = str_replace("\r\n", "\n", $text);
  $text = str_replace("\r", "\n", $text);
  $lines = array();
  foreach (explode("\n", $text) as $line) {
    $line = trim(preg_replace('/\s+/u', ' ', $line));
    if ($line !== '') {
      $lines[] = $line;
    }
  }
  return $lines;
}

function printerPaperMarkdownLink($label, $url) {
  $label = str_replace(array('[', ']'), array('\\[', '\\]'), printerPaperMarkdownText($label));
  $url = trim((string) $url);
  if ($label === '') {
    $label = $url;
  }
  $url = str_replace(array(' ', '(', ')'), array('%20', '%28', '%29'), $url);
  return '[' . $label . '](' . $url . ')';
}

function printerPaperAbsoluteUrl($url, $siteUrl = '') {
  $url = trim((string) $url);
  if ($url === '') {
    return '';
  }

  if (preg_match('/^https?:\/\//i', $url)) {
    return $url;
  }

  $siteUrl = trim((string) $siteUrl);
  if ($siteUrl === '') {
    return '';
  }

  if (strpos($url, '//') === 0) {
    $scheme = preg_match('/^https:\/\//i', $siteUrl) ? 'https:' : 'http:';
    return $scheme . $url;
  }

  // 只允许 http/https；data:、javascript: 等其它协议不拼接成坏链接
  if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $url)) {
    return '';
  }

  if ($url[0] === '/') {
    return rtrim($siteUrl, '/') . $url;
  }

  return rtrim($siteUrl, '/') . '/' . ltrim($url, '/');
}


function printerPaperCurrentUrl($archive, $siteUrl = '') {
  if ($archive && isset($archive->permalink) && trim((string) $archive->permalink) !== '') {
    return (string) $archive->permalink;
  }

  if ($archive && method_exists($archive, 'permalink')) {
    ob_start();
    $archive->permalink();
    $url = trim(ob_get_clean());
    if ($url !== '') {
      return $url;
    }
  }

  return $siteUrl;
}


function printerPaperNormalizeFontFamily($input) {
  $value = trim((string) $input);
  if ($value === '') {
    return '';
  }

  if (strpos($value, ',') !== false) {
    return $value;
  }

  if (strpos($value, '"') !== false || strpos($value, "'") !== false) {
    return $value;
  }

  if (preg_match('/\s/u', $value)) {
    return '"' . $value . '"';
  }

  return $value;
}

function printerPaperNormalizeHexColor($input) {
  $value = trim((string) $input);
  if ($value === '') {
    return '';
  }

  if ($value[0] !== '#') {
    $value = '#' . $value;
  }

  if (!preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $value, $m)) {
    return '';
  }

  $hex = strtolower($m[1]);
  if (strlen($hex) === 3) {
    $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
  }

  return '#' . $hex;
}

function printerPaperHexToRgbTriplet($hexColor) {
  $hex = printerPaperNormalizeHexColor($hexColor);
  if ($hex === '') {
    return '';
  }

  $hex = substr($hex, 1);
  $r = hexdec(substr($hex, 0, 2));
  $g = hexdec(substr($hex, 2, 2));
  $b = hexdec(substr($hex, 4, 2));

  return $r . ' ' . $g . ' ' . $b;
}

function printerPaperGetRandomCids($count = 4, $categorySlugsText = '') {
  $count = (int) $count;
  if ($count < 1) {
    $count = 4;
  }

  $db = Typecho_Db::get();
  $prefix = $db->getPrefix();

  $select = $db->select('c.cid')
    ->from($prefix . 'contents AS c')
    ->where('c.type = ?', 'post')
    ->where('c.status = ?', 'publish')
    ->where('c.created <= ?', time())
    ->order('c.created', Typecho_Db::SORT_DESC)
    ->limit(200);

  $slugText = trim((string) $categorySlugsText);
  if ($slugText !== '') {
    $slugs = array_values(array_filter(array_map(function ($s) {
      $s = trim($s);
      // 只允许合法的 slug 字符（字母、数字、连字符、下划线）
      return ($s !== '' && preg_match('/^[a-zA-Z0-9_\-]+$/', $s)) ? $s : null;
    }, explode(',', $slugText))));

    if (!empty($slugs)) {
      $midSelect = $db->select('m.mid')
        ->from($prefix . 'metas AS m')
        ->where('m.type = ?', 'category')
        ->where('m.slug IN ?', $slugs);

      $midRows = $db->fetchAll($midSelect);
      $mids = array_map(function ($row) {
        return (int) $row['mid'];
      }, $midRows);

      if (empty($mids)) {
        return array();
      }

      $select->join($prefix . 'relationships AS r', 'c.cid = r.cid', Typecho_Db::LEFT_JOIN)
        ->where('r.mid IN ?', $mids)
        ->group('c.cid');
    }
  }

  $rows = $db->fetchAll($select);
  if (empty($rows)) {
    return array();
  }

  $cids = array_map(function ($row) {
    return (int) $row['cid'];
  }, $rows);

  shuffle($cids);
  return array_slice($cids, 0, $count);
}

/**
 * 嵌套评论渲染回调。
 *
 * Typecho 渲染评论列表时会自动调用名为 threadedComments 的全局函数（覆盖内置
 * threadedCommentsCallback）。在此控制单条评论的 HTML 结构，并在存在子评论
 * （如博主对访客评论的回复）时递归输出，从而修复主题原本只平铺顶层评论、
 * 导致博主回复丢失的问题。
 *
 * @param Widget_Comments_Archive $comments 当前评论对象
 * @param mixed                   $options   listComments 传入的选项
 */
function threadedComments($comments, $options)
{
  // 判断是否为博主回复：评论者 user id 等于文章作者 user id
  $isAuthor = $comments->authorId && ($comments->authorId == $comments->ownerId);
  $commentClass = 'comment-item' . ($isAuthor ? ' comment-by-author' : '');
  ?>
  <li id="comment-<?php $comments->theId(); ?>" class="<?php echo htmlspecialchars($commentClass, ENT_QUOTES, 'UTF-8'); ?>">
    <p class="comment-meta">
      <span class="comment-author"><?php $comments->author(); ?></span><?php if ($isAuthor): ?><span class="comment-badge"><?php _e('博主'); ?></span><?php endif; ?>
      <span class="comment-dot">·</span>
      <time datetime="<?php $comments->date('c'); ?>"><?php $comments->date('Y-m-d H:i'); ?></time>
    </p>
    <div class="comment-content"><?php $comments->content(); ?></div>

    <?php if ($comments->children): ?>
      <ol class="comment-children">
        <?php $comments->threadedComments($options); ?>
      </ol>
    <?php endif; ?>
  </li>
  <?php
}
