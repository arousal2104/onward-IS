<?php
$sidebnr = CFS()->get('sidebnr');
?>

<aside class="two-col__sidebar cases-sidebar">

  <?php
  $args = array(
    'taxonomy' => 'case_category',
  );
  $categories = get_categories($args);
  if (!empty($categories)) :
  ?>
    <div class="sidebar-category">
      <h2 class="sidebar-category__ttl">カテゴリで探す</h2>
      <ul class="sidebar-category__list">
        <?php foreach ((array)$categories as $category) : ?>
          <li class="sidebar-category__item"><a href="<?php echo get_category_link($category->term_id); ?>"><?php echo $category->name; ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="sidebar-contact">
    <div class="sidebar-contact__desc">導入前のご質問・ご相談はお気軽に</div>
    <a class="btn btn--document-min sidebar-contact__btn" href="https://smart.onward-cd.co.jp/contact_i">お問合せ・ご相談</a>
  </div>

  <div class="sticky">

    <a class="sidebar-bn" href="https://smart.onward-cd.co.jp/catalog_i?_bdsid=1~g7Ev.o-EvTQ+.1729078782892.1729081199&_bd_prev_page=https%3A%2F%2Fsolution.onward-cd.co.jp%2F&_bdrpf=1">
      <img class="sidebar-bn__img" src="<?php echo assets_path() ?>img/common/bnr-catalog.png" alt="">
    </a>

    <?php if (!empty($sidebnr)) : ?>
      <?php foreach ($sidebnr as $sidebnr_val) :
        $sidebnr_url = get_post_meta($sidebnr_val, "sidebnr_url", true);
        $thumb_img = get_post_meta($sidebnr_val, "sidebnr_img", false);
        $size = 'full';
        $sidebnr_img = wp_get_attachment_image_url($thumb_img[0], $size);
      ?>
        <a class="sidebar-bn" href="<?php echo esc_url($sidebnr_url); ?>">
          <img class="sidebar-bn__img" src="<?php echo esc_url($sidebnr_img); ?>" alt="">
        </a>
      <?php endforeach; ?>
    <?php endif; ?>

  </div>

</aside>