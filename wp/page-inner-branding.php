<?php get_header(); ?>

<main>

    <?php get_template_part('template-parts/floating'); ?>

    <section id="hero" class="lp-hero">
        <div class="lp-hero__in lp-hero__in--inner-branding">
            <div class="lp-hero__tag-group">
                <span class="lp-hero__tag">モチベーション向上</span>
                <span class="lp-hero__tag">エンゲージメント向上</span>
                <span class="lp-hero__tag">企業理念浸透</span>
            </div>

            <div class="lp-hero__desc">
                社員のモチベーションやエンゲージメント向上をご支援いたします。
            </div>
            <h1 class="lp-hero__ttl">インナーブランディング</h1>
            <div class="btn btn--more"><a href="https://smart.onward-cd.co.jp/catalog_i">サービス資料をダウンロード</a></div>

            <div class="lp-hero__illust-wrap">
                <img class="lp-hero__illust" src="<?php echo assets_path() ?>img/inner-branding/main_02.png" alt="">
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
                        <div><span><b>社員モチベーション</b></span><br>を向上させたい</div>
                    </h3>
                    <img class="lp-solution__box-img" src="<?php echo assets_path() ?>img/inner-branding/business_solution_01.png" alt="">
                </div>

                <div class="lp-solution__box">
                    <h3 class="lp-solution__box-ttl">
                        <div><span><b>インナーエンゲージメント</b></span><br>を向上させたい</div>
                    </h3>
                    <img class="lp-solution__box-img" src="<?php echo assets_path() ?>img/inner-branding/business_solution_02.png" alt="">
                </div>

                <div class="lp-solution__box">
                    <h3 class="lp-solution__box-ttl">
                        <div>企業の<span><b>理念</b>や<b>カルチャー</b>を<br></span>浸透させたい</div>
                    </h3>
                    <img class="lp-solution__box-img" src="<?php echo assets_path() ?>img/inner-branding/business_solution_03.png" alt="">
                </div>
            </div>
        </div>

        <div class="lp-solution-under lp-solution-under--inner-branding">
            <div class="lp-solution-under__in">
                <div class="lp-solution-under__ttl-wrap">
                    <h3 class="lp-solution-under__ttl">
                        オンワードコーポレートデザインが<br>
                        社員のモチベーション・<br class="sp-only">エンゲージメント向上を<br>
                        ご支援いたします。
                    </h3>
                </div>

                <p class="lp-solution-under__desc">
                    社員に企業ブランディングにコミットしてもらうためのコミュニケーションツールを通して、社員のモチベーション・エンゲージメント向上、 企業理念やコーポレートメッセージの浸透をサポートいたします。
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
            社員のモチベーションやエンゲージメント向上をご支援いたします。
        </div>

        <div class="flex lp-our-solution__list">
            <div class="lp-our-solution__item">
                <div class="flex lp-our-solution__item-box">
                    <div class="lp-our-solution__item-name">
                        エンゲージメント向上
                    </div>
                    <img class="lp-our-solution__item-img" src="<?php echo assets_path() ?>img/inner-branding/our_solution_01.png" alt="">
                </div>

                <div class="lp-our-solution__item-desc">
                    社員と会社のエンゲージメント向上や、 企業理念の浸透をサポートするギフトを企画・製造いたします。
                </div>
            </div>

            <div class="lp-our-solution__item">
                <div class="flex lp-our-solution__item-box">
                    <div class="lp-our-solution__item-name">
                        チーム力向上
                    </div>
                    <img class="lp-our-solution__item-img" src="<?php echo assets_path() ?>img/inner-branding/our_solution_02.png" alt="">
                </div>

                <div class="lp-our-solution__item-desc">
                    高いデザイン性やトレンドを反映させたスタッフウェアなどでチーム力を高め、プロジェクトの成功をサポートいたします。
                </div>
            </div>

            <div class="lp-our-solution__item">
                <div class="flex lp-our-solution__item-box">
                    <div class="lp-our-solution__item-name">
                        モチベーション向上
                    </div>
                    <img class="lp-our-solution__item-img" src="<?php echo assets_path() ?>img/inner-branding/our_solution_03.png" alt="">
                </div>

                <div class="lp-our-solution__item-desc">
                    社員のさらなるモチベーション向上につながるような、表彰・記念品を企画・製造いたします。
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
        <div class="reason__detail">社員モチベーション・エンゲージメント向上、企業理念浸透など、インナーブランディングにおけるあらゆる課題を「モノやコト」を通じて解決してきたコンサルティング・課題解決力が強みです。</div>
        </li>
        <li class="reason__item">
        <div class="reason__img"><img src="<?php echo assets_path() ?>img/top/img-reasons02.png" alt=""></div>
        <p class="reason__txt">オンワードグループならではの<br>デザイン力を生かした商品企画</p>
        <div class="reason__detail">戦略立案・企画・社員向け記念品製造まで、インナーブランディングに関わる多くの領域を自社で内製。全方位かつ高度な支援が可能です。</div>
        </li>
        <li class="reason__item">
        <div class="reason__img"><img src="<?php echo assets_path() ?>img/top/img-reasons03.png" alt=""></div>
        <p class="reason__txt">企画～製造まで一気通貫で支援</p>
        <div class="reason__detail">アパレル会社であるオンワードグループだからこそできるブランドコラボレーションなどの企画や商品力はインナーブランディング成功における大きな強みになっています。</div>
        </li>
        <li class="reason__item">
        <div class="reason__img"><img src="<?php echo assets_path() ?>img/top/img-reasons04.png" alt=""></div>
        <p class="reason__txt">大手企業を中心とした強固な実績</p>
        <div class="reason__detail">大手企業のインナーブランディングを支援してきた実績こそが信頼の証です。</div>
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
                    <div class="lp-reasons__item-desc">社員モチベーション・エンゲージメント向上、企業理念浸透など、インナーブランディングにおけるあらゆる課題を「モノやコト」を通じて解決してきたコンサルティング・課題解決力が強みです。</div>
                </div>

                <div class="lp-reasons__item">
                    <h2 class="lp-reasons__item-ttl">②戦略立案・企画・実行まで<br class="sp-only">全方位で支援可能</h2>
                    <div class="lp-reasons__item-desc">戦略立案・企画・社員向け記念品製造まで、インナーブランディングに関わる多くの領域を自社で内製。全方位かつ高度な支援が可能です。</div>
                </div>

                <div class="lp-reasons__item">
                    <h2 class="lp-reasons__item-ttl">③オンワードグループだからこその<br class="sp-only">企画力・商品力</h2>
                    <div class="lp-reasons__item-desc">アパレル会社であるオンワードグループだからこそできるブランドコラボレーションなどの企画や商品力はインナーブランディング成功における大きな強みになっています。</div>
                </div>

                <div class="lp-reasons__item">
                    <h2 class="lp-reasons__item-ttl">④大手企業を中心とした<br class="sp-only">強固な実績</h2>
                    <div class="lp-reasons__item-desc">大手企業のインナーブランディングを支援してきた実績こそが信頼の証です。</div>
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
                    CASE 1 　社内モチベーション向上
                </div>

                <div class="lp-case-study__box-cont">
                    <div class="lp-case-study__line">
                        <div class="lp-case-study__img-box">
                            <img class="lp-case-study__img" src="<?php echo assets_path() ?>img/inner-branding/casestudy_01.png" alt="''">
                            <p class="lp-case-study__name">
                                大手生命保険会社様
                            </p>
                        </div>

                        <div class="lp-case-study__balloon">
                            <div class="lp-case-study__balloon-ttl">
                                抱えていた課題
                            </div>

                            <div class="lp-case-study__balloon-cont">
                                <div class="lp-case-study__balloon-cont-txt">
                                    営業職員に対するモチベーション向上施策として大規模な社内販売表彰大会を年に一度実施していた。表彰大会の在り方もマンネリ化しており、本来の目的である社員モチベーション向上に繋がる施策を検討。
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lp-case-study__arrow">
                        <img class="lp-case-study__arrow-img" src="<?php echo assets_path() ?>img/inner-branding/case-study-arrow.svg" alt="''">
                    </div>

                    <div class="lp-case-study__line lp-case-study__line--own">
                        <div class="lp-case-study__img-box lp-case-study__img-box--own">
                            <img class="lp-case-study__img lp-case-study__img--logo" src="<?php echo assets_path() ?>img/inner-branding/casestudy_02.png" alt="''">
                        </div>

                        <div class="lp-case-study__balloon">
                            <div class="lp-case-study__balloon-ttl lp-case-study__balloon-ttl--own">
                                課題解決のために提案した内容
                            </div>

                            <div class="lp-case-study__balloon-cont lp-case-study__balloon-cont--own">
                                <div class="lp-case-study__balloon-cont-txt">
                                    知名度の高いファッション業界の有名デザイナーに表商品を依頼。<br>
                                    表彰大会当日もデザイナーから社員へのメッセージ動画を上映。
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lp-case-study__arrow">
                        <img class="lp-case-study__arrow-img" src="<?php echo assets_path() ?>img/inner-branding/case-study-arrow.svg" alt="''">
                    </div>

                    <div class="lp-case-study__line">
                        <div class="lp-case-study__balloon">
                            <div class="lp-case-study__balloon-ttl lp-case-study__balloon-ttl--result">
                                結果
                            </div>

                            <div class="lp-case-study__balloon-cont lp-case-study__balloon-cont--result">
                                <div class="lp-case-study__balloon-cont-txt">
                                    過去にない大きな盛り上がりを見せ、<br>
                                    <span>社員モチベーションの向上と表彰大会自体の価値向上に繋がった。</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lp-case-study__box">
                <div class="lp-case-study__box-ttl">
                    CASE 2 : エンゲージメント向上
                </div>

                <div class="lp-case-study__box-cont">
                    <div class="lp-case-study__line">
                        <div class="lp-case-study__img-box">
                            <img class="lp-case-study__img" src="<?php echo assets_path() ?>img/inner-branding/casestudy_03.png" alt="''">
                            <p class="lp-case-study__name">
                                大手生命保険会社様
                            </p>
                        </div>

                        <div class="lp-case-study__balloon">
                            <div class="lp-case-study__balloon-ttl">
                                抱えていた課題
                            </div>

                            <div class="lp-case-study__balloon-cont">
                                <div class="lp-case-study__balloon-cont-txt">
                                    全社を挙げて取り組むべく新商品発売が控えており、社員がどのようにして一丸となってセールス活動に取り組めるかを模索。
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lp-case-study__arrow">
                        <img class="lp-case-study__arrow-img" src="<?php echo assets_path() ?>img/inner-branding/case-study-arrow.svg" alt="''">
                    </div>

                    <div class="lp-case-study__line lp-case-study__line--own">
                        <div class="lp-case-study__img-box lp-case-study__img-box--own">
                            <img class="lp-case-study__img lp-case-study__img--logo" src="<?php echo assets_path() ?>img/inner-branding/casestudy_02.png" alt="''">
                        </div>

                        <div class="lp-case-study__balloon">
                            <div class="lp-case-study__balloon-ttl lp-case-study__balloon-ttl--own">
                                課題解決のために提案した内容
                            </div>

                            <div class="lp-case-study__balloon-cont lp-case-study__balloon-cont--own">
                                <div class="lp-case-study__balloon-cont-txt">
                                    まずは新商品の内容やプロモーション計画を担当者に綿密にヒアリングを行った。<br>
                                    キャンペーン用コスチュームの有効性をプレゼンし、商品＆企業ブランドカラー表現をベースにしつつデザイン性の高いウェアを提案し採用される。
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lp-case-study__arrow">
                        <img class="lp-case-study__arrow-img" src="<?php echo assets_path() ?>img/inner-branding/case-study-arrow.svg" alt="''">
                    </div>

                    <div class="lp-case-study__line">
                        <div class="lp-case-study__balloon">
                            <div class="lp-case-study__balloon-ttl lp-case-study__balloon-ttl--result">
                                結果
                            </div>

                            <div class="lp-case-study__balloon-cont lp-case-study__balloon-cont--result">
                                <div class="lp-case-study__balloon-cont-txt">
                                    統一ウェアを全社員が着用することで販売キャンペーンが大成功を収める。<br>
                                    <span>当初の販売目標から予算比大幅アップ</span>という実績報告を受ける。<br>
                                    その後、本ウェアがスタッフの公式ユニフォームとして定着。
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
                納品まで社内一貫体制だからこそできる細やかなご対応で、不安のないお取り引きを目指しています。
            </div>

            <div class="lp-support__img-wrap">
                <img class="pc-only lp-support__img" src="<?php echo assets_path() ?>img/inner-branding/support_pc.png" alt="">
                <img class="sp-only lp-support__img lp-support__img--sp" src="<?php echo assets_path() ?>img/inner-branding/support_sp.png" alt="">
            </div>
        </div>
    </section>

    <div class="breadcrumbs">
        <ul class="breadcrumbs__list">
            <li class="breadcrumbs__item">
                <a href="<?php echo esc_url(home_url('/')); ?>">トップ</a>
            </li>
            <li class="breadcrumbs__item">
                <span> インナーブランディング</span>
            </li>
        </ul>
    </div>


    <?php get_template_part('template-parts/inquiry'); ?>

</main>

<?php get_footer(); ?>