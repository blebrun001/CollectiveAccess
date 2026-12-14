<?php
$controller = $this->request->getController();
$assets = AssetLoadManager::getLoadHTML($this->request);
$theme_css_path = __CA_THEME_DIR__.'/assets/pawtucket/css/theme.css';
if (file_exists($theme_css_path)) {
	$theme_css_url = '/themes/'.__CA_THEME__.'/assets/pawtucket/css/theme.css';
	$assets = str_replace($theme_css_url, $theme_css_url.'?v='.filemtime($theme_css_path), $assets);
}
?><!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
		<?= MetaTagManager::getHTML(); ?>
		<?= $assets; ?>
		<title><?= MetaTagManager::getWindowTitle() ?: $this->request->config->get('app_display_name'); ?></title>
	</head>
	<body>
		<div id="skipNavigation"><a href="#main">Skip to main content</a></div>
			<nav class="navbar navbar-default archiphes-navbar" aria-label="Primary navigation">
				<div class="container menuBar">
					<div class="navbar-header">
						<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#archiphesPrimaryNavigation" aria-expanded="false" aria-controls="archiphesPrimaryNavigation">
							<span class="sr-only">Toggle primary navigation</span>
							<span class="icon-bar" aria-hidden="true"></span>
							<span class="icon-bar" aria-hidden="true"></span>
							<span class="icon-bar" aria-hidden="true"></span>
						</button>
						<a class="navbar-brand archiphes-brand" href="<?= caNavUrl($this->request, '', 'Front', 'Index'); ?>">
							<img class="archiphes-institution-logo" src="/themes/<?= htmlspecialchars(__CA_THEME__, ENT_QUOTES, 'UTF-8'); ?>/assets/pawtucket/graphics/iphes-dark.png" alt="" width="3370" height="1700">
							<span class="archiphes-brand-text">
								<span class="archiphes-title">Archiphes</span>
								<span class="archiphes-subtitle">Archive Photographic Collection of IPHES-CERCA</span>
							</span>
						</a>
					</div>
					<div class="collapse navbar-collapse" id="archiphesPrimaryNavigation">
						<ul class="nav navbar-nav menuItems" role="list" aria-label="Primary navigation">
							<li <?= ($controller === 'Front') ? 'class="active"' : ''; ?>><a href="<?= caNavUrl($this->request, '', 'Front', 'Index'); ?>"<?= ($controller === 'Front') ? ' aria-current="page"' : ''; ?>>Home</a></li>
							<li <?= ($controller === 'MultiSearch') ? 'class="active"' : ''; ?>><a href="<?= caNavUrl($this->request, '', 'MultiSearch', 'Index', ['reset' => 1]); ?>"<?= ($controller === 'MultiSearch') ? ' aria-current="page"' : ''; ?>>Search</a></li>
							<li <?= ($controller === 'About') ? 'class="active"' : ''; ?>><a href="<?= caNavUrl($this->request, '', 'About', 'Index'); ?>"<?= ($controller === 'About') ? ' aria-current="page"' : ''; ?>>About</a></li>

						</ul>
						<form class="navbar-form archiphes-header-search" role="search" action="<?= caNavUrl($this->request, '', 'MultiSearch', 'Index'); ?>" aria-label="Search the archive">
							<div class="formOutline">
								<div class="form-group">
									<label class="sr-only" for="headerSearchInput">Search the archive</label>
									<input type="search" class="form-control" id="headerSearchInput" placeholder="Search the archive" name="search" autocomplete="off">
								</div>
								<button type="submit" class="btn-search" aria-label="Submit search"><span class="glyphicon glyphicon-search"></span></button>
							</div>
						</form>
				</div>
			</div>
			</nav>
			<script>
			jQuery(function () {
				var navigation = jQuery('#archiphesPrimaryNavigation');
				var toggle = jQuery('[aria-controls="archiphesPrimaryNavigation"]');
				navigation.on('show.bs.collapse', function () {
					toggle.attr('aria-expanded', 'true');
				});
				navigation.on('hide.bs.collapse', function () {
					toggle.attr('aria-expanded', 'false');
				});
			});
			</script>
			<div class="container archiphes-main"><div class="row"><div class="col-xs-12">
				<div role="main" id="main"><div id="pageArea" <?= caGetPageCSSClasses(); ?>>
