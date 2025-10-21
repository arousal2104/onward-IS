<?php get_header(); ?>

<main>

    <?php get_template_part('template-parts/floating'); ?>

    <div class="two-col">
        <article class="two-col__main document-article">
            <h1 class="document-article__ttl">資料タイトルが入ります。資料タイトルが入ります。資料タイトルが入(32文字程度)</h1>
            <div class="document-article__body">
                <ul class="document-article__slider slide-items">
                    <li>
                        <img src="<?php echo assets_path() ?>img/column-article/article-img.png" alt="">
                    </li>
                </ul>
                <p>資料説明文が入ります。資料説明文が入ります。資料説明文が入ります。資料説明文が入ります。資料説明文が入ります。資料説明文が入ります。資料説明文が入ります。資料説明文が入ります。資料説明文が入ります。資料説明文が入ります。</p>
                <p>資料説明文が入ります。資料説明文が入ります。資料説明文が入ります。資料説明文が入ります。資料説明文が入ります。資料説明文が入ります。資料説明文が入ります。資料説明文が入ります。資料説明文が入ります。資料説明文が入ります。</p>
                <div class="document-article-toc">
                    <h2>本資料の目次</h2>
                    <ul>
                        <li>
                            <p>章タイトルが入ります。章タイトルが入ります。</p>
                            <ul>
                                <li><p>見出しが入ります。見出しが入ります。</p></li>
                                <li><p>見出しが入ります。見出しが入ります。</p></li>
                            </ul>
                        </li>
                        <li>
                            <p>章タイトルが入ります。章タイトルが入ります。</p>
                            <ul>
                                <li><p>見出しが入ります。見出しが入ります。</p></li>
                                <li><p>見出しが入ります。見出しが入ります。</p></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </article>

        <aside class="two-col__sidebar document-sidebar">
</aside>

    </div>

    <div class="breadcrumbs">
    <ul class="breadcrumbs__list">
        <li class="breadcrumbs__item">
            <span>トップ</span>
        </li>

        


        <li class="breadcrumbs__item">
            <a href=""> 記事タイトルが入ります。記事タイトルが入ります。記事タイトルが入</a>
        </li>
    </ul>
</div>

</main>

<?php get_footer(); ?>