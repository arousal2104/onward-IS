<?php get_header(); ?>

<main>

  <?php get_template_part('template-parts/floating'); ?>

  <seciton id="hero" class="in-hero in-hero--document-service">
    <div class="in-hero__in in-hero__in--document-service">
      <h1 class="in-hero__ttl">DOCUMENT</h1>
      <div class="in-hero__ruby">サービス資料</div>
      <div class="in-hero__desc">サービスの特長や事例などをまとめた資料がダウンロードできますので是非ご覧ください。</div>
    </div>
  </seciton>

  <section class="document-list">
    <div class="document-list__in">

      <div class="document-list__list">



        <?php
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
        $args = array(
          'posts_per_page' => 10,
          'post_type' => 'catalog',
          'paged' => $paged,
          'order' => 'DESC',
          'post_status' => 'publish',
        );
        $the_query = new WP_Query($args);
        if ($the_query->have_posts()) :
        ?>

          <?php while ($the_query->have_posts()) : $the_query->the_post(); ?>
            <a href="<?php echo CFS()->get('url'); ?>" class="document-list__box">
              <div class="document-list__box-img">
                <?php the_post_thumbnail(); ?>
              </div>
              <div class="document-list__box-text">
                <div class="document-list__box-info">
                  <div class="document-list__box-date"><?php echo get_the_date('Y.m.d'); ?></div>
                </div>
                <h3 class="document-list__box-ttl"><?php the_title(); ?></h3>
                <h4 class="document-list__box-lead"><?php echo CFS()->get('lead'); ?></h4>
                <div class="btn btn--document document-list__btn">
                  <span>サービス資料をダウンロード</span>
                </div>
              </div>
            </a>
          <?php endwhile; ?>
        <?php endif; ?>

      </div>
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
    <!-- 
        <nav class="pagination">
            <div class="pagination__in">
                <a class="pagination__arrow pagination__arrow--left" href="<?php echo esc_url(home_url('/')); ?>"></a>

                <div class="pagination__list">
                    <a href="#">1</a>
                    <a href="#">2</a>
                    <span>3</span>
                    <a href="#">4</a>
                    <a href="#">5</a>
                </div>

                <a class="pagination__arrow pagination__arrow--right" href="<?php echo esc_url(home_url('/')); ?>"></a>
            </div>
        </nav> -->

  </section>

  <div class="breadcrumbs">
    <ul class="breadcrumbs__list">
      <li class="breadcrumbs__item">
        <a href="<?php echo esc_url(home_url('/')); ?>">トップ</a>
      </li>




      <li class="breadcrumbs__item">
        <span>サービス資料</span>
      </li>
    </ul>
  </div>

</main>

<?php get_footer(); ?>