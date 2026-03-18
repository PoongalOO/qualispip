<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function genie_qualispip_planifier_audits_dist($t) {
	include_spip('base/abstract_sql');
	include_spip('inc/qualispip_service_audit');

	$audits = sql_allfetsel(
		'id_audit',
		'spip_qualispip_audits',
		'statut=' . sql_quote('en_attente'),
		'',
		'date_creation ASC',
		'0,5'
	);

	foreach ($audits as $audit) {
		qualispip_lancer_audit_complet((int) $audit['id_audit']);
	}

	return 1;
}
