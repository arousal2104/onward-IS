<?php
$taxonomy_slug = "column_category";
$categories = get_the_terms($post->ID, $taxonomy_slug);
$p_id = $post->ID;
$whitepaper_arr = CFS()->get('whitepaper');
$catalog_arr = CFS()->get('catalog');
?>
<?php get_header(); ?>

<main>

    <?php get_template_part('template-parts/floating'); ?>

    <div class="two-col">
        <article class="two-col__main column-article">
            <?php if ($categories) : ?>
                <?php foreach ($categories as $category) : ?>
                    <div class="column-article__category"><?php echo esc_html($category->name); ?></div>
                <?php endforeach; ?>
            <?php endif; ?>

            <h1 class="column-article__ttl"><?php the_title(); ?></h1>

            <?php get_template_part('template-parts/sns'); ?>

            <p class="column-article__lead"><?php echo CFS()->get('lead'); ?></p>

            <div class="column-article__body">

              <div class="column-article-toc">
                <h2>目次</h2>
                <ul>
                  <?php
                  $paragraph_arr = CFS()->get('paragraph');
                  $i = 0;
                  ?>
                  <?php if ($paragraph_arr) : foreach ($paragraph_arr as $paragraph) :
                    $i++;
                    $i2 = 0;
                  ?>
                    <li>
                      <a href="#toc<?php echo $i ?>"><?php echo esc_html(strip_tags($paragraph['title'])) ?></a>
                      <?php if (isset($paragraph['caption']) && is_array($paragraph['caption'])) : ?>
                        <ul>
                          <?php foreach ((array)$paragraph['caption'] as $caption) :
                            $i2++;
                            if (isset($caption['caption_title']) && !empty($caption['caption_title'])) :
                            ?>
                              <li><a href="#toc<?php echo $i ?>-<?php echo $i2 ?>"><?php echo esc_html(strip_tags($caption['caption_title'])) ?></a></li>
                          <?php endif;
                          endforeach; ?>
                        </ul>
                      <?php endif; ?>
                    </li>
                  <?php endforeach;
                  endif; ?>
                </ul>
              </div>

              <?php
              $i = 0;
              if (!empty($paragraph_arr)) :
                  foreach ($paragraph_arr as $paragraph) :
                      $i++;
                      $i2 = 0;
              ?>
                      <?php if (!empty($paragraph['title'])) : ?>
                          <h2 id="toc<?php echo $i; ?>"><?php echo $paragraph['title']; ?></h2>
                      <?php endif; ?>

                      <?php if (!empty($paragraph['comment'])) : ?>
                          <div class="single__txt"><?php echo $paragraph['comment']; ?></div>
                      <?php endif; ?>

                      <?php if (!empty($paragraph['caption']) && is_array($paragraph['caption'])) :
                          foreach ($paragraph['caption'] as $caption) :
                              $i2++;
                      ?>
                              <?php if (!empty($caption['caption_title'])) : ?>
                                  <h3 id="toc<?php echo $i; ?>-<?php echo $i2 ?>" class="single__h3"><?php echo $caption['caption_title']; ?></h3>
                              <?php endif; ?>

                              <?php if (!empty($caption['caption_comment'])) : ?>
                                  <div class="single__txt"><?php echo $caption['caption_comment']; ?></div>
                              <?php endif; ?>

                      <?php
                          endforeach;
                      endif;
                      ?>
              <?php
                  endforeach;
              endif;
              ?>

              <?php
              if (!empty(CFS()->get('whitepaper'))) :
              ?>
                <?php foreach (CFS()->get('whitepaper') as $val) : ?>
                  <?php
                  $post_type = get_post_type($val);
                  $title = ($post_type === 'catalog') ? 'サービス資料' : (($post_type === 'whitepaper') ? 'お役立ち資料' : '');
                  ?>
                  <div class="column-article-board">
                    <h4 class="column-article-board__ttl"><?php echo esc_html($title); ?></h4>
                    <div class="column-article-board__body">
                      <div class="column-article-board__document">
                        <div class="column-article-board__document-img"><?php echo get_the_post_thumbnail($val, 'medium'); ?></div>
                        <div class="column-article-board__document-text">
                          <h5 class="column-article-board__document-ttl"><?php echo get_post($val)->post_title; ?></h5>
                          <div class="column-article-board__document-lead"><?php echo wp_kses_post(get_post_meta($val, "lead", true)); ?></div>
                        </div>
                      </div>
                      <a href="<?php echo wp_kses_post(get_post_meta($val, "url", true)); ?>" class="column-article-board__document-btn btn01">資料をダウンロード</a>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>



              <?php
              $paged = get_query_var('paged') ? get_query_var('paged') : 1;
              $relation = CFS()->get('relation');
              if (!empty($relation)) :
                  $args = array(
                      'posts_per_page'   => 3,
                      'post_type'    => 'column',
                      'post__not_in' => array(get_the_ID()),
                      'post__in' => $relation,
                      'post_status' => 'publish',
                      'paged' => $paged,
                      'order'          => 'DESC',
                  );
                  $the_query = new WP_Query($args);
                  if ($the_query->have_posts()) :
              ?>

                      <div class="column-article-board">
                          <h4 class="column-article-board__ttl">関連コラム</h4>
                          <div class="column-article-board__body">
                              <?php
                              while ($the_query->have_posts()) : $the_query->the_post();
                              ?>
                                  <a href="<?php the_permalink(); ?>" class="column-article-board__column">
                                      <div class="column-article-board__column-img"><?php the_post_thumbnail(); ?></div>
                                      <div class="column-article-board__column-text">
                                          <h5 class="column-article-board__column-ttl"><?php the_title(); ?></h5>
                                      </div>
                                  </a>
                              <?php endwhile; ?>
                          </div>
                      </div>

                  <?php endif; ?>
              <?php endif; ?>
            </div>
        </article>

        <?php get_sidebar(); ?>

    </div>

    <div class="breadcrumbs">
        <ul class="breadcrumbs__list">
            <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a></li>
            <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>column/">お役立ちコラム</a></li>
            <li class="breadcrumbs__item"><span><?php the_title(); ?></span></li>
        </ul>
    </div>

</main>

<?php get_footer(); ?>