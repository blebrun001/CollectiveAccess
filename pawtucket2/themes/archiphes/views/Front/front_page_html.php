<?php
MetaTagManager::setWindowTitle('Archiphes');
$access_values = caGetUserAccessValues($this->request);
$featured_idnos = ['REDACTED', 'REDACTED', 'REDACTED'];
?>
<section class="archiphes-hero">
	<h1>Explore the IPHES-CERCA photographic archive</h1>
	<p>Archiphes provides access to the photographic collections of IPHES-CERCA, documenting archaeological research, fieldwork and scientific heritage.</p>
	<form class="archiphes-primary-search" role="search" action="<?= caNavUrl($this->request, '', 'MultiSearch', 'Index'); ?>">
		<label class="sr-only" for="homeSearchInput">Search the archive</label>
		<div class="input-group input-group-lg">
			<input type="search" class="form-control" id="homeSearchInput" name="search" placeholder="Search the photographic archive" autocomplete="off">
			<span class="input-group-btn"><button class="btn btn-default" type="submit">Search</button></span>
		</div>
	</form>
</section>

<section class="archiphes-featured" aria-labelledby="featured-heading">
	<div class="row">
		<div class="col-sm-8">
			<h2 id="featured-heading">Atapuerca Archive</h2>
			<p>A selection of photographs documenting excavation areas, fieldwork and archaeological materials at Atapuerca.</p>
		</div>
		<div class="col-sm-4 text-right archiphes-featured-action">
			<a class="btn btn-default" href="<?= caNavUrl($this->request, '', 'MultiSearch', 'Index', ['search' => 'Atapuerca']); ?>">Explore the collection</a>
		</div>
	</div>
	<div class="row archiphes-featured-grid">
<?php foreach ($featured_idnos as $idno):
	$t_object = ca_objects::find(['idno' => $idno, 'deleted' => 0], ['returnAs' => 'firstModelInstance']);
	if (!$t_object) { continue; }
	$image = $t_object->get('ca_object_representations.media.medium', ['checkAccess' => $access_values]);
	$title = $t_object->get('ca_objects.preferred_labels.name');
?>
		<div class="col-sm-4">
			<article class="archiphes-card">
				<a href="<?= caNavUrl($this->request, '', 'Detail', 'objects/'.$t_object->getPrimaryKey()); ?>" class="archiphes-card-image"><?= $image; ?></a>
				<h3><a href="<?= caNavUrl($this->request, '', 'Detail', 'objects/'.$t_object->getPrimaryKey()); ?>"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></a></h3>
				<p class="text-muted"><?= htmlspecialchars($idno, ENT_QUOTES, 'UTF-8'); ?></p>
			</article>
		</div>
<?php endforeach; ?>
	</div>
</section>
