<?php get_header(); ?>

<main>

    <?php get_template_part('template-parts/floating'); ?>

    <section id="hero" class="lp-hero">
        <div class="lp-hero__in lp-hero__in--promotion">
            <div class="lp-hero__tag-group">
                <span class="lp-hero__tag">販売促進</span>
                <span class="lp-hero__tag">新規顧客獲得</span>
                <span class="lp-hero__tag">認知度向上</span>
            </div>

            <div class="lp-hero__desc">
                お客様の潜在ニーズを発掘し、マーケティング課題の解決をご支援いたします。
            </div>
            <h1 class="lp-hero__ttl">セールスプロモーション</h1>
            <div class="btn btn--more"><a href="https://smart.onward-cd.co.jp/catalog_i">サービス資料をダウンロード</a></div>

            <div class="lp-hero__illust-wrap">
                <img class="lp-hero__illust" src="<?php echo assets_path() ?>img/promotion/hero02.png" alt="">
            </div>
        </div>
    </section>

    <section id="solution" class="lp-solution">
        <div class="lp-solution__in">
            <h2 class="ttl-secondary container lp-solution__ttl">
                <div class="ttl-secondary__in lp-solution__ttl-in">
                    <em>BUSINESS SOLUTION</em>
                    <span>こんな課題を解決いたします。</span>
                </div>
            </h2>

            <div class="flex lp-solution__box-wrap">
                <div class="lp-solution__box">
                    <h3 class="lp-solution__box-ttl">
                        <div>自社の<span><b>売上・利益向上</b></span>の施策を<br>探している</div>
                    </h3>
                    <img class="lp-solution__box-img" src="<?php echo assets_path() ?>img/promotion/solution01.png" alt="">
                </div>

                <div class="lp-solution__box">
                    <h3 class="lp-solution__box-ttl">
                        <div><span><b>新規顧客開拓</b></span>をしたい</div>
                    </h3>
                    <img class="lp-solution__box-img" src="<?php echo assets_path() ?>img/promotion/solution02.png" alt="">
                </div>

                <div class="lp-solution__box">
                    <h3 class="lp-solution__box-ttl">
                        <div>商品・サービスの<span><b>認知度</b></span>を上げたい</div>
                    </h3>
                    <img class="lp-solution__box-img" src="<?php echo assets_path() ?>img/promotion/solution03.png" alt="">
                </div>
            </div>
        </div>

        <div class="lp-solution-under">
            <div class="lp-solution-under__in">
                <div class="lp-solution-under__ttl-wrap">
                    <h3 class="lp-solution-under__ttl">
                        オンワードコーポレートデザインの<br class="sp-only">企画する<br>
                        「セールスプロモーション」施策で<br>
                        課題解決いたします
                    </h3>
                </div>

                <p class="lp-solution-under__desc">
                    オンワードコーポレートデザインは、コンサルティングによってお客様の潜在ニーズを発掘し、マーケティング課題の解決をご支援いたします。<br>
                    総合アパレル企業のデザイン力・ノウハウを活用し、アパレル品やノベルティなどの“モノ”だけなく、販促をトータルで実現できる企画をご提案し、一気通貫体制でサポートいたします。
                <p>
            </div>
        </div>
    </section>

    <section id="our-client" class="lp-our-solution">
        <h2 class="ttl-secondary container lp-our-solution__ttl">
            <div class="ttl-secondary__in">
                <em>OUR SOLUTION</em>
                <span>ソリューション一覧</span>
            </div>
        </h2>

        <div class="lp-our-solution__desc">
            アパレル品やノベルティなどの“モノ”だけでなく、セールスプロモーションをトータルで実現できるソリューションを扱っています。
        </div>

        <div class="flex lp-our-solution__list">
            <div class="lp-our-solution__item">
                <div class="flex lp-our-solution__item-box">
                    <div class="lp-our-solution__item-name">
                        ノベルティ
                    </div>
                    <img class="lp-our-solution__item-img" src="<?php echo assets_path() ?>img/promotion/our-solution01.png" alt="">
                </div>

                <div class="lp-our-solution__item-desc">
                    総合アパレル企業のデザイン力を活かした顧客の求めるノベルティをデザインいたします。
                </div>
            </div>

            <div class="lp-our-solution__item">
                <div class="flex lp-our-solution__item-box">
                    <div class="lp-our-solution__item-name">
                        パッケージデザイン
                    </div>
                    <img class="lp-our-solution__item-img" src="<?php echo assets_path() ?>img/promotion/our-solution02.png" alt="">
                </div>

                <div class="lp-our-solution__item-desc">
                    顧客に刺さる商品パッケージをデザインいたします。
                </div>
            </div>

            <div class="lp-our-solution__item">
                <div class="flex lp-our-solution__item-box">
                    <div class="lp-our-solution__item-name">
                        キャンペーン<br>
                        トータルディレクション
                    </div>
                    <img class="lp-our-solution__item-img" src="<?php echo assets_path() ?>img/promotion/our-solution03.png" alt="">
                </div>

                <div class="lp-our-solution__item-desc">
                    キャンペーンの顔となるIPやブランドのキャスティングやLPデザイン、サイト運営等をトータルでご提案します。
                </div>
            </div>

            <div class="lp-our-solution__item">
                <div class="flex lp-our-solution__item-box">
                    <div class="lp-our-solution__item-name">
                        店舗・空間デザイン
                    </div>
                    <img class="lp-our-solution__item-img" src="<?php echo assets_path() ?>img/promotion/our-solution04.png" alt="">
                </div>

                <div class="lp-our-solution__item-desc">
                    販促用の什器やPOP UP SHOPのデザインなど、ブランドやサービスの世界観を反映した店舗・空間をトータルでコーディネートいたします。
                </div>
            </div>
        </div>

        <div class="btn btn--more"><a href="<?php echo esc_url(home_url('/')); ?>case/">実績一覧をみる</a></div>
    </section>

    <section id="service-document" class="service-document">
        <h2 class="container service-document__ttl">
            <em>DOCUMENT</em>
            <span>サービス資料</span>
        </h2>

        <div class="service-document__lead">
            お客様の課題に寄り添ったコンサルティングで<br>課題解決のためのソリューションを企画・提案します。
        </div>

        <h3 class="service-document__heading">
            オンワードコーポレートデザインが<br class="sp-only">できること、<br class="pc-only">事例などをまとめた<br class="sp-only">資料はこちら
        </h3>

        <div class="btn btn--document">
            <a href="https://smart.onward-cd.co.jp/catalog_i">サービス資料をダウンロード</a>
        </div>
    </section>

    <section class="reason">
        <h2 class="ttl-secondary container reason__ttl">
            <div class="ttl-secondary__in">
            <em>REASON</em>
            <span>オンワードコーポレートデザインが<br class="sp-only">選ばれる理由</span>
            </div>
        </h2>
        <!-- <div class="reason__lead">オンワードコーポレートデザインは、<br class="sp-only">高い提案・企画力と、製造まで一貫して<br>社内で行う細やかな体制で<br class="sp-only">多くの企業様に選ばれています。</div> -->
        <ul class="reason__list">
            <li class="reason__item">
            <div class="reason__img"><img src="<?php echo assets_path() ?>img/top/img-reasons01.png" alt=""></div>
            <p class="reason__txt">顧客に寄り添った<br>コンサルティング</p>
            <div class="reason__detail">販促強化、リピート率向上、新規顧客開拓など、セールスプロモーションにおけるあらゆる課題を解決してきたコンサルティング・課題解決力が強みです。</div>
            </li>
            <li class="reason__item">
            <div class="reason__img"><img src="<?php echo assets_path() ?>img/top/img-reasons02.png" alt=""></div>
            <p class="reason__txt">オンワードグループならではの<br>デザイン力を生かした商品企画</p>
            <div class="reason__detail">戦略立案・企画・ノベルティ製造・WEB制作・プロモーション支援・キャンペーン事務局運営…。セールスプロモーションに関わる多くの領域を自社で内製。全方位かつ高度な支援が可能です。</div>
            </li>
            <li class="reason__item">
            <div class="reason__img"><img src="<?php echo assets_path() ?>img/top/img-reasons03.png" alt=""></div>
            <p class="reason__txt">企画～製造まで一気通貫で支援</p>
            <div class="reason__detail">アパレル会社であるオンワードグループだからこそできるブランドコラボレーションなどの企画や商品力はセールスプロモーション成功における大きな強みになっています。</div>
            </li>
            <li class="reason__item">
            <div class="reason__img"><img src="<?php echo assets_path() ?>img/top/img-reasons04.png" alt=""></div>
            <p class="reason__txt">大手企業を中心とした強固な実績</p>
            <div class="reason__detail">大手企業のセールスプロモーションを支援してきた実績こそが信頼の証です。</div>
            </li>
        </ul>
    </section>


    <!-- <section id="reasons" class="lp-reasons">
        <div class="lp-reasons__in">
            <h2 class="ttl-secondary container lp-reasons__ttl">
                <div class="ttl-secondary__in lp-reasons__ttl-in">
                    <em>REASON</em>
                    <span>オンワードコーポレートデザインが選ばれる理由</span>
                </div>
            </h2>

            <div class="lp-reasons__list">
                <div class="lp-reasons__item">
                    <h2 class="lp-reasons__item-ttl">①課題解決をお約束する<br class="sp-only">コンサルティング力</h2>
                    <div class="lp-reasons__item-desc">販促強化、リピート率向上、新規顧客開拓など、セールスプロモーションにおけるあらゆる課題を解決してきたコンサルティング・課題解決力が強みです。</div>
                </div>

                <div class="lp-reasons__item">
                    <h2 class="lp-reasons__item-ttl">②戦略立案・企画・実行まで<br class="sp-only">全方位で支援可能</h2>
                    <div class="lp-reasons__item-desc">戦略立案・企画・ノベルティ製造・WEB制作・プロモーション支援・キャンペーン事務局運営・・・。セールスプロモーションに関わる多くの領域を自社で内製。全方位かつ高度な支援が可能です。</div>
                </div>

                <div class="lp-reasons__item">
                    <h2 class="lp-reasons__item-ttl">③オンワードグループだからこその<br class="sp-only">企画力・商品力</h2>
                    <div class="lp-reasons__item-desc">アパレル会社であるオンワードグループだからこそできるブランドコラボレーションなどの企画や商品力はセールスプロモーション成功における大きな強みになっています。</div>
                </div>

                <div class="lp-reasons__item">
                    <h2 class="lp-reasons__item-ttl">④大手企業を中心とした<br class="sp-only">強固な実績</h2>
                    <div class="lp-reasons__item-desc">大手企業のセールスプロモーションを支援してきた実績こそが信頼の証です。</div>
                </div>
            </div>

        </div>
    </section> -->

    <!-- <section id="case-study" class="lp-case-study">
        <div class="lp-case-study__in">
            <h2 class="lp-case-study__ttl">
                <em>CASE STUDY</em>
                <span>ケーススタディ</span>
            </h2>

            <div class="lp-case-study__desc">
                オンワードコーポレートデザインのコンサルティングケーススタディを<br>
                ご紹介いたします。
            </div>

            <div class="lp-case-study__box">
                <div class="lp-case-study__box-ttl">
                    CASE 1 　売上拡大
                </div>

                <div class="lp-case-study__box-cont">
                    <div class="lp-case-study__line">
                        <div class="lp-case-study__img-box">
                            <img class="lp-case-study__img" src="<?php echo assets_path() ?>img/promotion/case-study01.png" alt="''">
                            <p class="lp-case-study__name">
                                大手小売チェーン<br>
                                セールス担当者様
                            </p>
                        </div>

                        <div class="lp-case-study__balloon">
                            <div class="lp-case-study__balloon-ttl">
                                抱えていた課題
                            </div>

                            <div class="lp-case-study__balloon-cont">
                                <div class="lp-case-study__balloon-cont-txt">
                                    大型の催事を開催するにあたり、集客・購買のモーメントを作りたい。
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lp-case-study__arrow">
                        <img class="lp-case-study__arrow-img" src="<?php echo assets_path() ?>img/promotion/case-study-arrow.svg" alt="''">
                    </div>

                    <div class="lp-case-study__line lp-case-study__line--own">
                        <div class="lp-case-study__img-box lp-case-study__img-box--own">
                            <img class="lp-case-study__img lp-case-study__img--logo" src="<?php echo assets_path() ?>img/promotion/case-study02.png" alt="''">
                        </div>

                        <div class="lp-case-study__balloon">
                            <div class="lp-case-study__balloon-ttl lp-case-study__balloon-ttl--own">
                                課題解決のために提案した内容
                            </div>

                            <div class="lp-case-study__balloon-cont lp-case-study__balloon-cont--own">
                                <div class="lp-case-study__balloon-cont-txt">
                                    キャラクターを全面に押し出したノベルティのプレゼント企画を例年開催していた。そこに対し、キャラクター×著名バッグブランドのコラボレーション企画を提案。
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lp-case-study__arrow">
                        <img class="lp-case-study__arrow-img" src="<?php echo assets_path() ?>img/promotion/case-study-arrow.svg" alt="''">
                    </div>

                    <div class="lp-case-study__line">
                        <div class="lp-case-study__balloon">
                            <div class="lp-case-study__balloon-ttl lp-case-study__balloon-ttl--result">
                                結果
                            </div>

                            <div class="lp-case-study__balloon-cont lp-case-study__balloon-cont--result">
                                <div class="lp-case-study__balloon-cont-txt">
                                    これまで商品の購入層に占める10、20代の割合は1割程度だったが…<br>
                                    <span>キャンペーン期間中は3割に上昇</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lp-case-study__box">
                <div class="lp-case-study__box-ttl">
                    CASE 2 : 新規顧客開拓
                </div>

                <div class="lp-case-study__box-cont">
                    <div class="lp-case-study__line">
                        <div class="lp-case-study__img-box">
                            <img class="lp-case-study__img" src="<?php echo assets_path() ?>img/promotion/case-study03.png" alt="''">
                            <p class="lp-case-study__name">
                                大手化粧品メーカー<br>
                                セールス担当者様
                            </p>
                        </div>

                        <div class="lp-case-study__balloon">
                            <div class="lp-case-study__balloon-ttl">
                                抱えていた課題
                            </div>

                            <div class="lp-case-study__balloon-cont">
                                <div class="lp-case-study__balloon-cont-txt">
                                    店頭での新規顧客開拓がコロナ禍で停滞している。
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lp-case-study__arrow">
                        <img class="lp-case-study__arrow-img" src="<?php echo assets_path() ?>img/promotion/case-study-arrow.svg" alt="''">
                    </div>

                    <div class="lp-case-study__line lp-case-study__line--own">
                        <div class="lp-case-study__img-box lp-case-study__img-box--own">
                            <img class="lp-case-study__img lp-case-study__img--logo" src="<?php echo assets_path() ?>img/promotion/case-study02.png" alt="''">
                        </div>

                        <div class="lp-case-study__balloon">
                            <div class="lp-case-study__balloon-ttl lp-case-study__balloon-ttl--own">
                                課題解決のために提案した内容
                            </div>

                            <div class="lp-case-study__balloon-cont lp-case-study__balloon-cont--own">
                                <div class="lp-case-study__balloon-cont-txt">
                                    「FASHION×BEAUTYの相乗効果の演出」をテーマにオンワードグループが保有するファッションブランドとのコラボレーション企画を提案。<br>
                                    ノベルティのデザイン・監修だけでなく、オンワードクローゼット（ECサイト）の優待クーポンもノベルティに同梱し、キャンペーンのキービジュアルもオンワードのブランドチームで制作した。
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lp-case-study__arrow">
                        <img class="lp-case-study__arrow-img" src="<?php echo assets_path() ?>img/promotion/case-study-arrow.svg" alt="''">
                    </div>

                    <div class="lp-case-study__line">
                        <div class="lp-case-study__balloon">
                            <div class="lp-case-study__balloon-ttl lp-case-study__balloon-ttl--result">
                                結果
                            </div>

                            <div class="lp-case-study__balloon-cont lp-case-study__balloon-cont--result">
                                <div class="lp-case-study__balloon-cont-txt">
                                    事前告知段階から各店舗に問い合わせが殺到し、<span>過去最高のキャンペーン成果を創出。</span><br>
                                    特にこれまで通販チャネルでしか接点のなかった多くの顧客が店頭に足を運び、オムニチャネルの促進につながった。
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <section id="service-document" class="service-document">
        <h2 class="container service-document__ttl">
            <em>DOCUMENT</em>
            <span>サービス資料</span>
        </h2>

        <div class="service-document__lead">
            お客様の課題に寄り添ったコンサルティングで<br>課題解決のためのソリューションを企画・提案します。
        </div>

        <h3 class="service-document__heading">
            オンワードコーポレートデザインが<br class="sp-only">できること、<br class="pc-only">事例などをまとめた<br class="sp-only">資料はこちら
        </h3>

        <div class="btn btn--document">
            <a href="https://smart.onward-cd.co.jp/catalog_i">サービス資料をダウンロード</a>
        </div>
    </section>


    <?php get_template_part('template-parts/case'); ?>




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


    <section class="lp-support">
        <div class="lp-support__in">
            <h2 class="lp-support__ttl">
                <em>SUPPORT</em>
                <span>ご支援の流れ</span>
            </h2>

            <div class="lp-support__desc">
                納品まで社内一貫体制だからこそできる細やかなご対応で、不安のないお取り引きを目指しています。<br>
                以下はノベルティグッズ、店舗・空間デザインの場合のフローです。ご支援内容によってフローは異なります。
            </div>

            <div class="lp-support__img-wrap">
                <img class="pc-only lp-support__img" src="<?php echo assets_path() ?>img/promotion/support01_pc.png" alt="">
                <img class="sp-only lp-support__img lp-support__img--sp" src="<?php echo assets_path() ?>img/promotion/support01_sp.png" alt="">
                <img class="sp-only lp-support__img lp-support__img--sp" src="<?php echo assets_path() ?>img/promotion/support02_sp.png" alt="">
            </div>
        </div>
    </section>

    <div class="breadcrumbs">
        <ul class="breadcrumbs__list">
            <li class="breadcrumbs__item">
                <a href="<?php echo esc_url(home_url('/')); ?>">トップ</a>
            </li>
            <li class="breadcrumbs__item">
                <span> セールスプロモーション</span>
            </li>
        </ul>
    </div>

    <?php get_template_part('template-parts/inquiry'); ?>



</main>

<?php get_footer(); ?>