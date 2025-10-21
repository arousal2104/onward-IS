<?php get_header(); ?>

<main>

    <?php get_template_part('template-parts/floating'); ?>

    <seciton id="hero" class="in-hero">
        <div class="in-hero__in in-hero__in--reason">
            <h1 class="in-hero__ttl">REASON</h1>
            <div class="in-hero__ruby">選ばれる理由</div>
            <div class="in-hero__desc">高い提案・企画力と、製造まで一貫して社内で行う細やかな体制で多くの企業様に選ばれています。</div>
        </div>
    </seciton>

    <section class="reason-list">
        <div class="reason-list__in">
            <div class="reason-list__line">
                <div class="reason-list__cont">
                    <div class="reason-list__ttl-wrap">
                        <div class="reason-list__num">01</div>
                        <h2 class="reason-list__ttl">顧客の課題に寄り添ったコンサルティング</h2>
                    </div>
                    <div class="reason-list__desc">お客様の課題に寄り添ったコンサルティングで潜在的なニーズを発掘し、課題解決のためのソリューションを企画・提案します。</div>
                </div>

                <div class="reason-list__img-wrap">
                    <img class="reason-list__img" src="<?php echo assets_path() ?>img/reason/img_01.png" alt="">
                </div>
            </div>

            <div class="flex reason-list__line reason-list__line--reverse">
                <div class="reason-list__cont">
                    <div class="reason-list__ttl-wrap">
                        <div class="reason-list__num">02</div>
                        <h2 class="reason-list__ttl">
                            オンワードグループならではの<br class="pc-only">
                            デザイン力を活かした商品企画
                        </h2>
                    </div>
                    <div class="reason-list__desc">社内にデザイナーが在籍している総合アパレル企業だからこそ、高いデザイン力を活かした商品企画がご提案可能です。</div>
                </div>

                <div class="reason-list__img-wrap">
                    <img class="reason-list__img" src="<?php echo assets_path() ?>img/reason/img_02.png" alt="">
                </div>
            </div>

            <div class="flex reason-list__line">
                <div class="reason-list__cont">
                    <div class="reason-list__ttl-wrap">
                        <div class="reason-list__num">03</div>
                        <h2 class="reason-list__ttl">企画～製造まで一気通貫で支援</h2>
                    </div>
                    <div class="reason-list__desc">企画、素材の開発、デザイン、納品まですべて一気通貫体制で行うため、それぞれが密に連携しお客さまの本当に求めていることをスムーズに、確実に実現します。</div>
                </div>

                <div class="reason-list__img-wrap">
                    <img class="reason-list__img" src="<?php echo assets_path() ?>img/reason/img_03.png" alt="">
                </div>
            </div>

            <div class="flex reason-list__line reason-list__line--reverse">
                <div class="reason-list__cont">
                    <div class="reason-list__ttl-wrap">
                        <div class="reason-list__num">04</div>
                        <h2 class="reason-list__ttl">
                            大企業を中心とした強固な実績
                        </h2>
                    </div>
                    <div class="reason-list__desc">メーカー様をはじめ、多くの大手企業様のセールスプロモーション、コーポレートブランディング、インナーブランディング、OEM・ODMをご支援してきた確かなノウハウと実績があります。</div>
                </div>

                <div class="reason-list__img-wrap">
                    <img class="reason-list__img" src="<?php echo assets_path() ?>img/reason/img_04.png" alt="">
                </div>
            </div>
        </div>
    </section>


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


    <?php get_template_part('template-parts/case'); ?>

    <div class="breadcrumbs">
        <ul class="breadcrumbs__list">
            <li class="breadcrumbs__item">
                <a href="<?php echo esc_url(home_url('/')); ?>">トップ</a>
            </li>
            <li class="breadcrumbs__item">
                <span> 選ばれる理由</span>
            </li>
        </ul>
    </div>




    <?php get_template_part('template-parts/inquiry'); ?>

</main>

<?php get_footer(); ?>