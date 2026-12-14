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
$field_error_messages = [
	'name' => 'Please enter your name.',
	'email' => 'Please enter a valid email address.',
	'intended_use' => 'Please describe the intended use.',
	'terms' => 'You must accept the IPHES-CERCA conditions of use.',
	'security' => 'Please answer the security question correctly.',
];
$error_attributes = static function (string $field) use ($errors): string {
	if (empty($errors[$field])) {
		return '';
	}
	return ' aria-invalid="true" aria-describedby="'.$field.'Error"';
};
$field_error = static function (string $field) use ($errors, $field_error_messages): string {
	if (empty($errors[$field])) {
		return '';
	}
	return '<p class="help-block archiphes-field-error" id="'.$field.'Error">'
		.htmlspecialchars($field_error_messages[$field], ENT_QUOTES, 'UTF-8')
		.'</p>';
};
?>
	<div class="row archiphes-request-form">
		<div class="col-md-8 col-md-offset-2">
			<h1>Request an image</h1>
			<?php if (!empty($errors['display_errors'])): ?>
				<div class="alert alert-danger archiphes-error-summary" id="archiphesFormErrors" role="alert" tabindex="-1">
					<h2>There is a problem with your request</h2>
					<ul>
						<?php foreach ($errors['display_errors'] as $error): ?>
							<li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<script>
				jQuery(function () {
					document.getElementById('archiphesFormErrors').focus();
				});
				</script>
			<?php endif; ?>
		<?php if ($item && $item->isLoaded()): ?>
			<div class="well">
				<strong><?= htmlspecialchars($itemTitle, ENT_QUOTES, 'UTF-8'); ?></strong><br>
				Identifier: <?= htmlspecialchars($itemId, ENT_QUOTES, 'UTF-8'); ?>
			</div>
		<?php endif; ?>
		<p>In this local test, the request is captured for review. No email is sent. The intended recipient is <strong>mguillen@iphes.cat</strong>.</p>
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
						<input class="form-control" id="name" name="name" autocomplete="name" required value="{{{name}}}"<?= $error_attributes('name'); ?>>
						<?= $field_error('name'); ?>
					</div>
					<div class="col-sm-6 form-group<?= !empty($errors['email']) ? ' has-error' : ''; ?>">
						<label for="email">Email address *</label>
						<input class="form-control" id="email" name="email" type="email" autocomplete="email" required value="{{{email}}}"<?= $error_attributes('email'); ?>>
						<?= $field_error('email'); ?>
					</div>
				</div>
				<div class="form-group">
					<label for="institution">Institution</label>
					<input class="form-control" id="institution" name="institution" autocomplete="organization" value="{{{institution}}}">
				</div>
				<div class="form-group<?= !empty($errors['intended_use']) ? ' has-error' : ''; ?>">
					<label for="intended_use">Intended use *</label>
					<textarea class="form-control" id="intended_use" name="intended_use" rows="4" required<?= $error_attributes('intended_use'); ?>>{{{intended_use}}}</textarea>
					<?= $field_error('intended_use'); ?>
				</div>
			<div class="form-group">
				<label for="message">Additional information</label>
				<textarea class="form-control" id="message" name="message" rows="3">{{{message}}}</textarea>
				</div>
				<div class="form-group<?= !empty($errors['terms']) ? ' has-error' : ''; ?>">
					<label class="archiphes-checkbox-label" for="terms">
						<input type="checkbox" id="terms" name="terms" value="Yes" required<?= $error_attributes('terms'); ?>>
						<span>I accept the <a href="https://www.iphes.cat/use-conditions">IPHES-CERCA conditions of use</a>. *</span>
					</label>
					<?= $field_error('terms'); ?>
				</div>
				<div class="form-group<?= !empty($errors['security']) ? ' has-error' : ''; ?>">
					<label for="security">Security question: <?= $number1; ?> + <?= $number2; ?> = *</label>
					<input class="form-control archiphes-security-answer" id="security" name="security" inputmode="numeric" pattern="[0-9]*" required<?= $error_attributes('security'); ?>>
					<input type="hidden" name="sum" value="<?= $sum; ?>">
					<?= $field_error('security'); ?>
				</div>
			<button class="btn btn-primary" type="submit">Send request</button>
		</form>
	</div>
</div>
