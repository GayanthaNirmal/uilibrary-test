<?php
/**
 * Component preview modal shell — filled by assets/js/main.js when a card
 * is clicked (code is fetched over AJAX so the page stays light).
 *
 * @package uilibrary
 */
?>
<div class="uilib-modal" data-uilib-modal hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Component preview', 'uilibrary' ); ?>">
	<div class="uilib-modal__panel">
		<div class="uilib-modal__aurora-line"></div>

		<div class="uilib-modal__head">
			<div class="uilib-modal__titles">
				<h2 data-uilib-modal-title></h2>
				<p data-uilib-modal-category></p>
			</div>
			<div class="uilib-modal__stats">
				<span class="uilib-pill" data-uilib-modal-views>
					<svg class="uilib-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
					<span data-count>0</span>
				</span>
				<button type="button" class="uilib-pill uilib-like" data-uilib-modal-like aria-pressed="false" aria-label="<?php esc_attr_e( 'Like', 'uilibrary' ); ?>">
					<svg class="uilib-icon uilib-icon-heart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
					<span data-count>0</span>
				</button>
				<button type="button" class="uilib-modal__close" data-uilib-modal-close aria-label="<?php esc_attr_e( 'Close preview', 'uilibrary' ); ?>">
					<svg class="uilib-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
				</button>
			</div>
		</div>

		<div class="uilib-modal__body code-scroll">
			<div class="uilib-modal__preview">
				<iframe title="<?php esc_attr_e( 'Full preview', 'uilibrary' ); ?>" sandbox="allow-scripts" data-uilib-modal-frame></iframe>
			</div>

			<div class="uilib-modal__tabsrow">
				<div class="uilib-tabs" data-uilib-tabs>
					<button type="button" data-tab="html" class="is-active">HTML</button>
					<button type="button" data-tab="css">CSS</button>
					<button type="button" data-tab="js">JS</button>
				</div>
				<div class="uilib-modal__tabactions">
					<a href="#" class="uilib-modal__permalink" data-uilib-modal-link><?php esc_html_e( 'Open page', 'uilibrary' ); ?></a>
					<button type="button" class="uilib-copy-btn" data-uilib-modal-copy><span data-label><?php esc_html_e( 'Copy', 'uilibrary' ); ?></span></button>
				</div>
			</div>

			<pre class="uilib-code code-scroll" data-uilib-modal-code><code></code></pre>
		</div>
	</div>
</div>
