<?php
/* Template Name: List of store openers */
get_header();
$vendors = km_vendors();
?>

<main id="main" class="wrap section directory">
	<div class="crumb">
		<a href="<?= esc_url( km_link() ); ?>">ホーム</a> / 出店者一覧
	</div>
	<div class="page-heading">
		<span class="eyebrow">THE DIRECTORY / 01</span>
		<h1>出店者一覧<span>。</span></h1>
		<p>お気に入りのつくり手を見つけよう。</p>
	</div>

	<div class="filter-panel">
		<label class="search-label">
			キーワード検索
			<input type="search" id="maker-search" placeholder="出店名・作品名で検索">
		</label>
		<label>
			ジャンル
			<select id="maker-category">
				<option value="">すべてのジャンル</option>
				<?php foreach ( array_unique( array_merge( km_categories(), array_column( $vendors, 'category' ) ) ) as $cat ) : ?>
					<option value="<?= esc_attr( $cat ); ?>"><?= esc_html( $cat ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<button type="button" class="button outline" id="filter-reset">リセット</button>
	</div>

	<div class="results">
		<span id="maker-count" aria-live="polite"><?= count( $vendors ); ?> 件の出店者</span>
		<small>MAKERS COLLECTION</small>
	</div>

	<div class="maker-grid" id="maker-list">
		<?php km_cards( $vendors ); ?>
	</div>
	<p id="maker-empty" <?= count( $vendors ) ? 'hidden' : ''; ?>>該当する出店者が見つかりませんでした。</p>
</main>

<?php get_footer(); ?>
