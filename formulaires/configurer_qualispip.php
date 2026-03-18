<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function formulaires_configurer_qualispip_charger_dist() {
	include_spip('inc/config');

	return [
		'qualispip_url_racine' => lire_config('qualispip/url_racine', $GLOBALS['meta']['adresse_site'] ?? ''),
		'qualispip_nb_urls_max' => lire_config('qualispip/nb_urls_max', 100),
		'qualispip_timeout' => lire_config('qualispip/timeout', 10),
		'qualispip_jours_conservation' => lire_config('qualispip/jours_conservation', 180),
	];
}

function formulaires_configurer_qualispip_verifier_dist() {
	$erreurs = [];

	if (!_request('qualispip_url_racine')) {
		$erreurs['qualispip_url_racine'] = _T('info_obligatoire');
	}

	if ((int) _request('qualispip_nb_urls_max') < 1) {
		$erreurs['qualispip_nb_urls_max'] = _T('info_obligatoire');
	}

	if ((int) _request('qualispip_jours_conservation') < 1) {
		$erreurs['qualispip_jours_conservation'] = _T('info_obligatoire');
	}

	return $erreurs;
}

function formulaires_configurer_qualispip_traiter_dist() {
	include_spip('inc/config');

	ecrire_config('qualispip/url_racine', _request('qualispip_url_racine'));
	ecrire_config('qualispip/nb_urls_max', (int) _request('qualispip_nb_urls_max'));
	ecrire_config('qualispip/timeout', (int) _request('qualispip_timeout'));
	ecrire_config('qualispip/jours_conservation', (int) _request('qualispip_jours_conservation'));

	return [
		'message_ok' => _T('config_info_enregistree'),
	];
}
