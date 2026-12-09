<?php
function km_defaults() {
	return [
		'banner_section_1' => '2022年',
		'banner_section_2' => '12月24日',
		'banner_section_3' => '11:00 – 17:00',
		'km_venue'          => 'ウインクあいち 5F 小ホール1・2',
		'km_address'        => '愛知県名古屋市中村区名駅4丁目4-38',
		'booth_section_1'   => '180 × 180 cm（サンプル）',
		'booth_section_2'   => '12月24日',
		'booth_section_3'   => '3',
	];
}

function km_categories() {
	return [ 'ハンドメイド', 'フード', 'ワークショップ', '企業' ];
}

function km_samples() {
	$rows = [
		[ '月のうつわ', 'ハンドメイド', '手仕事から生まれる、毎日のための器。', 'ceramic.svg' ],
		[ '糸と暮らし', 'ハンドメイド', 'やさしい色合いの織物と布小物。', 'textile.svg' ],
		[ '小さな金工室', 'ハンドメイド', '自然をモチーフにしたアクセサリー。', 'jewelry.svg' ],
		[ '森の焼き菓子', 'フード', '素材の味を大切にした焼き菓子。', 'food.svg' ],
		[ '花のアトリエ', 'ワークショップ', '季節の植物で楽しむ小さな手作り体験。', 'flowers.svg' ],
		[ '木のかたち', '企業', '木のぬくもりを感じる暮らしの道具。', 'wood.svg' ],
	];

	return array_map(
		function ( $r ) {
			return [
				'name'        => $r[0],
				'category'    => $r[1],
				'description' => $r[2],
				'image'       => km_asset( $r[3] ),
				'date'        => km_setting( 'banner_section_2' ),
				'url'         => '',
				'sample'      => true,
			];
		},
		$rows
	);
}

function km_cards( $vendors ) {
	foreach ( $vendors as $i => $v ) {
		?>
		<article class="maker-card" data-maker data-category="<?= esc_attr( $v['category'] ); ?>" data-search="<?= esc_attr( $v['name'] . ' ' . $v['category'] . ' ' . $v['description'] ); ?>">
			<div class="maker-image">
				<img src="<?= esc_url( $v['image'] ); ?>" alt="" loading="lazy">
				<span class="maker-number">0<?= esc_html( $i + 1 ); ?></span>
			</div>
			<div class="maker-body">
				<div class="maker-meta">
					<span><?= esc_html( $v['category'] ); ?></span>
					<?php if ( $v['sample'] ) : ?>
						<small>サンプル</small>
					<?php endif; ?>
				</div>
				<h3>
					<?php if ( $v['url'] ) : ?>
						<a href="<?= esc_url( $v['url'] ); ?>"><?= esc_html( $v['name'] ); ?></a>
					<?php else : ?>
						<?= esc_html( $v['name'] ); ?>
					<?php endif; ?>
				</h3>
				<p><?= esc_html( $v['description'] ); ?></p>
				<div class="maker-date">出店日 <span><?= esc_html( $v['date'] ); ?></span></div>
			</div>
		</article>
		<?php
	}
}
