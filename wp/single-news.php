<?php get_header();
$title = get_the_title();
?>

<main>

    <?php get_template_part('template-parts/floating'); ?>

    <div class="news-article">
        <div class="news-article__date"><?php echo get_the_date(); ?></div>
        <h1 class="news-article__ttl"><?php the_title(); ?></h1>
        <div class="news-article__sns">
            <div class="news-article__sns-list">
                <a class="news-article__sns-box" href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo get_the_permalink(); ?>" target="_blank"><img src="<?php echo assets_path() ?>img/common/sns-icon01.svg" alt=""></a>
                <a class="news-article__sns-box" href="http://www.facebook.com/share.php?u=<?php echo get_the_permalink(); ?>" target="_blank"><img src="<?php echo assets_path() ?>img/common/sns-icon02.svg" alt=""></a>
                <a class="news-article__sns-box" href="https://twitter.com/share?url=<?php echo get_the_permalink(); ?>&text=<?php echo get_the_title(); ?>" target="_blank"><img src="<?php echo assets_path() ?>img/common/sns-icon03.svg" alt=""></a>
            </div>
        </div>
        <p class="news-article__lead"><?php echo CFS()->get('lead'); ?></p>
        <div class="news-article__body"><?php echo CFS()->get('comment'); ?></div>
    </div>

    <div class="breadcrumbs">
        <ul class="breadcrumbs__list">
            <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a></li>
            <li class="breadcrumbs__item"><a href="<?php echo esc_url(home_url('/')); ?>news/">お知らせ</a></li>
            <li class="breadcrumbs__item"><span><?php echo esc_html(strip_tags($title)) ?></span></li>
        </ul>
    </div>

</main>

<?php get_footer(); ?>