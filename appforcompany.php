<?php
/* Template Name: Application for Company */
get_header();
$demo   = km_demo();
$status = km_form_status();
?>

<main id="main" class="wrap section application">
	<div class="crumb">
		<a href="<?= esc_url( km_link() ); ?>">ホーム</a> / 出店お申し込み
	</div>

	<div class="page-heading">
		<span class="eyebrow">JOIN THE MARKET / 02</span>
		<h1>出店お申し込み<span>。</span></h1>
		<p>手作りブース・企業出店の申込フォーム</p>
	</div>

	<div class="apply-layout">
		<aside class="apply-side">
			<div class="side-card">
				<span class="eyebrow">APPLICATION GUIDE</span>
				<h2>申込の流れ</h2>
				<ol>
					<li>代表者情報</li>
					<li>出店情報</li>
					<li>出店形式・オプション</li>
					<li>内容確認・送信</li>
				</ol>
				<p>
					<?= $demo ? 'デモモード：個人情報は入力せず、サンプルの情報でお試しください。' : '申込内容は管理者が確認します。送信は出店確定ではありません。'; ?>
				</p>
			</div>
		</aside>

		<div>
			<?php if ( $status === 'sent' ) : ?>
				<p class="form-notice" role="status">申込を受け付けました。出店の確定ではありません。</p>
			<?php elseif ( $status === 'invalid' || $status === 'wait' ) : ?>
				<p class="form-notice error" role="alert">
					<?= $status === 'wait' ? '時間をおいて再度お試しください。' : '入力内容を確認し、再度お試しください。'; ?>
				</p>
			<?php endif; ?>

			<form
				id="application-form"
				class="application-form"
				data-demo="<?= $demo ? 'yes' : 'no'; ?>"
				method="post"
				action="<?= esc_url( $demo ? '#' : km_form_action() ); ?>"
			>
				<?php if ( ! $demo ) km_form_token(); ?>

				<div class="form-notice">
					<?= $demo ? 'DEMO — 入力内容は送信・保存されません。' : '必須項目を入力し、内容を確認してください。'; ?>
				</div>

				<section class="form-panel">
					<div class="form-heading">
						<span>01</span>
						<h2>代表者情報</h2>
					</div>
					<div class="field-grid">
						<label>
							担当者名 <b>*</b>
							<input name="name" required maxlength="100" placeholder="山田 太郎" autocomplete="off">
						</label>
						<label>
							フリガナ <b>*</b>
							<input name="kana" required maxlength="100" placeholder="ヤマダ タロウ" autocomplete="off">
						</label>
						<label>
							メールアドレス <b>*</b>
							<input name="email" type="email" required maxlength="254" placeholder="sample@example.com" autocomplete="off">
						</label>
						<label>
							電話番号（任意）
							<input name="phone" type="tel" maxlength="40" placeholder="000-0000-0000" autocomplete="off">
						</label>
					</div>
				</section>

				<section class="form-panel">
					<div class="form-heading">
						<span>02</span>
						<h2>出店情報</h2>
					</div>
					<div class="field-grid">
						<label>
							出店名・法人名 <b>*</b>
							<input name="shop" required maxlength="120" placeholder="サンプル工房">
						</label>
						<label>
							ジャンル <b>*</b>
							<select name="category" required>
								<option value="">選択してください</option>
								<?php foreach ( km_categories() as $cat ) : ?>
									<option value="<?= esc_attr( $cat ); ?>"><?= esc_html( $cat ); ?></option>
								<?php endforeach; ?>
							</select>
						</label>
						<label class="full">
							紹介文 <b>*</b>
							<textarea name="description" id="shop-description" rows="4" maxlength="300" required placeholder="作品や活動についてご紹介ください。"></textarea>
							<small id="description-count">0 / 300</small>
						</label>
						<label class="full">
							SNS・ウェブサイト（任意）
							<input name="social" type="url" maxlength="300" placeholder="https://example.com">
						</label>
					</div>
				</section>

				<section class="form-panel">
					<div class="form-heading">
						<span>03</span>
						<h2>出店形式・オプション</h2>
					</div>
					<div class="booth-info">
						<div>
							<small>ブースサイズ</small>
							<strong><?= esc_html( km_setting( 'booth_section_1' ) ); ?></strong>
						</div>
						<div>
							<small>出店日</small>
							<strong><?= esc_html( km_setting( 'booth_section_2' ) ); ?></strong>
						</div>
					</div>
					<div class="field-grid">
						<label>
							ブース数
							<input name="booths" type="number" min="1" max="<?= max( 1, min( 10, (int) km_setting( 'booth_section_3' ) ) ); ?>" value="1" required>
						</label>
						<label>
							テーブル（台）
							<input name="tables" type="number" min="0" max="10" value="0" required>
						</label>
						<label>
							椅子（脚）
							<input name="chairs" type="number" min="0" max="10" value="0" required>
						</label>
					</div>
				</section>

				<div class="form-panel">
					<label class="consent">
						<input type="checkbox" name="consent" value="yes" required>
						<?= $demo ? 'デモであり、実際の申込ではないことを確認しました。' : '申込内容が管理者の確認のために保存されることに同意します。'; ?>
					</label>
					<div class="trap" aria-hidden="true">
						<label>
							Website
							<input name="website_check" tabindex="-1" autocomplete="off">
						</label>
					</div>
					<button class="button" type="button" id="review-button">入力内容を確認 ↗</button>
					<noscript>
						<p>確認画面を利用するにはJavaScriptが必要です。</p>
					</noscript>
				</div>

				<section class="form-panel review" id="application-review" hidden tabindex="-1">
					<div class="form-heading">
						<span>04</span>
						<h2>入力内容の確認</h2>
					</div>
					<dl id="review-values"></dl>
					<div class="review-actions">
						<button class="button outline" type="button" id="edit-button">修正する</button>
						<button class="button" type="<?= $demo ? 'button' : 'submit'; ?>" id="send-button">
							<?= $demo ? 'デモ申込を完了' : '申込を送信'; ?> ↗
						</button>
					</div>
					<p id="demo-success" role="status" hidden>デモ申込が完了しました。内容は送信・保存されていません。</p>
				</section>
			</form>
		</div>
	</div>
</main>

<?php get_footer(); ?>
