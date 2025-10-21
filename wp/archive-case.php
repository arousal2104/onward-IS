<?php
$args = array(
    'taxonomy' => 'case_category',
);
$taxonomys = get_categories($args);
?>
<?php get_header(); ?>

<main>

    <?php get_template_part('template-parts/floating'); ?>

    <seciton id="hero" class="in-hero in-hero--works">
        <div class="in-hero__in in-hero__in--works-cases">
            <h1 class="in-hero__ttl">WORKS/CASES</h1>
            <div class="in-hero__ruby">実績・事例紹介</div>
            <div class="in-hero__desc">高いデザイン性と費用対効果で多くのお客様に選ばれています。</div>
        </div>
    </seciton>

    <section class="works-cases-search">
        <div class="works-cases-search__in">
            <h2 class="works-cases-search__ttl">サービスから探す</h2>
            <?php if (!empty($taxonomys)) : ?>
                <div class="flex works-cases-search__category-list">
                    <?php foreach ((array)$taxonomys as $taxonomy) : ?>
                        <a class="works-cases-search__category" href="<?php echo get_category_link($taxonomy->term_id); ?>"><?php echo $taxonomy->name; ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php
            $paged = get_query_var('paged') ? get_query_var('paged') : 1;
            $args = array(
                'posts_per_page' => 12,
                'post_type' => 'case',
                'paged' => $paged,
                // 'order' => 'DESC',
                // 'orderby' => 'post_date',
                'post_status' => 'publish',
                // 'post__not_in' => $exclude_ids,
            );
            $grid_query = new WP_Query($args);
            if ($grid_query->have_posts()) :
            ?>
                <div class="works-cases-search__box-list">
                    <?php while ($grid_query->have_posts()) : $grid_query->the_post();
                        $post_id = get_the_ID();
                        $post_terms = get_the_terms($post_id, 'case_category');
                        $company_name = get_post_meta($post_id, "company_name", true);
                    ?>
                        <a href="<?php the_permalink(); ?>" class="works-cases-search__box">
                            <?php the_post_thumbnail(); ?>
                            <?php if ($post_terms) : ?>
                                <?php foreach ($post_terms as $post_term) : ?>
                                    <div class="works-cases-search__box-category"><?php echo esc_html($post_term->name); ?></div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <h3 class="works-cases-search__box-ttl"><?php the_title(); ?></h3>
                            <?php if (!empty($company_name)) : ?>
                                <div class="works-cases-search__box-name"><?php echo $company_name; ?></div>
                            <?php endif; ?>
                        </a>
                    <?php endwhile; ?>


                </div>
            <?php endif; ?>

            <?php
            $GLOBALS['wp_query']->max_num_pages = $grid_query->max_num_pages;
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

        </div>
    </section>

    <div class="breadcrumbs">
        <ul class="breadcrumbs__list">
            <li class="breadcrumbs__item">
                <a href="<?php echo esc_url(home_url('/')); ?>">トップ</a>
            </li>
            <li class="breadcrumbs__item">
                <span> 実績・事例紹介</span>
            </li>
        </ul>
    </div>



    <?php get_template_part('template-parts/inquiry'); ?>

</main>

<?php get_footer(); ?>