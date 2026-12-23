<?php
/** Page, the Replex mascot: a PDF page with a face. Its eyes follow the pointer. */
defined( 'ABSPATH' ) || exit;
?>
<svg class="mascot" viewBox="0 0 520 640" role="img" aria-label="<?php esc_attr_e( 'A smiling PDF page waving hello', 'replex' ); ?>">
	<g fill="none" stroke="#001294" stroke-width="24" stroke-linecap="round" stroke-linejoin="round">
		<path d="M205 520v82h-34"/><path d="M315 520v82h34"/>
		<path d="M110 350c-44 14-62 52-50 96"/>
		<path class="mascot__wave" d="M408 330c52-14 70-60 62-118"/>
	</g>
	<path fill="#fff" d="M134 50h186l100 100v346a40 40 0 0 1-40 40H134a40 40 0 0 1-40-40V90a40 40 0 0 1 40-40z"/>
	<path fill="#b9ccff" d="M320 50l100 100h-66a34 34 0 0 1-34-34z"/>
	<rect x="130" y="88" width="136" height="60" rx="18" fill="#ea0105"/>
	<text x="198" y="131" text-anchor="middle" font-family="Fredoka, sans-serif" font-weight="700" font-size="40" fill="#fff">PDF</text>
	<g class="mascot__eyes">
		<g fill="#fff" stroke="#001294" stroke-width="10"><ellipse cx="202" cy="250" rx="38" ry="46"/><ellipse cx="312" cy="250" rx="38" ry="46"/></g>
		<g class="mascot__pupils"><circle cx="206" cy="254" r="21" fill="#001294"/><circle cx="308" cy="254" r="21" fill="#001294"/><circle cx="213" cy="246" r="7" fill="#fff"/><circle cx="315" cy="246" r="7" fill="#fff"/></g>
	</g>
	<circle cx="146" cy="322" r="22" fill="#ffc4c4"/><circle cx="368" cy="322" r="22" fill="#ffc4c4"/>
	<path fill="#001294" d="M196 322h122c6 0 10 5 9 11-7 40-35 63-70 63s-63-23-70-63c-1-6 3-11 9-11z"/>
	<path fill="#ea0105" d="M216 376c9-14 24-21 41-21s32 7 41 21c-11 13-25 20-41 20s-30-7-41-20z"/>
	<g fill="#dbe6ff"><rect x="136" y="432" width="242" height="18" rx="9"/><rect x="136" y="468" width="168" height="18" rx="9"/></g>
</svg>
