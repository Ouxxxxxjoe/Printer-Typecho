<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>
<div id="reading-progress" role="progressbar" aria-label="<?php _e('阅读进度'); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"></div>

<article>
  <div class="post-taxonomy">
    <p class="post-meta post-meta-category">
      <span class="post-meta-label"><?php _e('分类'); ?></span>
      <span class="post-meta-value">
        <?php $this->category(''); ?>
      </span>
    </p>
    <?php ob_start(); $this->tags('', true, ''); $printerPostTags = trim(ob_get_clean()); ?>
    <?php if ($printerPostTags !== ''): ?>
      <p class="post-meta post-meta-tags">
        <span class="post-meta-label"><?php _e('标签'); ?></span>
        <span class="post-meta-value">
          <?php echo $printerPostTags; ?>
        </span>
      </p>
    <?php endif; ?>
  </div>
  <p class="post-date">
    <?php $this->date(); ?>
    <?php if ($this->options->showReadingTime == '1'): ?>
      &nbsp;·&nbsp;<span id="post-reading-time"></span>
    <?php endif; ?>
  </p>
  <h1 class="paper-title"><?php $this->title(); ?></h1>
  <div class="post-content">
    <?php printerPaperRenderContent($this); ?>
  </div>
</article>

<nav class="post-nav">
  <div class="post-nav-item post-nav-prev">
    <span class="post-nav-label"><?php _e('上一篇'); ?></span>
    <span class="post-nav-link">
      <?php $this->thePrev('%s', _t('已经是第一篇了')); ?>
    </span>
  </div>
  <div class="post-nav-item post-nav-next">
    <span class="post-nav-label"><?php _e('下一篇'); ?></span>
    <span class="post-nav-link">
      <?php $this->theNext('%s', _t('已经是最后一篇了')); ?>
    </span>
  </div>
</nav>

<?php $this->need('comments.php'); ?>
<?php $this->need('footer.php'); ?>
