<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function action_qualispip_lancer_audit_dist() {
	$securiser_action = charger_fonction('securiser_action', 'inc');
	$id_audit = (int) $securiser_action();

	if (!$id_audit) {
		return;
	}

	include_spip('inc/qualispip_service_audit');
	qualispip_lancer_audit_complet($id_audit);
}
