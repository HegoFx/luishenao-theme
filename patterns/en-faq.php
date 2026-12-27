<?php
/**
 * Title: FAQ
 * Slug: luishenao/en-faq
 * Categories: lh-home, lh-secciones
 * Description: Las 11 preguntas del copy v2 (cadena de eliminación). Cada respuesta cierra con un enlace al formulario.
 */
$lh_o   = lh_offer();
$lh_sms = $lh_o['sms_note']['en'] ? ' ' . $lh_o['sms_note']['en'] : '';
$lh_go  = '#book';
$lh_faq = array(
	array( 'How does it work, and how is it different from what I already tried?', 'Homeowners fill out a short form before they reach you: zone, product and budget. Then the system follows up automatically until the estimate is booked, and I measure every dollar to that point. Generic ads talk to everyone. This one talks to homeowners in your zone. Does that make sense?', 'that\'s also why you hear back faster from people who are ready.' ),
	array( 'Who am I talking to?', 'Me. I work alone, so you talk to me directly. No account manager in between.', 'it\'s also why I take a limited number of businesses.' ),
	array( 'What does the {price} cover, and how long is the agreement?', 'It covers the system, the follow-up, your calendar and board, {ads} new ads a month (2 images, 1 carousel, 1 video), a check of the numbers every 7 to 10 days and a monthly report. The agreement is {months} months to start, then it renews for {months} more. No month-to-month and no discounts.', 'the founder rate is for the first {spots_total} businesses only.' ),
	array( 'Who pays for the ads, and how much?', 'You do, directly to Meta, from your own ad account. The ad budget is {budget} a month. It never goes through me.', 'we talk through the details on the call, based on your zone.' ),
	array( 'Is there any extra fee for the automations?', 'Yes. The tools that schedule your appointments and follow up on your proposals have usage costs, like text messages. You pay those directly to the platform.', null ),
	array( 'Is the follow-up automatic, and when does it start?', 'Yes. After up to 6 messages in 7 days, if the homeowner hasn\'t answered, it passes to you. Expect your full system working in about {impl_days} days. That\'s what I\'m aiming for, not the guarantee: the guarantee is ads live in {impl_days} days. Registering your text messages with the carriers takes about one business week.' . $lh_sms . '', null ),
	array( 'What is a pre-qualified homeowner?', 'Someone who owns the home, lives in your zone, filled out the full form with the product and the budget to install it, and whose phone and email check out (the phone receives the message and the email doesn\'t bounce). The minimum budget is set with you per product.', null ),
	array( 'Who owns the CRM?', 'You, the first year, even if you cancel. You take your contacts, ads, creatives and automation template. See guarantee 3.', null ),
	array( 'When will I see results?', 'The first weeks the system is learning. I review the numbers every 7 to 10 days and adjust.', null ),
	array( 'Do you work with franchises or with my competitors?', 'Not franchises. And not with another closet business within {zone} miles of yours while you\'re active.', null ),
	array( 'What if it doesn\'t work?', 'That\'s what the guarantees are for. If your ads aren\'t live in {impl_days} days, you get your first month back. If fewer than {guar_home} pre-qualified homeowners reach you in {guar_days} days, your third month of service is free. Conditions are in the guarantees section.', null ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"faq","className":"lh-sec lh-faq"} -->
<section id="faq" class="wp-block-group alignfull lh-sec lh-faq"><!-- wp:group {"className":"lh-wrap lh-faq-grid"} -->
<div class="wp-block-group lh-wrap lh-faq-grid"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-label lh-r"} -->
<p class="is-style-label lh-r">FAQ</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">What owners <em>ask me.</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-faq-list"} -->
<div class="wp-block-group lh-faq-list"><?php foreach ( $lh_faq as $q ) : ?><!-- wp:details {"className":"lh-r"} -->
<details class="wp-block-details lh-r"><summary><?php echo esc_html( lh_f( $q[0] ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( lh_f( $q[1] ) ); ?><?php if ( $q[2] ) : ?> By the way, <?php echo esc_html( lh_f( $q[2] ) ); ?><?php endif; ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"lh-faq-go"} -->
<p class="lh-faq-go"><a href="<?php echo esc_attr( $lh_go ); ?>">Ready? Request a short call</a></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
