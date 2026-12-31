<?php
/* Meldung wie auf der statischen Seite (deploy/meldungen.mjs, Vorlage einsatz-118-rosspfad). */
get_header();
while (have_posts()): the_post();
    $p = get_post();
    [$ressort, $ressortLabel] = ma21_ressort($p);
    $ort = ma21_ort($p);
    $url = get_permalink($p);
    $titel = get_the_title($p);
    $kicker = get_post_meta($p->ID, 'ma_kicker', true) ?: $ressortLabel;
    $b = ma21_bild($p);
    // Kasten „Das Wichtigste in Kürze“ (ma_facts) wird seit 04.10.2026 nicht mehr gezeigt (Wunsch des Auftraggebers); das Feld bleibt im Backend.
    $q_url = get_post_meta($p->ID, 'ma_source_url', true);
    $q_name = get_post_meta($p->ID, 'ma_source_publisher', true);
    $q_stand = get_post_meta($p->ID, 'ma_source_checked_at', true);
    $teilen = rawurlencode($url);
    $teilenText = rawurlencode($titel . ' ' . $url);
    // Bezahlte Beiträge tragen den Auftraggeber statt der Redaktion als Absender (21.13.0).
    $gesponsert = function_exists('ma_ist_gesponsert') && ma_ist_gesponsert($p);
    $von = $gesponsert ? (string) get_post_meta($p->ID, 'ma_gesponsert_von', true) : '';
    // Beitrag einer Firma mit Unternehmenskanal (21.18.0): Link zum Kanal.
    $firma = $gesponsert ? (int) get_post_meta($p->ID, 'ma_business_id', true) : 0;
    $kanal = $firma && get_post_status($firma) === 'publish' && function_exists('ma_business_kanal_url') ? ma_business_kanal_url($firma) : '';
    ?>
<article class="article" data-meldung="<?php echo esc_attr(substr(md5($p->post_name), 0, 12)); ?>">
<div class="article-head"><div class="shell">
  <nav class="crumbs" aria-label="Brotkrumen"><a href="<?php echo esc_url(home_url('/')); ?>">Start</a><span class="sep">›</span><?php if ($gesponsert): /* Firmenbeiträge stehen nur unter „Unternehmen“ (28.10.2026). */ ?><a href="<?php echo esc_url(home_url('/unternehmen/')); ?>">Unternehmen</a><?php else: ?><a href="<?php echo esc_url(home_url("/{$ressort}/")); ?>"><?php echo esc_html($ressortLabel); ?></a><?php endif; ?><?php if ($ort !== 'merzenich'): ?><span class="sep">›</span><a href="<?php echo esc_url(home_url("/ort/{$ort}/")); ?>"><?php echo esc_html(MA21_ORTE[$ort]); ?></a><?php endif; ?><span class="sep">›</span><span aria-current="page"><?php echo esc_html($titel); ?></span></nav>
  <div class="kick-row"><div class="location-line"><span class="location-brand">MERZENICH</span><?php if ($ort !== 'merzenich') echo ' · ' . esc_html(mb_strtoupper(MA21_ORTE[$ort])); ?></div><span class="kicker"><?php echo esc_html($kicker); ?></span></div>
  <h1><?php echo esc_html($titel); ?></h1>
  <?php if (has_excerpt()): ?><p class="dek"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
  <?php if ($gesponsert): ?><p class="gesponsert-hinweis"><span class="gesponsert"><?php echo esc_html(function_exists('ma_gesponsert_label') ? ma_gesponsert_label($p) : 'Anzeige · Gesponsert'); ?></span> <?php echo esc_html(function_exists('ma_gesponsert_hinweis') ? ma_gesponsert_hinweis($p) : 'Bezahlte Präsentation'); ?><?php echo $von !== '' && (string) get_post_meta($p->ID, 'ma_gesponsert_art', true) !== 'eigen' ? ' von ' . esc_html($von) : ''; ?>, kein redaktioneller Beitrag.<?php if ($kanal !== ''): ?> <a href="<?php echo esc_url($kanal); ?>">Zum Unternehmenskanal</a><?php endif; ?></p><?php endif; ?>
  <div class="byline">
    <?php // Autor (1.26.0): Person der Redaktion, Partner (Polizei, Gemeinde, Verein …) oder die Redaktion. ?>
    <?php $au = function_exists('ma_autor_von') ? ma_autor_von($p) : ['art' => 'redaktion', 'name' => 'Redaktion Merzenich Aktuell', 'funktion' => 'Lokalredaktion', 'url' => home_url('/redaktion/'), 'initialen' => 'MA', 'bio' => '']; ?>
    <span class="avatar" aria-hidden="true"><?php echo esc_html($gesponsert ? 'A' : $au['initialen']); ?></span>
    <?php if ($gesponsert): ?><span class="who"><b><?php echo esc_html($von !== '' ? $von : 'Auftraggeber'); ?></b><span>Anzeige · geprüft von der Redaktion</span></span>
    <?php else: ?><span class="who"><b><a href="<?php echo esc_url($au['url']); ?>" rel="author"><?php echo esc_html($au['name']); ?></a></b><span><?php echo esc_html($au['art'] === 'organisation' ? $au['funktion'] . ' · geprüft von der Redaktion' : $au['funktion']); ?></span></span><?php endif; ?>
    <span class="dates"><?php $nach = (string) get_post_meta($p->ID, 'ma_nachgetragen', true); if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $nach)): /* Nachgetragen (21.30.12): Tag des Ereignisses und echter Erscheinungstag. */ ?>Vom <time datetime="<?php echo esc_attr(get_the_date('Y-m-d', $p)); ?>"><?php echo esc_html(get_the_date('d.m.Y', $p)); ?></time> · nachgetragen am <time datetime="<?php echo esc_attr($nach); ?>"><?php echo esc_html(mysql2date('d.m.Y', $nach, false)); ?></time><?php else: ?>Veröffentlicht <?php echo ma21_zeit($p, true); endif; ?><?php $akt = (string) get_post_meta($p->ID, 'ma_aktualisiert', true); $aktT = $akt !== '' ? (int) mysql2date('U', $akt, false) - (int) (get_option('gmt_offset') * HOUR_IN_SECONDS) : 0; if ($aktT > (int) get_post_time('U', true, $p)): ?> · Aktualisiert <time datetime="<?php echo esc_attr(wp_date('c', $aktT)); ?>"><?php echo esc_html(wp_date('d.m.Y · H:i', $aktT)); ?> Uhr</time><?php endif; ?><br><span class="readtime"><?php echo ma21_lesezeit($p); ?> Min. Lesezeit</span></span>
  </div>
</div></div>
<div class="shell article-grid">
  <div class="article-body" data-readable>
  <?php if ($b):
      $hinweis = MA21_HINWEIS[$b['typ']] ?? '';
      $symbol = in_array($b['typ'], ['symbol', 'place'], true); ?>
    <figure class="art-figure<?php echo $symbol ? ' art-figure--symbol' : ''; ?><?php echo $b['typ'] === 'place' ? ' art-figure--ortsansicht' : ''; ?>"><div class="media"><?php echo ma21_img($b, MA21_SIZES['figur'], true); ?></div><figcaption><span><?php if ($hinweis): ?><span class="figure-badge"><?php echo esc_html($hinweis); ?></span> · <?php endif; ?><?php echo esc_html($b['alt']); ?><?php echo $symbol ? '. Kein Foto vom Ereignis.' : ''; ?></span><?php if ($b['credit']): ?><span>Bild: <?php echo esc_html($b['credit']); ?></span><?php endif; ?></figcaption></figure>
  <?php endif; ?>
    <div class="share" role="group" aria-label="Teilen">
    <a href="https://api.whatsapp.com/send?text=<?php echo $teilenText; ?>" target="_blank" rel="noopener" aria-label="Per WhatsApp teilen" class="wa"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 00-8.6 15.1L2 22l5.1-1.3A10 10 0 1012 2zm0 2a8 8 0 016.9 12.1l-.3.5.6 2.2-2.3-.6-.5.3A8 8 0 1112 4zm-3.2 4c-.2 0-.5.1-.7.4-.3.3-.8.9-.8 1.9 0 1 .7 2 .8 2.1.1.2 1.4 2.3 3.5 3.1 1.7.7 2.1.6 2.5.5.5 0 1.3-.6 1.5-1.1.2-.6.2-1 .1-1.1l-1.5-.7c-.2-.1-.4-.1-.5.1l-.6.8c-.1.1-.3.2-.5.1-.6-.3-1.2-.6-1.7-1.3-.5-.6-.7-1-.9-1.2-.1-.2 0-.3.1-.4l.4-.5c.1-.2.1-.3 0-.5L9.4 8.3c-.1-.2-.3-.3-.6-.3z"/></svg></a>
    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $teilen; ?>" target="_blank" rel="noopener" aria-label="Auf Facebook teilen"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 21v-7h2.4l.4-2.8h-2.8V9.4c0-.8.2-1.4 1.4-1.4h1.5V5.4c-.3 0-1.2-.1-2.2-.1-2.2 0-3.7 1.3-3.7 3.8v2.1H8.1V14h2.4v7h3z"/></svg></a>
    <a href="mailto:?subject=<?php echo rawurlencode($titel); ?>&amp;body=<?php echo $teilen; ?>" aria-label="Per E-Mail teilen"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18v14H3V5zm2 2v.5l7 4.2 7-4.2V7H5zm0 3v7h14v-7l-7 4.2L5 10z"/></svg></a>
    <button type="button" data-share aria-label="Link kopieren"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10.6 13.4a1 1 0 001.4 0l3.5-3.5a2.5 2.5 0 10-3.5-3.5l-1 1 1.4 1.4 1-1a.7.7 0 011 1l-3.5 3.5a1 1 0 000 1.1zm2.8-2.8a1 1 0 00-1.4 0l-3.5 3.5a2.5 2.5 0 103.5 3.5l1-1-1.4-1.4-1 1a.7.7 0 01-1-1l3.5-3.5a1 1 0 000-1.1z"/></svg></button>
    <span class="share-status" role="status" data-share-status></span>
    <button type="button" data-print aria-label="Drucken"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v5H6V3zm-2 6h16a2 2 0 012 2v6h-4v4H6v-4H2v-6a2 2 0 012-2zm4 6v4h8v-4H8z"/></svg></button>
  </div>
    <div class="prose"><?php the_content(); ?></div>
    <?php echo ma21_werbung('artikel'); ?>
  <?php /* Kasten „Quelle & Transparenz“ entfernt (Wunsch Luis Kummer 28.10.2026): Quellen stehen im Text, der Hinweis zur Arbeitsweise im Impressum. */ ?>
    <div class="tags"><?php foreach ((get_the_tags() ?: []) as $t) printf('<a href="%s" rel="tag">%s</a>', esc_url(get_tag_link($t)), esc_html($t->name));
      if ($ort !== 'merzenich') printf('<a href="%s" rel="tag">%s</a>', esc_url(home_url("/ort/{$ort}/")), esc_html(MA21_ORTE[$ort])); ?></div>
    <?php if ($gesponsert): ?><div class="author-box"><span class="avatar" aria-hidden="true">A</span><div class="b"><b>Anzeige<?php echo $von !== '' ? ' von ' . esc_html($von) : ''; ?></b><p>Für den Inhalt ist der Auftraggeber verantwortlich. Die Redaktion hat den Beitrag vor der Veröffentlichung geprüft und als Anzeige gekennzeichnet. <a href="<?php echo esc_url(home_url('/werben/')); ?>">Werben auf Merzenich Aktuell</a></p></div></div>
    <?php elseif ($au['art'] !== 'redaktion'): ?><div class="author-box"><span class="avatar" aria-hidden="true"><?php echo esc_html($au['initialen']); ?></span><div class="b"><b><a href="<?php echo esc_url($au['url']); ?>"><?php echo esc_html($au['name']); ?></a></b><p><?php echo esc_html($au['bio'] !== '' ? wp_trim_words($au['bio'], 40) : ($au['art'] === 'organisation' ? 'Mitteilung von ' . $au['name'] . '. Die Redaktion hat den Beitrag vor der Veröffentlichung geprüft.' : $au['funktion'] . ' bei Merzenich Aktuell.')); ?> <a href="<?php echo esc_url($au['url']); ?>">Alle Meldungen</a> · Kontakt: <a href="mailto:redaktion@merzenich-aktuell.de">redaktion@merzenich-aktuell.de</a></p></div></div>
    <?php else: ?><div class="author-box"><span class="avatar" aria-hidden="true">MA</span><div class="b"><b><a href="<?php echo esc_url(home_url('/redaktion/')); ?>">Redaktion Merzenich Aktuell</a></b><p>Die Redaktion prüft jede Meldung gegen die Originalquelle, dokumentiert Bildtyp und Bildcredit und ergänzt eigene Einordnung. Kontakt: <a href="mailto:redaktion@merzenich-aktuell.de">redaktion@merzenich-aktuell.de</a></p></div></div><?php endif; ?>
    <div class="cta-row"><a class="btn ghost" href="<?php echo esc_url(home_url('/meldung-senden/')); ?>">Hinweis zu dieser Meldung senden</a><a class="btn ghost" href="<?php echo esc_url(home_url('/korrekturen/')); ?>">Fehler melden</a></div>
    <?php if (comments_open() || get_comments_number()) comments_template(); ?>
  </div>
  <?php // Rechte Spalte nicht leer lassen (Vorführ-Check 15.10.2026): neueste Meldungen ohne diese. ?>
  <aside class="sidebar"><h2 class="sr-only">Weitere Inhalte</h2><?php echo ma21_liste_seitenspalte($p->ID); ?></aside>
</div>
</article>
<?php
    $weiter = get_posts(['post_type' => 'post', 'posts_per_page' => 3, 'post__not_in' => [$p->ID], 'category_name' => $ressort]);
    if ($weiter): ?>
<section class="section"><div class="shell"><div class="section-head"><div class="left"><span class="eyebrow">Weiterlesen</span><h2>Das passt zum Thema</h2></div><a class="more" href="<?php echo esc_url(home_url("/{$ressort}/")); ?>">Alle Meldungen</a></div><div class="cards-3">
<?php foreach ($weiter as $w) echo ma21_news_card($w); ?>
</div></div></section>
<?php endif;
endwhile;
get_footer();
