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
		<nav class="navbar navbar-default archiphes-navbar" role="navigation">
			<div class="container menuBar">
				<div class="navbar-header">
					<a class="navbar-brand archiphes-brand" href="<?= caNavUrl($this->request, '', 'Front', 'Index'); ?>">
						<span class="archiphes-title">Archiphes</span>
						<span class="archiphes-subtitle">Archive Photographic Collection of IPHES-CERCA</span>
					</a>
				</div>
				<div class="collapse navbar-collapse">
					<form class="navbar-form navbar-right archiphes-header-search" role="search" action="<?= caNavUrl($this->request, '', 'MultiSearch', 'Index'); ?>" aria-label="Search the archive">
						<div class="formOutline">
							<div class="form-group">
								<label class="sr-only" for="headerSearchInput">Search the archive</label>
								<input type="search" class="form-control" id="headerSearchInput" placeholder="Search the archive" name="search" autocomplete="off">
							</div>
							<button type="submit" class="btn-search" aria-label="Submit search"><span class="glyphicon glyphicon-search"></span></button>
						</div>
					</form>
					<ul class="nav navbar-nav navbar-right menuItems" role="list" aria-label="Primary navigation">
						<li <?= ($controller === 'Front') ? 'class="active"' : ''; ?>><?= caNavLink($this->request, 'Home', '', '', 'Front', 'Index'); ?></li>
						<li <?= ($controller === 'MultiSearch') ? 'class="active"' : ''; ?>><?= caNavLink($this->request, 'Search', '', '', 'MultiSearch', 'Index', ['reset' => 1]); ?></li>
						<li <?= ($controller === 'About') ? 'class="active"' : ''; ?>><?= caNavLink($this->request, 'About', '', '', 'About', 'Index'); ?></li>
						<?php if ($this->request->isLoggedIn()): ?>
							<li><?= caNavLink($this->request, 'Log out', '', '', 'LoginReg', 'Logout'); ?></li>
						<?php else: ?>
							<li <?= ($controller === 'LoginReg') ? 'class="active"' : ''; ?>><?= caNavLink($this->request, 'Member login', '', '', 'LoginReg', 'LoginForm'); ?></li>
						<?php endif; ?>
					</ul>
				</div>
			</div>
		</nav>
		<div class="container"><div class="row"><div class="col-xs-12">
			<div role="main" id="main"><div id="pageArea" <?= caGetPageCSSClasses(); ?>>
