<?php get_header(); ?>
<main>
    <?php get_template_part('template-parts/floating'); ?>

    <section class="column-categor_y two-col">
        <div class="two-col__main column-list__body">
            <h1 class="column-search__ttl"><span><?php esc_html(single_cat_title()); ?></span>に関する実績・事例紹介</h1>
            <div class="column-search__lead"><span><?php esc_html(single_cat_title()); ?></span>に関する実績・事例をお届けしています。</div>
            <div class="column-list__list">
                <?php
                $paged = get_query_var('paged') ? get_query_var('paged') : 1;
                $term = wp_get_object_terms($post->ID, 'case_category');
                $queried_object = get_queried_object();
                $term_id = esc_html($queried_object->term_id);
                $args = array(
                    'posts_per_page' => 10,
                    'post_type' => 'case',
                    // 'term' => $term[0]->slug,
                    'paged' => $paged,
                    // 'order' => 'DESC',
                    'post_status' => 'publish',
                    'tax_query'  => array(
                        'relation'  => 'AND',
                        array(
                            'taxonomy' => 'case_category',
                            'field' => 'term_id',
                            'terms' => array($term_id),
                            'operator' => 'IN',
                        ),
                    ),
                );
                $the_query = new WP_Query($args);
                if ($the_query->have_posts()) :
                ?>
                    <?php while ($the_query->have_posts()) : $the_query->the_post();
                        $post_id = get_the_ID();
                        $post_terms = get_the_terms($post_id, 'case_category');
                    ?>
                        <a href="<?php the_permalink(); ?>" class="column-list__box">
                            <div class="column-list__box-img"><?php the_post_thumbnail(); ?></div>
                            <div class="column-list__box-text">
                                <div class="column-list__box-info">
                                    <div class="column-list__box-date"><?php echo esc_html(get_the_date('Y.m.d', $post_id)); ?></div>
                                    <div class="column-list__box-category">
                                        <?php if ($post_terms) : ?>
                                            <?php foreach ($post_terms as $post_term) : ?>
                                                <span><?php echo esc_html($post_term->name); ?></span>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <h3 class="column-list__box-ttl"><?php the_title(); ?></h3>
                                <div class="column-list__box-lead"><?php echo strip_tags(CFS()->get('lead_sentence')); ?></div>
                            </div>
                        </a> <!-- ここで<a>タグを閉じる -->
                    <?php endwhile; ?>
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

        </div>

        <?php get_sidebar('case'); ?>

    </section> <!-- ここで<section>タグを閉じる -->

    <div class="breadcrumbs">
        <ul class="breadcrumbs__list">
            <li class="breadcrumbs__item">
                <span>トップ</span>
            </li>

            <li class="breadcrumbs__item">
                <a href="<?php echo esc_url(home_url('/')); ?>case/"> 実績・事例紹介</a>
            </li>

            <li class="breadcrumbs__item">
                <span><?php esc_html(single_cat_title()); ?></span>に関する実績・事例紹介
            </li>
        </ul>
    </div>

</main>
<?php get_footer(); ?>