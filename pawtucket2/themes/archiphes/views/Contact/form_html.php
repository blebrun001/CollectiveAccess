<?php
$config = caGetContactConfig();
$errors = $this->getVar('errors') ?: [];
$number1 = random_int(1, 10);
$number2 = random_int(1, 10);
$sum = $number1 + $number2;
$id = $this->request->getParameter('id', pInteger);
$table = $this->request->getParameter('table', pString);
$item = ($id && $table === 'ca_objects') ? new ca_objects($id) : null;
$itemTitle = ($item && $item->isLoaded()) ? $item->get('ca_objects.preferred_labels.name') : '';
$itemId = ($item && $item->isLoaded()) ? $item->get('ca_objects.idno') : '';
$itemURL = ($item && $item->isLoaded())
	? $this->request->config->get('site_host').caDetailUrl($this->request, 'ca_objects', $id)
	: '';
?>
<div class="row archiphes-request-form">
	<div class="col-md-8 col-md-offset-2">
		<h1>Request the HD image</h1>
		<?php if (!empty($errors['display_errors'])): ?>
			<div class="alert alert-danger"><?= implode('<br>', array_map('htmlspecialchars', $errors['display_errors'])); ?></div>
		<?php endif; ?>
		<?php if ($item && $item->isLoaded()): ?>
			<div class="well">
				<strong><?= htmlspecialchars($itemTitle, ENT_QUOTES, 'UTF-8'); ?></strong><br>
				Identifier: <?= htmlspecialchars($itemId, ENT_QUOTES, 'UTF-8'); ?>
			</div>
		<?php endif; ?>
		<p>The request will be sent to <strong>archiphes@iphes.cat</strong>. The ArchIPHES team will reply by email.</p>
		<form action="<?= caNavUrl($this->request, '', 'Contact', 'Send'); ?>" method="post">
			<input type="hidden" name="csrfToken" value="<?= caGenerateCSRFToken($this->request); ?>">
			<input type="hidden" name="itemTitle" value="<?= htmlspecialchars($itemTitle, ENT_QUOTES, 'UTF-8'); ?>">
			<input type="hidden" name="itemId" value="<?= htmlspecialchars($itemId, ENT_QUOTES, 'UTF-8'); ?>">
			<input type="hidden" name="itemURL" value="<?= htmlspecialchars($itemURL, ENT_QUOTES, 'UTF-8'); ?>">
			<input type="hidden" name="id" value="<?= (int)$id; ?>">
			<input type="hidden" name="table" value="ca_objects">
			<div class="row">
				<div class="col-sm-6 form-group<?= !empty($errors['name']) ? ' has-error' : ''; ?>">
					<label for="name">Name *</label>
					<input class="form-control" id="name" name="name" required value="{{{name}}}">
				</div>
				<div class="col-sm-6 form-group<?= !empty($errors['email']) ? ' has-error' : ''; ?>">
					<label for="email">Email address *</label>
					<input class="form-control" id="email" name="email" type="email" required value="{{{email}}}">
				</div>
			</div>
			<div class="form-group">
				<label for="institution">Institution</label>
				<input class="form-control" id="institution" name="institution" value="{{{institution}}}">
			</div>
			<div class="form-group<?= !empty($errors['intended_use']) ? ' has-error' : ''; ?>">
				<label for="intended_use">Intended use *</label>
				<textarea class="form-control" id="intended_use" name="intended_use" rows="4" required>{{{intended_use}}}</textarea>
			</div>
			<div class="form-group">
				<label for="message">Additional information</label>
				<textarea class="form-control" id="message" name="message" rows="3">{{{message}}}</textarea>
			</div>
			<div class="form-group<?= !empty($errors['terms']) ? ' has-error' : ''; ?>">
				<label>
					<input type="checkbox" name="terms" value="Yes" required>
					I accept the IPHES-CERCA conditions of use. *
				</label>
			</div>
			<div class="form-group<?= !empty($errors['security']) ? ' has-error' : ''; ?>">
				<label for="security">Security question: <?= $number1; ?> + <?= $number2; ?> = *</label>
				<input class="form-control archiphes-security-answer" id="security" name="security" inputmode="numeric" required>
				<input type="hidden" name="sum" value="<?= $sum; ?>">
			</div>
			<button class="btn btn-primary" type="submit">Send request</button>
		</form>
	</div>
</div>
