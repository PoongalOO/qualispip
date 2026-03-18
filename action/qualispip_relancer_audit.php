<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function action_qualispip_relancer_audit_dist() {
	$securiser_action = charger_fonction('securiser_action', 'inc');
	$id_audit_source = (int) $securiser_action();

	include_spip('base/abstract_sql');
	include_spip('inc/qualispip_service_audit');

	$source = sql_fetsel('*', 'spip_qualispip_audits', 'id_audit=' . $id_audit_source);
	if (!$source) {
		return;
	}

	$id_nouvel_audit = sql_insertq('spip_qualispip_audits', [
		'titre' => $source['titre'] . ' (relance)',
		'description' => $source['description'],
		'statut' => 'en_attente',
		'portee_type' => $source['portee_type'],
		'portee_config' => $source['portee_config'],
		'date_creation' => date('Y-m-d H:i:s'),
		'id_auteur' => (int) ($GLOBALS['visiteur_session']['id_auteur'] ?? 0),
		'version_plugin' => '0.4.0',
		'version_referentiels' => $source['version_referentiels'],
		'config_snapshot' => $source['config_snapshot'],
		'referentiels_snapshot' => $source['referentiels_snapshot'],
	]);

	qualispip_lancer_audit_complet((int) $id_nouvel_audit);
}
