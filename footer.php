<footer class="site-footer">
	<div class="wrap footer-grid">
		<div>
			<a class="brand" href="<?= esc_url( km_link() ); ?>">
				<span class="brand-mark">✳</span>
				<span>craft market<small>クラフトマーケット</small></span>
			</a>
			<p>手仕事と、暮らしをつなぐ。</p>
		</div>
		<div class="footer-links">
			<a href="<?= esc_url( km_link( 'event' ) ); ?>">開催概要</a>
			<a href="<?= esc_url( km_link( 'directory' ) ); ?>">出店者一覧</a>
			<a href="<?= esc_url( km_link( 'apply' ) ); ?>">出店お申し込み</a>
			<a href="<?= esc_url( km_link( 'privacy' ) ); ?>">プライバシーについて</a>
		</div>
	</div>
	<div class="wrap footer-bottom">
		<span>Portfolio theme by Roshan Khatiwada</span>
		<span>非公式デザインデモ / Not an official event website</span>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
