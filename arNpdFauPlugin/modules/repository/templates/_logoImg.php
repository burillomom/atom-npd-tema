<?php
  // Logo da entidade (clara e, se existir, escura) com a versão do arquivo no
  // endereço, para o Cloudflare não entregar uma logo antiga.
  $confUrl = '/uploads/r/'.$slug.'/conf/';
  $confDir = sfConfig::get('sf_upload_dir').'/r/'.$slug.'/conf/';
  $hasDark = is_readable($confDir.'logo-dark.png');
?>
<img class="<?php echo $class; ?> npd-repo-logo<?php echo $hasDark ? ' logo-light' : ''; ?>" src="<?php echo $confUrl; ?>logo.png?v=<?php echo @filemtime($confDir.'logo.png') ?: 1; ?>" alt="<?php echo $alt; ?>"<?php echo isset($width) ? ' width="'.$width.'"' : ''; ?>>
<?php if ($hasDark) { ?>
  <img class="<?php echo $class; ?> npd-repo-logo logo-dark" src="<?php echo $confUrl; ?>logo-dark.png?v=<?php echo filemtime($confDir.'logo-dark.png'); ?>" alt="<?php echo $alt; ?>"<?php echo isset($width) ? ' width="'.$width.'"' : ''; ?>>
<?php } ?>
