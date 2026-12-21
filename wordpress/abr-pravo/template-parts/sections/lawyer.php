<?php
/**
 * юрист
 */
?>
<section class="section section_mint" id="lawyer" aria-labelledby="lawyer-title">
  <div class="container lawyer">
    <figure class="portrait" data-reveal>
      <svg viewBox="0 0 240 240" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Эмблема: весы правосудия и надпись «Ваш юрист»" focusable="false">
        <circle class="emblem__line" cx="120" cy="120" r="113" fill="none" stroke-width="1.8"/>
        <circle class="emblem__line emblem__soft" cx="120" cy="120" r="107" fill="none" stroke-width="1"/>
        <circle class="emblem__line" cx="120" cy="120" r="73" fill="none" stroke-width="1.6"/>
        <path id="em3-top" d="M33 120A87 87 0 0 1 207 120" fill="none"/>
        <path id="em3-bot" d="M20 120A100 100 0 0 0 220 120" fill="none"/>
        <text class="emblem__text" font-size="17" letter-spacing="4.6"><textPath href="#em3-top" startOffset="50%" text-anchor="middle">ВАШ ЮРИСТ</textPath></text>
        <text class="emblem__text emblem__text_soft" font-size="12" letter-spacing="4.5"><textPath href="#em3-bot" startOffset="50%" text-anchor="middle">АБР ПРАВО · ОМСК</textPath></text>
        <circle class="emblem__dot" cx="27" cy="120" r="2.6"/><circle class="emblem__dot" cx="213" cy="120" r="2.6"/>
        <g class="emblem__line" transform="translate(66 70) scale(0.9)" stroke-width="2.8" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="60" cy="13" r="4.2"/>
          <path d="M60 17.5V103"/>
          <path d="M16 35Q60 22 104 35"/>
          <circle cx="60" cy="29" r="3.2"/>
          <circle cx="16" cy="35" r="3"/><circle cx="104" cy="35" r="3"/>
          <path d="M16 38L4 76M16 38L28 76M104 38L92 76M104 38L116 76"/>
          <path class="emblem__pan" d="M1 76H31Q29 89 16 89Q3 89 1 76Z"/>
          <path class="emblem__pan" d="M89 76H119Q117 89 104 89Q91 89 89 76Z"/>
          <path d="M42 112Q42 103 51 103H69Q78 103 78 112Z"/>
        </g>
      </svg>
      <figcaption class="portrait__caption">
        <b><?php echo abr_home_text( 'lawyer_name' ); ?></b>
        <span><?php echo abr_home_text( 'lawyer_role' ); ?></span>
      </figcaption>
    </figure>
    <div class="lawyer__text" data-reveal style="--d:100">
      <span class="eyebrow eyebrow_num"><b>05</b>Кто ведёт ваше дело</span>
      <h2 class="h2" id="lawyer-title"><?php echo abr_home_text( 'lawyer_title' ); ?></h2>
      <p class="lead"><?php echo abr_home_text( 'lawyer_lead' ); ?></p>
      <ul class="facts">
        <?php foreach ( abr_lines( abr_home( 'lawyer_facts' ) ) as $abr_fact ) : ?>
          <li><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg><?php echo esc_html( $abr_fact ); ?></li>
        <?php endforeach; ?>
      </ul>
      <ul class="quotes">
        <?php foreach ( abr_home_rows( 'lawyer_quotes' ) as $abr_quote ) : ?>
          <li>
            <p><?php echo esc_html( $abr_quote[0] ); ?></p>
            <span><?php echo esc_html( $abr_quote[1] ); ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
