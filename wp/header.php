<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php esc_html(bloginfo('charset')); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<meta name="keywords" content="">
	<!-- <meta name="description" content="<?php bloginfo('description'); ?>"> -->
	<meta name="author" content="">
	<title><?php wp_title('|', true, 'right'); ?></title>
	<meta name="format-detection" content="telephone=no">

	<!-- Web font -->
	<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700;900&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://use.typekit.net/ncf8fus.css">

	<!-- Style sheet -->
	<link rel="stylesheet" href="<?php echo assets_path() ?>css/main.css">
	<?php wp_head(); ?>
	<!-- Google Tag Manager -->
	<script>
		(function(w, d, s, l, i) {
			w[l] = w[l] || [];
			w[l].push({
				'gtm.start': new Date().getTime(),
				event: 'gtm.js'
			});
			var f = d.getElementsByTagName(s)[0],
				j = d.createElement(s),
				dl = l != 'dataLayer' ? '&l=' + l : '';
			j.async = true;
			j.src =
				'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
			f.parentNode.insertBefore(j, f);
		})(window, document, 'script', 'dataLayer', 'GTM-K6BMZGT8');
	</script>
	<!-- End Google Tag Manager -->
</head>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-K6BMZGT8" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<?php if (!empty($class)) : ?>

	<body <?php body_class($class); ?>>
	<?php else : ?>

		<body <?php body_class(); ?>>
		<?php endif; ?>

		<header class="header">
			<div class="in">
				<div class="flex aiC">
					<div class="in__logo">
						<a href="<?php echo esc_url(home_url('/')); ?>" class="in__logo__img"><img src="<?php echo assets_path() ?>img/common/onward_logo.svg" alt="株式会社オンワードコーポレートデザイン"></a>
						<span class="in__service-name">- INSIGHT SALES -</span>
					</div>
					<div class="in__nav flex aiC">
						<ul class="flex aiC pc-only">
							<li><a href="https://smart.onward-cd.co.jp/catalog_i" class="in__cta in__cta--service">サービス資料</a></li>
							<li><a href="https://smart.onward-cd.co.jp/contact_i" class="in__cta in__cta--contact">CONTACT</a></li>
						</ul>
						<div id="nav-toggle" class="in__hamburger">
							<span></span>
							<span></span>
							<span></span>
						</div>
					</div>
				</div>
				<nav id="gloval-nav" class="in__list-block">
					<div class="flex">
						<ul class="in__list">
							<li class="in__list--heading">サービスについて</li>
							<li><a href="<?php echo esc_url(home_url('/')); ?>promotion/">セールスプロモーション</a></li>
							<li><a href="<?php echo esc_url(home_url('/')); ?>branding/">コーポレートブランディング</a></li>
							<li><a href="<?php echo esc_url(home_url('/')); ?>inner-branding/">インナーブランディング</a></li>
							<li><a href="<?php echo esc_url(home_url('/')); ?>oem-odm/">OEM・ODM</a></li>
							<li><a href="<?php echo esc_url(home_url('/')); ?>case/">実績・事例紹介</a></li>
							<li><a href="<?php echo esc_url(home_url('/')); ?>reason/">選ばれる理由</a></li>
						</ul>
						<ul class="in__list">
							<li class="in__list--heading">お役立ち情報</li>
							<li><a href="<?php echo esc_url(home_url('/')); ?>whitepaper/">お役立ち資料</a></li>
							<li><a href="<?php echo esc_url(home_url('/')); ?>column/">お役立ちコラム</a></li>
							<li><a href="<?php echo esc_url(home_url('/')); ?>news/">お知らせ</a></li>
						</ul>
						<ul class="in__list">
							<li class="in__list--heading">お問合せ</li>
							<li><a href="https://smart.onward-cd.co.jp/catalog_i">サービス資料</a></li>
							<li><a href="https://smart.onward-cd.co.jp/contact_i">お問合せ・ご相談</a></li>
							<li class="in__list--heading had">企業情報</li>
							<li><a href="<?php echo esc_url(home_url('/')); ?>company/">企業情報</a></li>
						</ul>
					</div>
				</nav>
			</div>
		</header>