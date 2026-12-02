<?php use_helper('Text'); ?>

<?php if ($resource->existsLogo()) { ?>
  <?php
    // Versão no endereço: evita que o Cloudflare entregue uma logo antiga
    $logoFile = $resource->getLogoPath(true);
    $logoUrl = $resource->getLogoPath().'?v='.(@filemtime($logoFile) ?: 1);

    // Versão escura opcional: logo-dark.png na mesma pasta da logo
    $darkFile = dirname($logoFile).'/logo-dark.png';
    $darkUrl = is_readable($darkFile) ? dirname($resource->getLogoPath()).'/logo-dark.png?v='.filemtime($darkFile) : null;

    $logoAlt = __('Go to %1%', ['%1%' => truncate_text(strip_markdown($resource), 100)]);
  ?>
  <div class="repository-logo npd-repository-logo mb-3 mx-auto">
    <a class="text-decoration-none" href="<?php echo url_for([$resource, 'module' => 'repository']); ?>">
      <img class="img-fluid<?php echo $darkUrl ? ' logo-light' : ''; ?>" src="<?php echo $logoUrl; ?>" alt="<?php echo $logoAlt; ?>">
      <?php if ($darkUrl) { ?>
        <img class="img-fluid logo-dark" src="<?php echo $darkUrl; ?>" alt="<?php echo $logoAlt; ?>">
      <?php } ?>
    </a>
  </div>
<?php } else { ?>
  <div class="repository-logo-text mb-3">
    <a class="text-decoration-none" href="<?php echo url_for([$resource, 'module' => 'repository']); ?>">
      <h2 class="h4 p-2 text-muted text-start border border-4 shadow-sm bg-white mx-auto">
        <?php echo render_title($resource); ?>
      </h2>
    </a>
  </div>
<?php } ?>
