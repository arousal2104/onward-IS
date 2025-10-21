<!-- サイドメニュー -->
<aside class="two-col__sidebar column-sidebar">

  <form id="slidebar-search" class="sidebar-search" action="<?php echo home_url('/'); ?>">
    <div class="sidebar-search__body">
      <input name="s" class="sidebar-search__textarea" type="search" placeholder="キーワードから探す">
      <input type="hidden" name="post_type" value="column">
      <button accesskey="f" class="sidebar-search__button" type="submit" id="searchsubmit">
        <img class="sidebar-search__img" src="<?php echo assets_path() ?>img/common/search.svg" alt="">
      </button>
    </div>
  </form>


  <?php
  $args = array(
    'taxonomy' => 'column_category',
  );
  $categories = get_categories($args);
  if (!empty($categories)) :
  ?>

    <div class="sidebar-category">
      <h2 class="sidebar-category__ttl">カテゴリで探す</h2>
      <ul class="sidebar-category__list">
        <?php foreach ((array)$categories as $category) : ?>
          <li class="sidebar-category__item"><a href="<?php echo get_category_link($category->term_id); ?>"><?php echo $category->name; ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

  <?php endif; ?>

  <div class="sidebar-reccomend">
    <h2 class="sidebar-reccomend__ttl">よく読まれている記事</h2>
    <div class="sidebar-reccomend__list">

      <?php
      // views post metaで記事のPV情報を取得する
      setPostViews(get_the_ID());


      $args = array(
        'post_type' => 'column',
        'post_status' => 'publish',
        'meta_key' => 'post_views_count',
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
        'posts_per_page' => 5 // ← 5件取得
      );

      // WP_Queryによるループ
      $query = new WP_Query($args);
      if ($query->have_posts()) :
        while ($query->have_posts()) :
          $query->the_post();
      ?>

          <a href="<?php the_permalink(); ?>" class="sidebar-reccomend__box">
            <div class="sidebar-reccomend__box-img"><?php the_post_thumbnail(); ?></div>
            <div class="sidebar-reccomend__box-text">
              <h3><?php the_title(); ?></h3>
            </div>
          </a>

      <?php
        endwhile;
      endif;
      wp_reset_postdata();
      ?>

    </div>
  </div>

  <div class="sidebar-contact">
      <div class="sidebar-contact__desc">導入前のご質問・ご相談はお気軽に</div>
      <a class="btn btn--document-min sidebar-contact__btn" href="https://smart.onward-cd.co.jp/contact_i">お問合せ・ご相談</a>
    </div>

  <div class="sticky">
    
    <a class="sidebar-bn" href="<?php echo esc_url(home_url('/')); ?>whitepaper/">
      <img class="sidebar-bn__img" src="<?php echo assets_path() ?>img/column/column_download.png" alt="">
    </a>
  </div>

</aside>