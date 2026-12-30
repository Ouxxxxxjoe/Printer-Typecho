    <div class="paper-edge-bottom" aria-hidden="true"></div>
    </main>
    <!-- Printer Theme Footer -->
    <footer class="site-footer">
      <?php
        $printerFooterOptions = function_exists('printerPaperGetOptions') ? printerPaperGetOptions($this->options) : $this->options;
        $printerFooterSiteUrl = function_exists('printerPaperOptionValue') ? printerPaperOptionValue($printerFooterOptions, 'siteUrl') : '';
        $printerSocialGithub = function_exists('printerPaperSanitizeWebUrl') ? printerPaperSanitizeWebUrl($this->options->socialGithub, $printerFooterSiteUrl, false) : trim((string) $this->options->socialGithub);
        $printerSocialTwitter = function_exists('printerPaperSanitizeWebUrl') ? printerPaperSanitizeWebUrl($this->options->socialTwitter, $printerFooterSiteUrl, false) : trim((string) $this->options->socialTwitter);
        $printerSocialWeibo = function_exists('printerPaperSanitizeWebUrl') ? printerPaperSanitizeWebUrl($this->options->socialWeibo, $printerFooterSiteUrl, false) : trim((string) $this->options->socialWeibo);
        $printerSocialRss = function_exists('printerPaperSanitizeLinkUrl') ? printerPaperSanitizeLinkUrl($this->options->socialRss, $printerFooterSiteUrl, true) : trim((string) $this->options->socialRss);
        $printerLlmIndexUrl = function_exists('printerPaperLlmIndexUrl') ? printerPaperLlmIndexUrl($printerFooterOptions) : '';
        $printerSocialEmail = trim((string) $this->options->socialEmail);
        $printerSocialEmail = filter_var($printerSocialEmail, FILTER_VALIDATE_EMAIL) ? $printerSocialEmail : '';
      ?>
      <div class="site-footer-card">
        <!-- 社交链接 -->
        <div class="site-footer-social">
          <?php if ($printerSocialGithub !== ''): ?>
            <a href="<?php echo htmlspecialchars($printerSocialGithub, ENT_QUOTES, 'UTF-8'); ?>" class="social-link" target="_blank" rel="noopener" title="GitHub" aria-label="GitHub">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
            </a>
          <?php endif; ?>
          <?php if ($printerSocialTwitter !== ''): ?>
            <a href="<?php echo htmlspecialchars($printerSocialTwitter, ENT_QUOTES, 'UTF-8'); ?>" class="social-link" target="_blank" rel="noopener" title="Twitter" aria-label="Twitter">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
          <?php endif; ?>
          <?php if ($printerSocialWeibo !== ''): ?>
            <a href="<?php echo htmlspecialchars($printerSocialWeibo, ENT_QUOTES, 'UTF-8'); ?>" class="social-link" target="_blank" rel="noopener" title="微博" aria-label="微博">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M10.098 20.323c-3.977.391-7.414-1.406-7.672-4.02-.259-2.609 2.759-5.047 6.74-5.441 3.979-.394 7.413 1.404 7.671 4.018.259 2.6-2.759 5.049-6.737 5.439l-.002.004zM9.05 17.219c-.384.616-1.208.884-1.829.602-.612-.279-.793-.991-.406-1.593.379-.595 1.176-.861 1.793-.601.622.263.82.972.442 1.592zm1.27-1.627c-.141.237-.449.353-.689.253-.236-.09-.313-.361-.177-.586.138-.227.436-.346.672-.24.239.09.315.36.18.573h.014zm.176-2.719c-1.893-.493-4.033.45-4.857 2.118-.836 1.704-.026 3.591 1.886 4.21 1.983.64 4.318-.341 5.132-2.179.8-1.793-.201-3.642-2.161-4.149zm7.563-1.224c-.346-.105-.579-.18-.402-.649.386-1.017.425-1.893.003-2.521-.789-1.168-2.947-1.108-5.388-.031 0 0-.772.338-.575-.274.381-1.205.324-2.213-.27-2.8-1.346-1.327-4.928.047-8.001 3.07C1.353 10.476 0 12.555 0 14.359c0 3.457 4.439 5.56 8.783 5.56 5.691 0 9.479-3.302 9.479-5.929 0-1.587-1.339-2.486-2.203-2.741zm.9-5.673c-.063-.146-.228-.213-.368-.147-.142.065-.21.22-.147.366.235.55.356 1.134.356 1.738 0 .38-.05.756-.149 1.12-.043.152.045.31.197.353.152.043.31-.045.353-.197.115-.418.174-.851.174-1.287 0-.68-.14-1.343-.416-1.946zm2.082-1.303c-.126-.293-.457-.428-.742-.301-.285.127-.417.456-.291.749.388.9.586 1.854.586 2.837 0 .618-.081 1.23-.241 1.82-.074.261.078.532.339.606.261.074.532-.078.606-.339.185-.687.28-1.399.28-2.121 0-1.112-.227-2.189-.671-3.211l-.866-.04z"/></svg>
            </a>
          <?php endif; ?>
          <?php if ($printerSocialEmail !== ''): ?>
            <a href="mailto:<?php echo htmlspecialchars($printerSocialEmail, ENT_QUOTES, 'UTF-8'); ?>" class="social-link" title="邮箱" aria-label="邮箱">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
            </a>
          <?php endif; ?>
          <?php if ($printerSocialRss !== ''): ?>
            <a href="<?php echo htmlspecialchars($printerSocialRss, ENT_QUOTES, 'UTF-8'); ?>" class="social-link" target="_blank" rel="noopener" title="RSS 订阅" aria-label="RSS 订阅">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M6.503 20.752c0 1.794-1.456 3.248-3.251 3.248-1.796 0-3.252-1.454-3.252-3.248 0-1.794 1.456-3.248 3.252-3.248 1.795.001 3.251 1.454 3.251 3.248zm-6.503-12.572v4.811c6.05.062 10.96 4.966 11.022 11.009h4.817c-.062-8.71-7.118-15.758-15.839-15.82zm0-3.368c10.58.046 19.152 8.594 19.183 19.188h4.817c-.03-13.231-10.736-23.982-23.999-24.004v4.816h-.001z"/></svg>
            </a>
          <?php endif; ?>
          <?php if ($printerLlmIndexUrl !== ''): ?>
            <a href="<?php echo htmlspecialchars($printerLlmIndexUrl, ENT_QUOTES, 'UTF-8'); ?>" class="social-link social-link-llm" rel="alternate" type="text/markdown" title="LLM 可读内容出口" aria-label="LLM 可读内容出口">
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
                <path d="M5 4.5h14A2.5 2.5 0 0 1 21.5 7v10A2.5 2.5 0 0 1 19 19.5H5A2.5 2.5 0 0 1 2.5 17V7A2.5 2.5 0 0 1 5 4.5zm0 2A.5.5 0 0 0 4.5 7v10a.5.5 0 0 0 .5.5h14a.5.5 0 0 0 .5-.5V7a.5.5 0 0 0-.5-.5H5z"/>
                <path d="M6.4 8.7h1.9v5h2.5v1.6H6.4V8.7zm5.3 0h1.8l1.4 2.4 1.4-2.4h1.8v6.6h-1.7v-3.7l-1.1 1.9h-.8l-1.1-1.9v3.7h-1.7V8.7z"/>
              </svg>
            </a>
          <?php endif; ?>
        </div>

        <!-- 分隔装饰 -->
        <div class="site-footer-divider">
          <span class="divider-line"></span>
          <span class="divider-dot"></span>
          <span class="divider-line"></span>
        </div>

        <!-- 版权信息 -->
        <div class="site-footer-copyright">
          <?php if ($this->options->footerCopyright): ?>
            <?php echo htmlspecialchars($this->options->footerCopyright, ENT_QUOTES, 'UTF-8'); ?>
          <?php else: ?>
            &copy; <?php echo date('Y'); ?> <?php $this->options->title(); ?>
          <?php endif; ?>
        </div>

        <!-- 技术标识 -->
        <div class="site-footer-powered">
          <span>Powered by</span>
          <a href="http://typecho.org/" target="_blank" rel="noopener">Typecho</a>
        </div>
      </div>

      <!-- 返回顶部按钮 -->
      <button type="button" class="back-to-top" id="back-to-top" aria-label="返回顶部">
        <svg viewBox="0 0 24 24" fill="currentColor">
          <path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6z"/>
        </svg>
      </button>
    </footer>

  </div>
  <script>
    (function () {
      var root = document.documentElement;
      var toggle = document.getElementById('theme-toggle');
      if (!toggle) return;

      var syncState = function () {
        var isDark = root.classList.contains('dark');
        toggle.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        var title = isDark ? toggle.getAttribute('data-title-light') : toggle.getAttribute('data-title-dark');
        toggle.setAttribute('title', title || (isDark ? '切换到日间模式' : '切换到夜间模式'));
      };

      syncState();
      toggle.addEventListener('click', function () {
        root.classList.add('theme-animating');
        var nextDark = !root.classList.contains('dark');
        root.classList.toggle('dark', nextDark);
        try {
          localStorage.setItem('printer-theme-mode', nextDark ? 'dark' : 'light');
        } catch (e) {}
        syncState();
        // 等待过渡动画完成（320ms CSS 过渡 + 50ms 缓冲）
        window.setTimeout(function () {
          root.classList.remove('theme-animating');
        }, 370);
      });
    })();
  </script>
  <script>
    // 纸张叠落入场 —— IntersectionObserver 视口触发
    (function () {
      var items = document.querySelectorAll('.post-item, .paper-title, .paper-subtitle, .paper-meta');
      if (!items.length) return;

      // 不支持 IntersectionObserver 的浏览器直接显示，内容不丢
      if (!('IntersectionObserver' in window)) {
        items.forEach(function (el) { el.classList.add('in-view'); });
        return;
      }

      // 前密后疏延迟序列（差值递增，模拟真实叠纸节奏）
      var delays = [0, 60, 130, 210, 300, 400, 510, 630];

      // 预计算每个元素在其父级 children 中的索引（DOM 顺序，稳定；
      // 不能用 IntersectionObserver 回调里的 entries 序号，同批回调内顺序不稳定）
      var indexByEl = new WeakMap();
      items.forEach(function (el) {
        if (!el.parentElement) return;
        indexByEl.set(el, Array.prototype.indexOf.call(el.parentElement.children, el));
      });

      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          var el = entry.target;
          var idx = indexByEl.get(el) || 0;
          el.style.transitionDelay = delays[Math.min(idx, delays.length - 1)] + 'ms';
          el.classList.add('in-view');
          io.unobserve(el); // 只触发一次
        });
      }, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });

      items.forEach(function (el) { io.observe(el); });
    })();
  </script>
  <?php if ($this->options->analyticsCode): ?>
    <?php echo $this->options->analyticsCode; ?>
  <?php endif; ?>
  <script>
    // 阅读进度条
    (function () {
      var bar = document.getElementById('reading-progress');
      if (!bar) return;
      var article = document.querySelector('article');
      if (!article) return;

      // 最小文章高度阈值：只有文章足够长时才显示进度条
      var MIN_ARTICLE_HEIGHT = window.innerHeight * 1.5; // 文章高度至少为视窗高度的1.5倍

      // 检查文章是否足够长
      var checkArticleLength = function () {
        var articleHeight = article.offsetHeight;
        if (articleHeight < MIN_ARTICLE_HEIGHT) {
          bar.style.display = 'none';
          return false;
        }
        bar.style.display = '';
        return true;
      };

      // 平滑追迟：rAF + lerp 0.18，进度条比实际滚动慢半拍追上
      // prefers-reduced-motion 下走原生 CSS scroll（无 JS 插值），由全局 reduce 规则覆盖
      var target = 0, current = 0, running = false;
      var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      var loop = function () {
        current += (target - current) * 0.18;
        if (Math.abs(target - current) < 0.1) {
          current = target;
          bar.style.width = current + '%';
          bar.setAttribute('aria-valuenow', Math.round(current));
          running = false;
          return;
        }
        bar.style.width = current + '%';
        bar.setAttribute('aria-valuenow', Math.round(current));
        requestAnimationFrame(loop);
      };

      var update = function () {
        if (bar.style.display === 'none') return;
        // offsetTop 相对纸张容器，漏掉容器上方的头部高度会让进度提前走满；改用文档坐标
        var articleTop = article.getBoundingClientRect().top + window.scrollY;
        var total = articleTop + article.offsetHeight - window.innerHeight;
        target = total > 0 ? Math.min(100, Math.max(0, (window.scrollY / total) * 100)) : 100;
        if (reduceMotion) {
          // 降级：直接赋值，不加 lerp
          current = target;
          bar.style.width = target + '%';
          bar.setAttribute('aria-valuenow', Math.round(target));
          return;
        }
        if (!running) { running = true; requestAnimationFrame(loop); }
      };

      // 初始化检查
      if (!checkArticleLength()) return;

      window.addEventListener('scroll', update, { passive: true });
      update();
    })();

    // 搜索框展开/收起
    (function () {
      var form  = document.querySelector('.header-search');
      var input = document.getElementById('header-search-input');
      var btn   = document.querySelector('.header-search-btn');
      if (!form || !input || !btn) return;

      var setExpanded = function (expanded) {
        form.classList.toggle('open', expanded);
        btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
      };

      btn.addEventListener('click', function (e) {
        if (!form.classList.contains('open')) {
          e.preventDefault();
          setExpanded(true);
          // 确保在DOM更新后聚焦
          requestAnimationFrame(function () {
            input.focus();
          });
        }
        // 已展开时点击提交按钮，表单正常提交
      });

      // 点击表单外部时收起
      document.addEventListener('click', function (e) {
        if (!form.contains(e.target)) {
          setExpanded(false);
        }
      });

      // Esc 键收起
      input.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          setExpanded(false);
          btn.focus();
        }
      });
    })();

    // 文章估读时长
    (function () {
      var timeEl = document.getElementById('post-reading-time');
      if (!timeEl) return;
      var content = document.querySelector('article .post-content') || document.querySelector('article .post-excerpt');
      if (!content) return;
      var chars = content.innerText.replace(/\s+/g, '').length;
      var minutes = Math.max(1, Math.ceil(chars / 200));
      timeEl.textContent = '约 ' + minutes + ' 分钟读完';
    })();

    // 返回顶部按钮
    (function () {
      var backToTop = document.getElementById('back-to-top');
      if (!backToTop) return;

      // 显示/隐藏按钮
      var toggleVisibility = function () {
        if (window.scrollY > 300) {
          backToTop.classList.add('visible');
        } else {
          backToTop.classList.remove('visible');
        }
      };

      window.addEventListener('scroll', toggleVisibility, { passive: true });
      toggleVisibility();

      // 点击返回顶部
      backToTop.addEventListener('click', function () {
        var reduceMotion = false;
        if (window.matchMedia) {
          reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        }
        window.scrollTo({
          top: 0,
          behavior: reduceMotion ? 'auto' : 'smooth'
        });
      });
    })();
  </script>
  <script>
    // TOC 目录 + 标题锚点 + 滚动高亮
    (function () {
      var content = document.querySelector('article .post-content');
      if (!content) return;

      var headings = content.querySelectorAll('h2, h3');
      if (headings.length < 2) return; // 少于 2 个标题不生成 TOC

      // 1. 给标题生成唯一 slug + id（保留已有 id，中文保留）
      var usedSlugs = {};
      headings.forEach(function (h) {
        if (h.id) {
          usedSlugs[h.id] = true;
          return;
        }
        var base = makeSlug(h.textContent) || 'section';
        var slug = base;
        var suffix = 2;
        while (usedSlugs[slug] || document.getElementById(slug)) {
          slug = base + '-' + suffix;
          suffix++;
        }
        usedSlugs[slug] = true;
        h.id = slug;
      });

      // 2. 构建 TOC DOM：固定浮层，不占用正文版心
      var toc = document.createElement('nav');
      toc.id = 'post-toc';
      toc.className = 'post-toc has-items';
      toc.setAttribute('aria-label', '文章目录');
      var html = '<p class="post-toc-title">目录</p><ul class="post-toc-list">';
      headings.forEach(function (h) {
        var level = h.tagName.charAt(1); // 2 / 3
        html += '<li class="toc-level-' + level + '">' +
                '<a href="#' + escapeHtml(h.id) + '" data-toc-target="' + escapeHtml(h.id) + '">' +
                escapeHtml((h.textContent || '').trim()) + '</a></li>';
      });
      html += '</ul>';
      toc.innerHTML = html;

      var toggle = document.createElement('button');
      toggle.type = 'button';
      toggle.className = 'post-toc-toggle';
      toggle.setAttribute('aria-controls', 'post-toc');
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-label', '打开文章目录');
      toggle.innerHTML = '<svg viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M2.5 4a.75.75 0 0 1 .75-.75h9.5a.75.75 0 0 1 0 1.5h-9.5A.75.75 0 0 1 2.5 4zm0 4a.75.75 0 0 1 .75-.75h9.5a.75.75 0 0 1 0 1.5h-9.5A.75.75 0 0 1 2.5 8zm0 4a.75.75 0 0 1 .75-.75h9.5a.75.75 0 0 1 0 1.5h-9.5a.75.75 0 0 1-.75-.75z"/></svg><span>目录</span>';

      document.body.appendChild(toggle);
      document.body.appendChild(toc);

      var wideQuery = window.matchMedia ? window.matchMedia('(min-width: 1800px)') : null;
      var setOpen = function (open) {
        toc.classList.toggle('open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? '关闭文章目录' : '打开文章目录');
      };

      toggle.addEventListener('click', function () {
        setOpen(!toc.classList.contains('open'));
      });

      document.addEventListener('click', function (e) {
        if (!toc.classList.contains('open')) return;
        if (toc.contains(e.target) || toggle.contains(e.target)) return;
        setOpen(false);
      });

      document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape' || !toc.classList.contains('open')) return;
        setOpen(false);
        toggle.focus();
      });

      // 3. 滚动高亮当前章节（IntersectionObserver，复用入场动画机制）
      if ('IntersectionObserver' in window) {
        var links = toc.querySelectorAll('a');
        var linkByHref = {};
        links.forEach(function (a) {
          linkByHref[a.getAttribute('data-toc-target')] = a;
        });

        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            links.forEach(function (a) { a.classList.remove('toc-active'); });
            var active = linkByHref[entry.target.id];
            if (active) active.classList.add('toc-active');
          });
        }, { rootMargin: '-20% 0px -60% 0px' }); // 标题进入视口上 1/5 区域（20%~40%）时高亮

        headings.forEach(function (h) { io.observe(h); });
      }

      // 4. 平滑滚动（点击 TOC 链接）
      toc.addEventListener('click', function (e) {
        var link = e.target && e.target.closest ? e.target.closest('a') : null;
        if (!link || !toc.contains(link)) return;
        e.preventDefault();
        var target = document.getElementById(link.getAttribute('data-toc-target'));
        if (!target) return;
        var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
        history.replaceState(null, '', '#' + target.id);
        if (!wideQuery || !wideQuery.matches) setOpen(false);
      });

      // --- 工具函数 ---
      function makeSlug(text) {
        return (text || '').trim()
          .toLowerCase()
          .replace(/[^\w\u4e00-\u9fa5\s-]/g, '') // 保留中英文、数字、空格、连字符
          .replace(/[\s_]+/g, '-')               // 空格/下划线转连字符
          .replace(/-+/g, '-')                    // 合并连续连字符
          .replace(/^-|-$/g, '');                 // 去首尾连字符
      }
      function escapeHtml(s) {
        return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
      }
    })();
  </script>
  <?php $this->footer(); ?>
</body>
</html>
