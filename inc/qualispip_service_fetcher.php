<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function qualispip_fetch_url($url, $options = []) {
	$retour = [
		'url' => $url,
		'code_http' => 0,
		'content_type' => '',
		'body' => '',
		'temps_reponse_ms' => 0,
		'taille_octets' => 0,
		'redirect_to' => '',
		'erreur' => '',
	];

	$debut = microtime(true);

	if (!function_exists('recuperer_url')) {
		include_spip('inc/distant');
	}

	$timeout = (int) ($options['timeout'] ?? 10);

	$res = recuperer_url($url, [
		'follow_location' => true,
		'refuser_gz' => false,
		'timeout' => $timeout,
	]);

	$retour['temps_reponse_ms'] = (int) round((microtime(true) - $debut) * 1000);

	if (!$res || !is_array($res)) {
		$retour['erreur'] = 'Échec de récupération';
		return $retour;
	}

	$retour['body'] = (string) ($res['page'] ?? '');
	$retour['taille_octets'] = strlen($retour['body']);
	$retour['code_http'] = (int) ($res['status'] ?? 0);
	$retour['content_type'] = (string) ($res['headers']['content-type'] ?? '');

	if (!empty($res['headers']['location'])) {
		$retour['redirect_to'] = (string) $res['headers']['location'];
	}

	return $retour;
}

function qualispip_tester_url_simple($url, $timeout = 6) {
	$fetch = qualispip_fetch_url($url, ['timeout' => $timeout]);

	return [
		'url' => $url,
		'code_http' => (int) ($fetch['code_http'] ?? 0),
		'ok' => ((int) ($fetch['code_http'] ?? 0) >= 200 && (int) ($fetch['code_http'] ?? 0) < 400),
		'erreur' => $fetch['erreur'] ?? '',
	];
}
