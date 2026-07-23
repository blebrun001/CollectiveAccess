<?php
print '<h1>New HD image request</h1>';
$fields = $this->getVar('contact_form_elements') ?: [];
print '<dl>';
foreach ($fields as $element => $options) {
	$value = $this->request->getParameter($element, pString);
	if ($value !== '') {
		print '<dt>'.htmlspecialchars($options['label'], ENT_QUOTES, 'UTF-8').'</dt>';
		print '<dd>'.nl2br(htmlspecialchars($value, ENT_QUOTES, 'UTF-8')).'</dd>';
	}
}
print '</dl>';
