<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function qualispip_autoriser() {
}

function autoriser_qualispip_menu_dist($faire, $type, $id, $qui, $opt) {
	return autoriser('webmestre') || (($qui['statut'] ?? '') === '0minirezo');
}

function autoriser_qualispip_voir_dist($faire, $type, $id, $qui, $opt) {
	return autoriser('webmestre') || (($qui['statut'] ?? '') === '0minirezo');
}

function autoriser_qualispip_configurer_dist($faire, $type, $id, $qui, $opt) {
	return autoriser('webmestre');
}

function qualispip_taches_generales_cron($taches) {
	$taches['qualispip_planifier_audits'] = 24 * 3600;
	$taches['qualispip_purger_historique'] = 24 * 3600;

	return $taches;
}

function qualispip_insert_head_css($flux) {
	if (test_espace_prive()) {
		$css = find_in_path('prive/styles/qualispip_prive.css');
		if ($css) {
			$flux .= '<link rel="stylesheet" href="' . direction_css($css) . '" type="text/css" media="all" />';
		}
	}
	return $flux;
}

function qualispip_insert_head($flux) {
	return $flux;
}
