<?php get_header(); ?>

<main>

  <?php get_template_part('template-parts/floating'); ?>

  <div class="news-list">
    <h1 class="news-list__ttl">お知らせ</h1>
    <div class="news-list__body">
      <ul class="news-list__list">

        <?php
          $paged = get_query_var('paged') ? get_query_var('paged') : 1;
          $args = array(
            'posts_per_page' => 10,
            'post_type' => 'news',
            'paged' => $paged,
            'order' => 'DESC',
            'post_status' => 'publish',
          );
          $the_query = new WP_Query($args);
          if ($the_query->have_posts()) :
          ?>
          <?php while ($the_query->have_posts()) : $the_query->the_post();
            $post_id = get_the_ID();
            $post_terms = get_the_terms($post_id, 'news_category');
          ?>

            <li class="news-list__item">
              <a href="<?php the_permalink(); ?>" class="news-list__box">
                <div class="news-list__box-date"><?php echo get_the_date('Y.m.d', $post_id); ?></div>
                <h3 class="news-list__box-ttl"><?php the_title(); ?></h3>
              </a>
            </li>

          <?php endwhile; ?>
        <?php endif; ?>
        
      </ul>

      <?php
      $GLOBALS['wp_query']->max_num_pages = $the_query->max_num_pages;
      the_posts_pagination(array(
        'mid_size' => 1,
        'prev_text' => '<span></span>',
        'next_text' => '<span></span>'
      ));

      wp_reset_postdata();
      ?>

    </div>
  </div>

  <div class="breadcrumbs">
    <ul class="breadcrumbs__list">
      <li class="breadcrumbs__item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">トップ</a></li>
      <li class="breadcrumbs__item"><span>お知らせ</span></li>
    </ul>
  </div>

</main>

<?php get_footer(); ?>