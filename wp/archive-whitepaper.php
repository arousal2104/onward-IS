<?php
global $body_class;
$body_class = '';
$categories = get_the_category();
$args = array(
  'taxonomy' => 'whitepaper_category',
);
$categories = get_categories($args);
?>
<?php get_header(); ?>

<main>

  <?php get_template_part('template-parts/floating'); ?>


  <seciton id="hero" class="in-hero in-hero--document">
    <div class="in-hero__in in-hero__in--document">
      <h1 class="in-hero__ttl">DOCUMENT</h1>
      <div class="in-hero__ruby">お役立ち資料</div>
      <div class="in-hero__desc">セールスプロモーション、コーポレートブランディング、インナーブランディング、OEM・ODMに関連する<br>お役立ち資料が無料でダウンロードできますので、是非ご覧ください。</div>
    </div>
  </seciton>

  <section class="document-list">
    <div class="document-list__in">
      <?php if (!empty($categories)) : ?>
        <div class="flex document-list__category-list">
          <?php foreach ($categories as $category) : ?>
            <a href="<?php echo esc_url(get_term_link($category)); ?>" class="document-list__category"><?php echo esc_html($category->name); ?></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>


      <?php
      $paged = get_query_var('paged') ? get_query_var('paged') : 1;
      $args = array(
        'posts_per_page' => 10,
        'post_type' => 'whitepaper',
        'paged' => $paged,
        'order' => 'DESC',
        'post_status' => 'publish',
      );
      $the_query = new WP_Query($args);
      if ($the_query->have_posts()) :
      ?>
        <div class="document-list__list">
          <?php while ($the_query->have_posts()) : $the_query->the_post();
            $taxonomy_slug = "whitepaper_category";
            $categories = get_the_terms($post->ID, $taxonomy_slug);
          ?>
            <a href="<?php echo CFS()->get('url'); ?>" class="document-list__box">
              <div class="document-list__box-img">
                <?php the_post_thumbnail(); ?>
              </div>
              <div class="document-list__box-text">
                <?php if (!empty($categories)) : ?>
                  <div class="document-list__box-info">
                    <?php foreach ($categories as $category) : ?>
                      <div class="document-list__box-category"><?php echo esc_html($category->name); ?></div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
                <h3 class="document-list__box-ttl"><?php the_title(); ?></h3>
                <h3 class="document-list__box-lead"><?php echo CFS()->get('lead'); ?></h3>
                <div class="btn btn--document document-list__btn">
                  <span>お役立ち資料をダウンロード</span>
                </div>
              </div>
            </a>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </div>

    <?php
    $GLOBALS['wp_query']->max_num_pages = $the_query->max_num_pages;
    the_posts_pagination(array(
      'mid_size' => 1,
      'prev_text' => '<span></span>',
      'next_text' => '<span></span>'
    ));
    wp_reset_postdata();
    ?>

    <!-- <nav class="pagination">
      <div class="pagination__in">
        <a class="pagination__arrow pagination__arrow--left" href=""></a>

        <div class="pagination__list">
          <a href="#">1</a>
          <a href="#">2</a>
          <span>3</span>
          <a href="#">4</a>
          <a href="#">5</a>
        </div>

        <a class="pagination__arrow pagination__arrow--right" href=""></a>
      </div>
    </nav> -->

  </section>

  <div class="breadcrumbs">
    <ul class="breadcrumbs__list">
      <li class="breadcrumbs__item">
        <a href="<?php echo esc_url(home_url('/')); ?>">トップ</a>
      </li>




      <li class="breadcrumbs__item">
        <span>お役立ち資料</span>
      </li>

    </ul>
  </div>

</main>

<?php get_footer(); ?>