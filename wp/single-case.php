<?php
$at_id = $post->ID;
$taxonomys = get_the_terms($at_id, "case_category");
$company_name = get_post_meta($at_id, "company_name", true);
$industries = get_post_meta($at_id, "industries", true);
$service_content = get_post_meta($at_id, "service_content", true);
$lead_title = get_post_meta($at_id, "lead_title", true);
$lead_sentence = get_post_meta($at_id, "lead_sentence", true);
$main_images = CFS()->get('main_image');
$page_title = get_the_title();
$catalog_arr = CFS()->get('catalog');
?>
<?php get_header(); ?>

<main>
    <div class="two-col">
        <article class="two-col__main article">
            <?php if ($taxonomys) : ?>
                <?php foreach ($taxonomys as $taxonomy) : ?>
                    <div class="article__category"><?php echo esc_html($taxonomy->name); ?></div>
                <?php endforeach; ?>
            <?php endif; ?>
            <h1 class="article__ttl"><?php the_title(); ?></h1>
            <ul class="slide-items article__img">
                <li><?php the_post_thumbnail(); ?></li>
                <?php if (!empty($main_images)) : ?>
                    <?php foreach ($main_images as $main_image) : ?>
                        <li><img src="<?php echo $main_image['image']; ?>" alt="<?php echo strip_tags($page_title); ?>"></li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
            <?php if (!empty($company_name) or !empty($industries) or !empty($service_content)) : ?>
                <div class="article__info">
                    <?php if (!empty($company_name)) : ?>
                        <p><?php echo $company_name; ?></p>
                    <?php endif; ?>
                    <?php if (!empty($industries)) : ?>
                        <p>業種：<?php echo $industries; ?></p>
                    <?php endif; ?>
                    <?php if (!empty($service_content)) : ?>
                        <p>サービス提供内容：<?php echo $service_content; ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="article__body">
                <?php if (!empty($lead_title)) : ?>
                    <h1 style="text-align: center;"><?php echo $lead_title; ?></h1>
                <?php endif; ?>
                <?php if (!empty($lead_sentence)) : ?>
                    <?php echo $lead_sentence; ?>
                <?php endif; ?>
                <?php
                $paragraph_arr = CFS()->get('paragraph');
                $i = 0;
                ?>
                <?php if (!empty($paragraph_arr)) : ?>
                    <div class="article-toc">
                        <h2>目次</h2>
                        <ul>
                            <?php foreach ($paragraph_arr as $paragraph) : ?>
                                <li>
                                    <a href="#toc<?php echo $i ?>"><?php echo esc_html(strip_tags($paragraph['title'])) ?></a>
                                    <?php if ($paragraph['caption']) : ?>
                                        <ul>
                                            <?php foreach ((array)$paragraph['caption'] as $caption) :
                                                $i2++;
                                                if (!empty($caption['caption_title'])) :
                                            ?>
                                                    <li><a href="#toc<?php echo $i ?>-<?php echo $i2 ?>"><?php echo esc_html(strip_tags($caption['caption_title'])) ?></a></li>
                                            <?php endif;
                                            endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>

                        </ul>
                    </div>
                <?php endif; ?>

                <?php
                $i = 0;
                if ($paragraph_arr) : foreach ($paragraph_arr as $paragraph) :
                        $i++;
                        $i2 = 0;
                ?>
                        <h2 id="toc<?php echo $i; ?>"><?php echo $paragraph['title'] ?></h2>
                        <div class="single__txt"><?php echo $paragraph['comment'] ?></div>
                        <?php foreach ((array)$paragraph['caption'] as $caption) :
                            $i2++;
                        ?>
                            <h3 id="toc<?php echo $i; ?>-<?php echo $i2 ?>" class="single__h3"><?php echo $caption['caption_title'] ?></h3>
                            <div class="single__txt"><?php echo $caption['caption_comment'] ?></div>
                        <?php endforeach ?>
                <?php endforeach;
                endif; ?>

            </div>

            <?php if (!empty($catalog_arr)) : ?>
                <?php foreach ($catalog_arr as $val) :
                    $img_tag = "";
                    if (empty($img_tag)) {
                    $size = 'full';
                    $thumb_id = get_post_thumbnail_id($val);
                    $thumb_img = wp_get_attachment_image_src($thumb_id, $size);
                    $img_tag = $thumb_img[0];
                    // $img_tag = get_the_post_thumbnail($val, 'thumbnail');
                    }
                ?>
                    <!-- 記事詳細下部サービス資料 -->
                    <div class="column-article-board">
                      <h3 class="column-article-board__ttl">サービス資料</h3>
                      <div class="column-article-board__body">
                          <div class="column-article-board__document">
                              <figure class="column-article-board__document-img"><img src="<?php echo $img_tag; ?>" alt="<?php echo wp_kses_post(get_the_title($val)); ?>"></figure>
                              <summary class="column-article-board__document-text">
                                  <div class="column-article-board__document-ttl"><?php echo wp_kses_post(get_the_title($val)); ?></div>
                                  <div class="column-article-board__document-lead"><?php echo wp_kses_post(get_post_meta($val, "lead", true)); ?></div>
                              </summary>
                          </div>
                          <a href="<?php echo wp_kses_post(get_post_meta($val, "url", true)); ?>" class="column-article-board__document-btn btn01"><span>資料をダウンロード</span></a>
                      </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <div class="btn btn--more">
                <a href="<?php echo esc_url(home_url('/')); ?>case/">実績一覧に戻る</a>
            </div>
            
        </article>

        <?php get_sidebar('case'); ?>


    </div>

    <div class="breadcrumbs">
        <ul class="breadcrumbs__list">
            <li class="breadcrumbs__item">
                <a href="<?php echo esc_url(home_url('/')); ?>">トップ</a>
            </li>


            <li class="breadcrumbs__item">
                <a href="<?php echo esc_url(home_url('/')); ?>case/">実績・事例紹介</a>
            </li>



            <li class="breadcrumbs__item">
                <span> <?php echo strip_tags($page_title); ?></span>
            </li>
        </ul>
    </div>


    <?php get_template_part('template-parts/inquiry'); ?>

</main>

<?php get_footer(); ?>