<?php
print "New HD image request\n\n";
$fields = $this->getVar('contact_form_elements') ?: [];
foreach ($fields as $element => $options) {
	$value = $this->request->getParameter($element, pString);
	if ($value !== '') {
		print $options['label'].": ".$value."\n\n";
	}
}
