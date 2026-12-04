<?php
/**
 * Small illustration beside a service row, drawn in HTML and CSS.
 * Args: key (move, build, connect, rescue or care). Decorative only.
 *
 * @package elisa-dela-cruz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$key  = isset( $args['key'] ) ? $args['key'] : '';
$tick = '<i class="ok">✓</i>';
$wait = '<i class="wait"></i>';

switch ( $key ) :
	case 'move':
		?>
<div class="mini mini-migrate" aria-hidden="true">
  <div class="mig-head">
    <span class="box">WooCommerce<small>Magento · Wix · WordPress</small></span>
    <span class="flow"><b></b></span>
    <span class="box to">Shopify<small>new store</small></span>
  </div>
  <p class="mini-label">Migration checklist</p>
  <ul class="ticks">
    <li><?php echo $tick; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static. ?>Products and variants</li>
    <li><?php echo $tick; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static. ?>Customers and order history</li>
    <li><?php echo $tick; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static. ?>301 redirect map</li>
    <li><?php echo $tick; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static. ?>SEO checks</li>
    <li class="pending"><?php echo $wait; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static. ?>DNS and launch</li>
  </ul>
  <div class="bar"><span></span></div>
</div>
		<?php
		break;

	case 'build':
		?>
<div class="mini mini-browser" aria-hidden="true">
  <div class="chrome"><i></i><i></i><i></i><span>yourbrand.com</span></div>
  <div class="page">
    <div class="hero-blk"><b>Your next launch</b><s></s><s class="short"></s><em>Shop the range</em></div>
    <div class="cards"><span></span><span></span><span></span></div>
  </div>
  <div class="sections"><span>hero</span><span>collection</span><span>wine club</span><span>B2B</span></div>
</div>
		<?php
		break;

	case 'connect':
		?>
<div class="mini mini-hub" aria-hidden="true">
  <svg class="wires" viewBox="0 0 400 300" preserveAspectRatio="none" focusable="false">
    <path d="M200 150 L78 62"/><path d="M200 150 L322 62"/><path d="M200 150 L78 238"/><path d="M200 150 L322 238"/>
  </svg>
  <span class="core">Your site<small>Shopify · WordPress</small></span>
  <span class="node n1">HubSpot<small>leads and CRM</small></span>
  <span class="node n2">Klaviyo<small>email and SMS</small></span>
  <span class="node n3">Forms<small>enquiries</small></span>
  <span class="node n4">Orders<small>customers</small></span>
</div>
		<?php
		break;

	case 'rescue':
		?>
<div class="mini mini-term" aria-hidden="true">
  <div class="chrome"><i></i><i></i><i></i><span>~/rescue</span></div>
  <pre><span class="p">$</span> diagnose --site
<span class="g">✓</span> malware scan
<span class="g">✓</span> plugins and scripts audited
<span class="y">!</span> render-blocking scripts found
<span class="p">$</span> fix &amp;&amp; document
<span class="g">✓</span> fixed, with notes on what changed
<span class="p">$</span> <span class="cur"></span></pre>
</div>
		<?php
		break;

	case 'care':
		?>
<div class="mini mini-care" aria-hidden="true">
  <div class="care-head"><b>This month</b><span>one point of contact</span></div>
  <ul class="ticks">
    <li><?php echo $tick; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static. ?>Updates applied and tested</li>
    <li><?php echo $tick; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static. ?>Backups checked</li>
    <li><?php echo $tick; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static. ?>Speed and conversion check</li>
    <li class="pending"><?php echo $wait; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static. ?>New landing page with your team</li>
    <li class="pending"><?php echo $wait; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static. ?>Handover notes updated</li>
  </ul>
</div>
		<?php
		break;
endswitch;
