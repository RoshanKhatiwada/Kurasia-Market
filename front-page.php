<?php get_header(); ?>

<main id="main">
	<section class="hero wrap">
		<div class="hero-copy">
			<span class="eyebrow"><i></i> NAGOYA • HANDMADE CULTURE</span>
			<h1>手から手へ、<br>心から<span>心へ。</span></h1>
			<p class="hero-en">Meet the makers.<br>Find something truly yours.</p>
			<p>クラフトマーケットは、まだ知らない素敵な物と人をつなぐハンドメイド作品の販売イベントです。お気に入りを見つける、ワクワクの旅へ。</p>
			<div class="hero-actions">
				<a class="button" href="<?= esc_url( km_link( 'directory' ) ); ?>">出店者を見る <span>↗</span></a>
				<a class="text-link" href="#event">開催概要 ↓</a>
			</div>
		</div>
		<div class="hero-art">
			<img src="<?= esc_url( km_asset( 'hero.svg' ) ); ?>" alt="器、植物、織物を組み合わせた手仕事のイラスト">
			<span class="art-caption">01 / THE ART OF EVERYDAY LIFE</span>
			<div class="art-stamp">手<br>作<br>り</div>
		</div>
	</section>

	<section class="event-bar" id="event">
		<div class="wrap event-inner">
			<div class="event-date">
				<span class="eyebrow">EVENT ARCHIVE</span>
				<span class="date-year"><?= esc_html( km_setting( 'banner_section_1' ) ); ?></span>
				<strong><?= esc_html( km_setting( 'banner_section_2' ) ); ?></strong>
			</div>
			<div class="event-details">
				<span class="eyebrow">TIME &amp; PLACE</span>
				<h2><?= esc_html( km_setting( 'banner_section_3' ) ); ?> <span>·</span> <?= esc_html( km_setting( 'km_venue' ) ); ?></h2>
				<p><?= esc_html( km_setting( 'km_address' ) ); ?></p>
				<small>元のテーマに基づく開催情報です。現在のイベント案内ではありません。</small>
			</div>
			<a class="button outline" href="<?= esc_url( km_link( 'directory' ) ); ?>">出店者一覧 ↗</a>
		</div>
	</section>

	<section class="wrap section" id="makers">
		<div class="section-heading">
			<div>
				<span class="eyebrow">01 / MEET THE MAKERS</span>
				<h2>つくり手に出会う。</h2>
				<p>個性豊かな作品と、つくり手の想い。</p>
			</div>
			<a class="text-link" href="<?= esc_url( km_link( 'directory' ) ); ?>">すべての出店者 ↗</a>
		</div>
		<div class="maker-grid">
			<?php km_cards( array_slice( km_vendors(), 0, 6 ) ); ?>
		</div>
	</section>

	<section class="about-section" id="about">
		<div class="wrap about-grid">
			<div>
				<span class="eyebrow">02 / OUR STORY</span>
				<h2>手仕事がつなぐ、<br>小さな出会い。</h2>
			</div>
			<div>
				<p>ものづくりを楽しむ人と、手作りの作品を愛する人が出会う場所。アクセサリー、陶器、布小物、フードや体験など、日々の暮らしを彩る作品が集まります。</p>
				<p>このサイトは、旧クラフトマーケット用WordPressテーマを再構築したポートフォリオ作品です。掲載されるサンプル出店者は架空です。</p>
				<a class="text-link" href="<?= esc_url( km_link( 'apply' ) ); ?>">出店について ↗</a>
			</div>
		</div>
	</section>

	<section class="wrap section">
		<div class="join">
			<div>
				<span class="eyebrow">03 / JOIN THE MARKET</span>
				<h2>あなたの作品を、<br>届けてみませんか？</h2>
				<p>出店情報を入力して、申込の流れを体験できます。</p>
			</div>
			<a class="button" href="<?= esc_url( km_link( 'apply' ) ); ?>">出店お申し込み ↗</a>
		</div>
		<details class="privacy" id="privacy">
			<summary>プライバシーについて / Privacy</summary>
			<p>デモモードでは入力内容を保存・送信しません。WordPressで実際の申込受付を有効にした場合、入力内容は管理者の確認用に非公開で保存されます。デモでは個人情報を入力しないでください。</p>
		</details>
	</section>
</main>

<?php get_footer(); ?>
