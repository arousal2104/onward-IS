  <?php
  $paged = get_query_var('paged') ? get_query_var('paged') : 1;
  $args = array(
    'posts_per_page' => -1,
    'post_type' => 'case',
    'paged' => $paged,
    // 'order' => 'DESC',
    // 'orderby' => 'post_date',
    'post_status' => 'publish',
    'post__not_in' => $exclude_ids,
  );
  $grid_query = new WP_Query($args);
  if ($grid_query->have_posts()) :
  ?>
    <section id="works-cases" class="works-cases">
      <div class="works-cases__in">
        <h2 class="ttl-secondary ttl-secondary--al works-cases__ttl">
          <div class="ttl-secondary__in ttl-secondary__in--al">
            <em>WORKS / CASES</em>
            <span>実績・事例</span>
          </div>
        </h2>
        <div class="works-cases__lead">高いデザイン性と費用対効果で多くのお客様に選ばれています。</div>
      </div>
      <div class="works-cases__block flex slick__block">
        <ul class="works-cases__list" id="js-slick-slide-works">
          <?php while ($grid_query->have_posts()) : $grid_query->the_post();
            $post_id = get_the_ID();
            $post_terms = get_the_terms($post_id, 'case_category');
            $company_name = get_post_meta($post_id, "company_name", true);
          ?>
            <li class="works-cases__item">
              <a href="<?php the_permalink(); ?>">
                <div class="works-cases__thumb"><?php the_post_thumbnail(); ?></div>
                <?php if ($post_terms) : ?>
                  <?php foreach ($post_terms as $post_term) : ?>
                    <span class="works-cases__category"><?php echo esc_html($post_term->name); ?></span>
                  <?php endforeach; ?>
                <?php endif; ?>
                <h3 class="works-cases__heading"><?php the_title(); ?></h3>
                <?php if (!empty($company_name)) : ?>
                  <span class="works-cases__day"><?php echo $company_name; ?></span>
                <?php endif; ?>
              </a>
            </li>
          <?php endwhile; ?>

        </ul>
      </div>

      <div class="btn btn--to-works-cases container"><a href="<?php echo esc_url(home_url('/')); ?>case/">実績・事例一覧を見る</a></div>
    </section>
  <?php endif; ?>