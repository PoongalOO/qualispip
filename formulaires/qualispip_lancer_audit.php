<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function formulaires_qualispip_lancer_audit_charger_dist() {
	include_spip('inc/config');

	return [
		'titre' => 'Audit ' . date('Y-m-d H:i'),
		'description' => '',
		'mode' => 'site',
		'url_racine' => lire_config('qualispip/url_racine', $GLOBALS['meta']['adresse_site'] ?? ''),
		'urls' => '',
		'nb_urls_max' => lire_config('qualispip/nb_urls_max', 100),
		'profondeur_max' => 2,
		'timeout' => lire_config('qualispip/timeout', 10),
	];
}

function formulaires_qualispip_lancer_audit_verifier_dist() {
	$erreurs = [];

	$mode = _request('mode');

	if ($mode === 'site' && !_request('url_racine')) {
		$erreurs['url_racine'] = _T('info_obligatoire');
	}

	if ($mode === 'urls' && !trim((string) _request('urls'))) {
		$erreurs['urls'] = _T('info_obligatoire');
	}

	if ((int) _request('nb_urls_max') < 1) {
		$erreurs['nb_urls_max'] = _T('info_obligatoire');
	}

	if ((int) _request('profondeur_max') < 0) {
		$erreurs['profondeur_max'] = _T('info_obligatoire');
	}

	return $erreurs;
}

function formulaires_qualispip_lancer_audit_traiter_dist() {
	include_spip('base/abstract_sql');

	$config = [
		'mode' => _request('mode'),
		'url_racine' => _request('url_racine'),
		'urls' => _request('urls'),
		'nb_urls_max' => (int) _request('nb_urls_max'),
		'profondeur_max' => (int) _request('profondeur_max'),
		'timeout' => (int) _request('timeout'),
	];

	$id_audit = sql_insertq('spip_qualispip_audits', [
		'titre' => _request('titre'),
		'description' => _request('description'),
		'statut' => 'en_attente',
		'portee_type' => _request('mode'),
		'portee_config' => json_encode($config, JSON_UNESCAPED_UNICODE),
		'date_creation' => date('Y-m-d H:i:s'),
		'id_auteur' => (int) $GLOBALS['visiteur_session']['id_auteur'],
		'version_plugin' => '0.3.0',
		'version_referentiels' => '1.0.0',
		'config_snapshot' => json_encode($config, JSON_UNESCAPED_UNICODE),
		'referentiels_snapshot' => json_encode([], JSON_UNESCAPED_UNICODE),
	]);

	include_spip('inc/qualispip_service_audit');
	qualispip_lancer_audit_complet($id_audit);

	return [
		'message_ok' => 'Audit lancé.',
		'redirect' => generer_url_ecrire('qualispip_audit', 'id_audit=' . (int) $id_audit),
	];
}
