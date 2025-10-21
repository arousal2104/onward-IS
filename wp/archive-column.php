<?php get_header(); ?>

<main>

    <?php get_template_part('template-parts/floating'); ?>

    <seciton id="hero" class="in-hero in-hero--column">
        <div class="in-hero__in in-hero__in--column">
            <h1 class="in-hero__ttl">COLUMN</h1>
            <div class="in-hero__ruby">お役立ちコラム</div>
            <div class="in-hero__desc">セールスプロモーション、コーポレートブランディング、インナーブランディング、OEM・ODMに関連する<br>お役立ち情報をお届けするコラムです。</div>
        </div>
    </seciton>

    <seciton class="column-list two-col">
        <div class="two-col__main column-list__body">
            <div class="column-list__list">

                <?php
                $paged = get_query_var('paged') ? get_query_var('paged') : 1;
                $args = array(
                    'posts_per_page' => 12,
                    'post_type' => 'column',
                    'paged' => $paged,
                    'order' => 'DESC',
                    'orderby' => 'post_date',
                    'post_status' => 'publish',
                );
                $grid_query = new WP_Query($args);
                if ($grid_query->have_posts()) :
                ?>

                    <?php while ($grid_query->have_posts()) : $grid_query->the_post();
                        $post_id = get_the_ID();
                        $post_terms = get_the_terms($post_id, 'column_category');
                    ?>

                        <a href="<?php the_permalink(); ?>" class="column-list__box">
                            <div class="column-list__box-img"><?php the_post_thumbnail(); ?></div>
                            <div class="column-list__box-text">
                                <div class="column-list__box-info">
                                    <div class="column-list__box-date"><?php echo get_the_date('Y.m.d', $post_id); ?></div>
                                    <div class="column-list__box-category">
                                        <?php if ($post_terms) : ?>
                                            <?php foreach ($post_terms as $post_term) : ?>
                                                <span><?php echo esc_html($post_term->name); ?></span>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <h3 class="column-list__box-ttl"><?php the_title(); ?></h3>
                                <div class="column-list__box-lead"><?php echo CFS()->get('lead'); ?></div>
                            </div>
                        </a>

                    <?php endwhile; ?>
                <?php endif; ?>

            </div>

            <?php
            $GLOBALS['wp_query']->max_num_pages = $grid_query->max_num_pages;
            the_posts_pagination(array(
                'mid_size' => 1,
                'prev_text' => '<span></span>',
                'next_text' => '<span></span>'
            ));
            wp_reset_postdata();
            ?>

        </div>

        <?php get_sidebar('column'); ?>

    </seciton>

    <div class="breadcrumbs">
        <ul class="breadcrumbs__list">
            <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a></li>
            <li class="breadcrumbs__item"><span>お役立ちコラム</span></li>
        </ul>
    </div>

</main>

<?php get_footer(); ?>