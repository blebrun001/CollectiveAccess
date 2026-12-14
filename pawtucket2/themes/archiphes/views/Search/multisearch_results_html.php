<?php
$results = $this->getVar('results');
$reset = (bool)$this->request->getParameter('reset', pInteger);
$search = $reset ? '' : trim((string)$this->getVar('search'));
$search_for_display = trim((string)$this->getVar('searchForDisplay'));
$result_count = (int)($results['_info_']['totalCount'] ?? 0);
MetaTagManager::setWindowTitle($search ? 'Archiphes: Search results' : 'Archiphes: Search');
?>
<section class="archiphes-search-page">
<?php if ($search === ''): ?>
	<div class="archiphes-search-intro">
		<h1>Search the archive</h1>
		<form class="archiphes-primary-search" role="search" action="<?= caNavUrl($this->request, '', 'MultiSearch', 'Index'); ?>">
			<label class="sr-only" for="archiveSearchInput">Search the archive</label>
			<div class="input-group input-group-lg">
				<input type="search" class="form-control" id="archiveSearchInput" name="search" placeholder="Search the photographic archive" autofocus>
				<span class="input-group-btn"><button class="btn btn-default" type="submit">Search</button></span>
			</div>
		</form>
	</div>
<?php else: ?>
	<h1><?php if ($search === '*'): ?>All photographs<?php else: ?>Search results for “<?= htmlspecialchars($search_for_display ?: $search, ENT_QUOTES, 'UTF-8'); ?>”<?php endif; ?></h1>
	<form class="archiphes-results-search" role="search" action="<?= caNavUrl($this->request, '', 'MultiSearch', 'Index'); ?>">
		<label class="sr-only" for="resultsSearchInput">Search the archive</label>
		<div class="input-group">
			<input type="search" class="form-control" id="resultsSearchInput" name="search" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
			<span class="input-group-btn"><button class="btn btn-default" type="submit">Search</button></span>
		</div>
	</form>
<?php if ($result_count > 0): ?>
	<p class="archiphes-result-count"><?= $result_count; ?> <?= $result_count === 1 ? 'photograph' : 'photographs'; ?></p>
	<?php foreach ($this->getVar('blockNames') as $block):
		if (empty($results[$block]['count'])) { continue; }
		print $results[$block]['html'];
	endforeach; ?>
<?php else: ?>
	<div class="alert alert-info archiphes-no-results">No photographs found. Try another search.</div>
<?php endif; ?>
<?php endif; ?>
</section>
