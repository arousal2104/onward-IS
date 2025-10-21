<?php get_header(); ?>

<main>

  <?php get_template_part('template-parts/floating'); ?>

  <section id="hero" class="hero">
    <div class="hero__block">
      <div class="hero__in">
        <div class="hero__video">
          <video class="pc-only" id="video" poster="<?php echo assets_path() ?>img/top/bg-hero-sp.png"
            webkit-playsinline playsinline muted autoplay loop>
            <source src="<?php echo assets_path() ?>video/video-hero3.mp4" type="video/mp4">
          </video>
          <img class="sp-only" src="<?php echo assets_path() ?>img/top/bg-hero-sp.png" alt="">
          <p class="hero__copy pc-only">私たちが織りなすのはオリジナルのストーリー。<br>お客様の課題に創造性や物語性を付与したソリューションを提供致します。</p>
        </div>
      </div>
    </div>

    <div class="hero__copy sp-only">
      <div class="hero__heading"><img src="<?php echo assets_path() ?>img/top/txt-video-copy-wrap.png" alt=""></div>
      <p>私たちが織りなすのは<br>オリジナルのストーリー。<br><br>お客様の課題に<br>創造性や物語性を付与した<br>ソリューションを提供致します。</p>
    </div>
  </section>



  <section id="solution" class="solution">
    <h2 class="ttl-secondary container solution__ttl">
      <div class="ttl-secondary__in">
        <em>BUSINESS SOLUTION</em>
        <span>お客様の抱える様々な課題を解決いたします</span>
      </div>
    </h2>
    <div class="flex jcA mb40">
      <div class="solution__block solution__block--sales-promotion">
        <div class="solution__img"><img src="<?php echo assets_path() ?>img/top/bg-solution-sales-promotion.png" alt=""></div>
        <div class="taC">
          <h3 class="ttl-tertiary">セールスプロモーション</h3>
        </div>
        <div class="solution__wrap">
          <ul class="solution__list">
            <li class="solution__item">自社の<span><b>売上・利益向上</b></span>の施策を探している</li>
            <li class="solution__item"><span><b>新規顧客開拓</b></span>をしたい</li>
            <li class="solution__item">商品・サービスの<span><b>認知度</b></span>を上げたい</li>
          </ul>
        </div>
        <div class="btn btn--small-orange ma"><a href="<?php echo esc_url(home_url('/')); ?>promotion/">詳しくはこちら</a></div>
      </div>
      <div class="solution__block solution__block--corporate-branding">
        <div class="solution__img"><img src="<?php echo assets_path() ?>img/top/bg-solution-corporate-branding.png" alt=""></div>
        <div class="taC">
          <h3 class="ttl-tertiary">コーポレートブランディング</h3>
        </div>
        <div class="solution__wrap">
          <ul class="solution__list">
            <li class="solution__item">自社の<span><b>企業価値</b></span>を上げたい</li>
            <li class="solution__item">顧客からの<span><b>信頼・信用度</b></span>を上げたい</li>
            <li class="solution__item">競合との<span><b>差別化</b></span>をしたい</li>
          </ul>
        </div>
        <div class="btn btn--small-orange ma"><a href="<?php echo esc_url(home_url('/')); ?>branding/">詳しくはこちら</a></div>
      </div>
    </div>

    <div class="flex jcA">
      <div class="solution__block solution__block--inner-branding">
        <div class="solution__img"><img src="<?php echo assets_path() ?>img/top/bg-solution-inner-branding.png" alt=""></div>
        <div class="taC">
          <h3 class="ttl-tertiary">インナーブランディング</h3>
        </div>
        <div class="solution__wrap">
          <ul class="solution__list">
            <li class="solution__item"><span><b>社員モチベーション</b></span>を向上させたい</li>
            <li class="solution__item"><span><b>インナーエンゲージメント</b></span>を向上させたい</li>
            <li class="solution__item">企業の<span><b>理念</b><i>や</i><b>カルチャー</b></span>を浸透させたい</li>
          </ul>
        </div>
        <div class="btn btn--small-orange ma"><a href="<?php echo esc_url(home_url('/')); ?>inner-branding/">詳しくはこちら</a></div>
      </div>
      <div class="solution__block solution__block--oem-odm">
        <div class="solution__img"><img src="<?php echo assets_path() ?>img/top/bg-solution-oem-odm.png" alt=""></div>
        <div class="taC">
          <h3 class="ttl-tertiary">OEM・ODM</h3>
        </div>
        <div class="solution__wrap">
          <ul class="solution__list">
            <li class="solution__item"><span><b>品質・デザイン性</b></span>の高い製品を作りたい</li>
            <li class="solution__item"><span><b>企画から製造まで</b></span>一気通貫で任せたい</li>
            <li class="solution__item"><span><b>企業価値・商品価値</b></span>が上がる製品を開発したい</li>
            <li class="solution__item"><span><b>創造性の高い販売商品</b></span>を作成したい</li>
          </ul>
        </div>
        <div class="btn btn--small-orange ma"><a href="<?php echo esc_url(home_url('/')); ?>oem-odm/">詳しくはこちら</a></div>
      </div>
    </div>

    <div class="solution__copy-block pc-only">
      <div class="solution__copy">お客様の抱える<br>様々な課題を<br>解決いたします</div>
    </div>
  </section>

  <section id="our-client" class="our-client">
    <h2 class="our-client__ttl">メーカー様をはじめ<br class="sp-only">多くの企業様に選ばれています</h2>
    <ul class="our-client__list">
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-ana.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-asahi.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-bridgestone.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-canon.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-srigroup.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-fancl.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-felissimo.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-fukoku-life.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-giants.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-jolly.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-menard.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-monogatari.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-nissay.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-sumitomolife.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-suntory.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-tokyo-yakult-swallows.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-tigers.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-toyokoinn.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-toyota.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-tullys.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-YAMAHAmusic.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-yokohama.png" alt=""></li>
      <!-- <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-asahi.png" alt=""></li> -->
      <!-- <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-recruit.png" alt=""></li>
      <li class="our-client__item"><img src="<?php echo assets_path() ?>img/top/logo-rakuten.png" alt=""></li> -->
    </ul>
    <div class="btn btn--more">
      <a href="<?php echo esc_url(home_url('/')); ?>case/">実績一覧をみる</a>
    </div>
  </section>

  <section id="service-document" class="service-document">
    <h2 class="container service-document__ttl">
      <em>DOCUMENT</em>
      <span>サービス資料</span>
    </h2>
    <div class="service-document__lead">お客様の課題に寄り添ったコンサルティングで<br>課題解決のためのソリューションを提案・企画します。</div>
    <h3 class="service-document__heading">
      オンワードコーポレートデザインが<br class="sp-only">できること、<br class="pc-only">事例などをまとめた<br class="sp-only">資料はこちら
    </h3>
    <div class="btn btn--document">
      <a href="https://smart.onward-cd.co.jp/catalog_i">サービス資料をダウンロード</a>
    </div>
  </section>

  <section id="reasons" class="reasons">
    <h2 class="ttl-secondary container reasons__ttl">
      <div class="ttl-secondary__in">
        <em>REASONS</em>
        <span>選ばれる理由</span>
      </div>
    </h2>
    <div class="reasons__lead">オンワードコーポレートデザインは、<br class="sp-only">高い提案・企画力と、製造まで一貫して<br>社内で行う細やかな体制で<br
        class="sp-only">多くの企業様に選ばれています。</div>

    <ul class="reasons__list">
      <li class="reasons__item">
        <div class="reasons__img"><img src="<?php echo assets_path() ?>img/top/img-reasons01.png" alt=""></div>
        <p class="reasons__txt">顧客に寄り添った<br>コンサルティング</p>
      </li>
      <li class="reasons__item">
        <div class="reasons__img"><img src="<?php echo assets_path() ?>img/top/img-reasons02.png" alt=""></div>
        <p class="reasons__txt">オンワードグループならではの<br>デザイン力を生かした商品企画</p>
      </li>
      <li class="reasons__item">
        <div class="reasons__img"><img src="<?php echo assets_path() ?>img/top/img-reasons03.png" alt=""></div>
        <p class="reasons__txt">企画～製造まで一気通貫で支援</p>
      </li>
      <li class="reasons__item">
        <div class="reasons__img"><img src="<?php echo assets_path() ?>img/top/img-reasons04.png" alt=""></div>
        <p class="reasons__txt">大手企業を中心とした強固な実績</p>
      </li>
    </ul>

    <div class="btn btn--more">
      <a href="<?php echo esc_url(home_url('/')); ?>reason/">詳しくはこちら</a>
    </div>
  </section>
  <?php
  $paged = get_query_var('paged') ? get_query_var('paged') : 1;
  $args = array(
    'posts_per_page' => -1,
    'post_type' => 'case',
    'paged' => $paged,
    'order' => 'DESC',
    'orderby' => 'post_date',
    'post_status' => 'publish',
    // 'post__not_in' => $exclude_ids,
  );
  $grid_query = new WP_Query($args);
  if ($grid_query->have_posts()):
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
          <?php while ($grid_query->have_posts()):
            $grid_query->the_post();
            $post_id = get_the_ID();
            $post_terms = get_the_terms($post_id, 'case_category');
            $company_name = get_post_meta($post_id, "company_name", true);
          ?>
            <li class="works-cases__item">
              <a href="<?php the_permalink(); ?>">
                <div class="works-cases__thumb"><?php the_post_thumbnail(); ?></div>
                <?php if ($post_terms): ?>
                  <?php foreach ($post_terms as $post_term): ?>
                    <span class="works-cases__category"><?php echo esc_html($post_term->name); ?></span>
                  <?php endforeach; ?>
                <?php endif; ?>
                <h3 class="works-cases__heading"><?php the_title(); ?></h3>
                <?php if (!empty($company_name)): ?>
                  <span class="works-cases__day"><?php echo $company_name; ?></span>
                <?php endif; ?>
              </a>
            </li>
          <?php endwhile; ?>

        </ul>
      </div>

      <div class="btn btn--to-works-cases container"><a href="<?php echo esc_url(home_url('/')); ?>case/">実績・事例一覧を見る</a>
      </div>
    </section>
  <?php endif; ?>
  <section id="company" class="company">
    <div class="flex">
      <div class="company__block">
        <h2 class="ttl-secondary ttl-secondary--al container company__ttl">
          <div class="ttl-secondary__in ttl-secondary__in--al">
            <em>COMPANY</em>
            <span>会社情報</span>
          </div>
        </h2>
        <p class="company__txt">
          株式会社オンワードコーポレートデザインは、生活文化企業であるオンワードグループの中でBtoBビジネスを主に展開しており、法人様向けにアパレルをベースとしたブランディングやプロモーションの課題を解決するソリューション型のご提案を行っています。<br>
          <br>
          人と人とのつながりを大切にし、お客様のニーズを受けとめてカスタマイズした商品やサービスの提供を目指しています。
        </p>
        <div class="btn btn--more">
          <a href="<?php echo esc_url(home_url('/')); ?>company/">詳しくはこちら</a>
        </div>
      </div>
      <div class="company__img">
        <img src="<?php echo assets_path() ?>img/top/img-company.png" alt="">
      </div>
    </div>
  </section>
  <?php
  $paged = get_query_var('paged') ? get_query_var('paged') : 1;
  $args = array(
    'posts_per_page' => 1,
    'post_type' => 'whitepaper',
    'paged' => $paged,
    'order' => 'DESC',
    'post_status' => 'publish',
  );
  $the_query = new WP_Query($args);
  if ($the_query->have_posts()):
  ?>
    <section id="document" class="document">
      <h2 class="container document__ttl">
        <em>DOCUMENT</em>
        <span>お役立ち情報</span>
      </h2>
      <?php while ($the_query->have_posts()) : $the_query->the_post();
        $post_id = get_the_ID();
        $post_terms = get_the_terms($post_id, 'column_category');
        $lead = get_post_meta($post_id, "lead", true);
        $url = get_post_meta($post_id, "url", true);
      ?>
        <a href="<?php echo $url; ?>" class="document__img">
          <?php the_post_thumbnail(); ?>
        </a>
        <h3 class="document__heading">
          <?php the_title(); ?>
        </h3>
        <div class="document__lead"><?php echo $lead; ?></div>


        <div class="btn btn--document">
          <a href="<?php echo $url; ?>">お役立ち資料をダウンロード</a>
        </div>
      <?php endwhile; ?>
      <div class="container">
        <div class="btn btn--to-document-list">
          <a href="<?php echo esc_url(home_url('/')); ?>whitepaper/">お役立ち資料一覧を見る</a>
        </div>
      </div>

    </section>
  <?php endif; ?>
  <?php
  $paged = get_query_var('paged') ? get_query_var('paged') : 1;
  $args = array(
    'posts_per_page' => 10,
    'post_type' => 'column',
    'paged' => $paged,
    'order' => 'DESC',
    'post_status' => 'publish',
  );
  $the_query = new WP_Query($args);
  if ($the_query->have_posts()):
  ?>
    <section id="column" class="column">
      <div class="column__in">
        <h2 class="ttl-secondary ttl-secondary--al column__ttl">
          <div class="ttl-secondary__in ttl-secondary__in--al">
            <em>COLUMN</em>
            <span>お役立ちコラム</span>
          </div>
        </h2>
      </div>
      <div class="column__block flex slick__block">
        <ul class="column__list" id="js-slick-slide-column">
          <?php while ($the_query->have_posts()):
            $the_query->the_post();
            $post_id = get_the_ID();
            $post_terms = get_the_terms($post_id, 'column_category');
          ?>
            <li class="column__item">
              <a href="<?php the_permalink(); ?>">
                <div class="column__thumb"><?php the_post_thumbnail(); ?></div>
                <?php if ($post_terms): ?>
                  <?php foreach ($post_terms as $post_term): ?>
                    <span class="column__category"><?php echo esc_html($post_term->name); ?></span>
                  <?php endforeach; ?>
                <?php endif; ?>
                <h3 class="column__heading"><?php the_title(); ?></h3>
                <span class="column__day"><?php echo get_the_date('Y.m.d'); ?></span>
              </a>
            </li>
          <?php endwhile; ?>
        </ul>
      </div>
      <div class="btn btn--to-column container"><a href="<?php echo esc_url(home_url('/')); ?>column/">お役立ちコラム一覧を見る</a>
      </div>
    </section>
  <?php endif; ?>
  <?php
  $paged = get_query_var('paged') ? get_query_var('paged') : 1;
  $args = array(
    'posts_per_page' => 4,
    'post_type' => 'news',
    'paged' => $paged,
    'order' => 'DESC',
    'post_status' => 'publish',
  );
  $the_query = new WP_Query($args);
  if ($the_query->have_posts()):
  ?>
    <section id="news" class="news">
      <div class="news__in">
        <h2 class="ttl-secondary ttl-secondary--al container news__ttl">
          <div class="ttl-secondary__in ttl-secondary__in--al">
            <em>NEWS</em>
            <span>お知らせ</span>
          </div>
        </h2>
        <ul class="news__list">
          <?php while ($the_query->have_posts()):
            $the_query->the_post();
            $post_id = get_the_ID();
            $post_terms = get_the_terms($post_id, 'news_category');
            $lead = get_post_meta($post_id, "lead", true);
            $url = get_post_meta($post_id, "link", true);
            $link_type = CFS()->get('link_type');
            $title = get_the_title($post_id);
          ?>
            <li class="news__item">
              <?php if (empty($url)): ?>
                <a href="<?php the_permalink(); ?>">
                <?php else: ?>
                  <?php if (!empty($link_type)): ?>
                    <a href="<?php echo $url; ?>" target="_blank">
                    <?php else: ?>
                      <a href="<?php echo $url; ?>">
                      <?php endif; ?>
                    <?php endif; ?>
                    <span class="news__day"><?php echo get_the_date('Y.m.d'); ?></span>
                    <?php if ($post_terms): ?>
                      <?php foreach ($post_terms as $post_term): ?>
                        <span class="news__category"><?php echo esc_html($post_term->name); ?></span>
                      <?php endforeach; ?>
                    <?php endif; ?>
                    <h3 class="news__heading"><?php echo wp_kses_post($title); ?></h3>
                      </a>
            </li>
          <?php endwhile; ?>
        </ul>
        <div class="news__btn">
          <div class="btn btn--to-news-list">
            <a href="<?php echo esc_url(home_url('/')); ?>news/">お知らせ一覧を見る</a>
          </div>
        </div>
      </div>
    </section>
  <?php endif; ?>
  <?php get_template_part('template-parts/inquiry'); ?>

</main>

<?php get_footer(); ?>