<!doctype html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<a class="skip" href="#main">本文へ移動</a>
	<div class="notice">
		<span>PORTFOLIO / THEME SHOWCASE</span>
		<span>クラフトマーケット・サイトデザイン</span>
	</div>
	<header class="site-header">
		<div class="wrap nav-wrap">
			<a class="brand" href="<?= esc_url( km_link() ); ?>">
				<span class="brand-mark" aria-hidden="true">✳</span>
				<span>craft market<small>クラフトマーケット</small></span>
			</a>
			<button class="menu-toggle" aria-expanded="false" aria-controls="site-nav" type="button">メニュー ☰</button>
			<nav id="site-nav" aria-label="メインメニュー">
				<a href="<?= esc_url( km_link( 'event' ) ); ?>">開催概要</a>
				<a href="<?= esc_url( km_link( 'directory' ) ); ?>">出店者一覧</a>
				<a href="<?= esc_url( km_link( 'about' ) ); ?>">私たちについて</a>
				<a class="button nav-cta" href="<?= esc_url( km_link( 'apply' ) ); ?>">出店お申し込み <span>↗</span></a>
			</nav>
		</div>
	</header>
