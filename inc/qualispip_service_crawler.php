<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function qualispip_normaliser_url($url) {
	$url = trim((string) $url);
	$url = preg_replace('/#.*$/', '', $url);

	if ($url === '') {
		return '';
	}

	$parts = parse_url($url);
	if (!$parts) {
		return '';
	}

	$scheme = $parts['scheme'] ?? 'https';
	$host = $parts['host'] ?? '';
	$path = $parts['path'] ?? '/';
	$query = $parts['query'] ?? '';

	if ($host === '') {
		return '';
	}

	$path = preg_replace('#//+#', '/', $path);
	if ($path === '') {
		$path = '/';
	}

	$url_norm = $scheme . '://' . $host . $path;
	if ($query !== '') {
		$url_norm .= '?' . $query;
	}

	return $url_norm;
}

function qualispip_url_est_interne($url, $host_racine) {
	$host = parse_url($url, PHP_URL_HOST);
	return $host && $host === $host_racine;
}

function qualispip_resoudre_url($base, $href) {
	$href = trim((string) $href);

	if ($href === '' || str_starts_with($href, '#') || str_starts_with($href, 'mailto:') || str_starts_with($href, 'tel:') || str_starts_with($href, 'javascript:')) {
		return '';
	}

	if (preg_match('#^https?://#i', $href)) {
		return qualispip_normaliser_url($href);
	}

	$base_parts = parse_url($base);
	if (!$base_parts || empty($base_parts['scheme']) || empty($base_parts['host'])) {
		return '';
	}

	$scheme = $base_parts['scheme'];
	$host = $base_parts['host'];

	if (str_starts_with($href, '/')) {
		return qualispip_normaliser_url($scheme . '://' . $host . $href);
	}

	$base_path = $base_parts['path'] ?? '/';
	$base_dir = preg_replace('#/[^/]*$#', '/', $base_path);

	return qualispip_normaliser_url($scheme . '://' . $host . $base_dir . $href);
}

function qualispip_extraire_liens_html($html, $url_source) {
	$liens = [];

	if (!is_string($html) || trim($html) === '') {
		return [];
	}

	$dom = new DOMDocument();
	libxml_use_internal_errors(true);
	$dom->loadHTML($html);
	libxml_clear_errors();

	$xpath = new DOMXPath($dom);
	$noeuds = $xpath->query('//a[@href]');

	if ($noeuds) {
		foreach ($noeuds as $noeud) {
			$href = trim((string) $noeud->getAttribute('href'));
			$url = qualispip_resoudre_url($url_source, $href);
			if ($url !== '') {
				$liens[$url] = $url;
			}
		}
	}

	return array_values($liens);
}

function qualispip_construire_liste_urls($config = []) {
	$mode = $config['mode'] ?? 'site';

	if ($mode === 'urls' && !empty($config['urls'])) {
		$lignes = preg_split('/\r\n|\r|\n/', (string) $config['urls']);
		$urls = [];

		foreach ($lignes as $ligne) {
			$u = qualispip_normaliser_url($ligne);
			if ($u !== '') {
				$urls[$u] = $u;
			}
		}

		return array_values($urls);
	}

	if ($mode !== 'site' || empty($config['url_racine'])) {
		return [];
	}

	include_spip('inc/qualispip_service_fetcher');

	$url_racine = qualispip_normaliser_url($config['url_racine']);
	if (!$url_racine) {
		return [];
	}

	$host_racine = parse_url($url_racine, PHP_URL_HOST);
	$max_urls = max(1, (int) ($config['nb_urls_max'] ?? 100));
	$profondeur_max = max(0, (int) ($config['profondeur_max'] ?? 2));

	$a_voir = [
		['url' => $url_racine, 'profondeur' => 0]
	];
	$vus = [];
	$resultat = [];

	while (!empty($a_voir) && count($resultat) < $max_urls) {
		$courant = array_shift($a_voir);
		$url = $courant['url'];
		$profondeur = (int) $courant['profondeur'];

		if (isset($vus[$url])) {
			continue;
		}
		$vus[$url] = true;

		$fetch = qualispip_fetch_url($url);

		if ((int) ($fetch['code_http'] ?? 0) >= 200 && (int) ($fetch['code_http'] ?? 0) < 400) {
			$resultat[$url] = $url;
		}

		$content_type = strtolower((string) ($fetch['content_type'] ?? ''));
		if ($profondeur >= $profondeur_max || !str_contains($content_type, 'text/html')) {
			continue;
		}

		$liens = qualispip_extraire_liens_html($fetch['body'] ?? '', $url);

		foreach ($liens as $lien) {
			if (!qualispip_url_est_interne($lien, $host_racine)) {
				continue;
			}
			if (!isset($vus[$lien])) {
				$a_voir[] = [
					'url' => $lien,
					'profondeur' => $profondeur + 1,
				];
			}
		}
	}

	return array_values($resultat);
}
