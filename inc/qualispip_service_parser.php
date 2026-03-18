<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function qualispip_parser_html($html, $url = '') {
	$signaux = [
		'title' => '',
		'meta_description' => '',
		'lang' => '',
		'canonical' => '',
		'h1' => '',
		'nb_h1' => 0,
		'nb_h2' => 0,
		'nb_h3' => 0,
		'nb_images' => 0,
		'nb_images_sans_alt' => 0,
		'nb_liens_internes' => 0,
		'nb_liens_externes' => 0,
		'nb_liens_casses' => 0,
		'liens_internes' => [],
		'liens_externes' => [],
		'nb_formulaires' => 0,
		'nb_champs_sans_label' => 0,
	];

	if (!is_string($html) || trim($html) === '') {
		return $signaux;
	}

	$dom = new DOMDocument();
	libxml_use_internal_errors(true);
	$dom->loadHTML($html);
	libxml_clear_errors();

	$xpath = new DOMXPath($dom);

	$title = $xpath->query('//title');
	if ($title && $title->length > 0) {
		$signaux['title'] = trim($title->item(0)->textContent);
	}

	$html_nodes = $xpath->query('/html');
	if ($html_nodes && $html_nodes->length > 0) {
		$signaux['lang'] = trim((string) $html_nodes->item(0)->getAttribute('lang'));
	}

	$meta_desc = $xpath->query('//meta[@name="description"]');
	if ($meta_desc && $meta_desc->length > 0) {
		$signaux['meta_description'] = trim((string) $meta_desc->item(0)->getAttribute('content'));
	}

	$canonical = $xpath->query('//link[@rel="canonical"]');
	if ($canonical && $canonical->length > 0) {
		$signaux['canonical'] = trim((string) $canonical->item(0)->getAttribute('href'));
	}

	$h1 = $xpath->query('//h1');
	$signaux['nb_h1'] = $h1 ? $h1->length : 0;
	if ($h1 && $h1->length > 0) {
		$signaux['h1'] = trim($h1->item(0)->textContent);
	}

	$h2 = $xpath->query('//h2');
	$h3 = $xpath->query('//h3');
	$signaux['nb_h2'] = $h2 ? $h2->length : 0;
	$signaux['nb_h3'] = $h3 ? $h3->length : 0;

	$images = $xpath->query('//img');
	$signaux['nb_images'] = $images ? $images->length : 0;

	if ($images) {
		foreach ($images as $img) {
			if (!$img->hasAttribute('alt') || trim($img->getAttribute('alt')) === '') {
				$signaux['nb_images_sans_alt']++;
			}
		}
	}

	include_spip('inc/qualispip_service_crawler');
	$host = parse_url($url, PHP_URL_HOST);

	$liens = $xpath->query('//a[@href]');
	if ($liens) {
		foreach ($liens as $lien) {
			$href = trim((string) $lien->getAttribute('href'));
			$url_lien = qualispip_resoudre_url($url, $href);

			if ($url_lien === '') {
				continue;
			}

			$href_host = parse_url($url_lien, PHP_URL_HOST);

			if (!$href_host || $href_host === $host) {
				$signaux['nb_liens_internes']++;
				$signaux['liens_internes'][$url_lien] = $url_lien;
			} else {
				$signaux['nb_liens_externes']++;
				$signaux['liens_externes'][$url_lien] = $url_lien;
			}
		}
	}

	$signaux['liens_internes'] = array_values($signaux['liens_internes']);
	$signaux['liens_externes'] = array_values($signaux['liens_externes']);

	$formulaires = $xpath->query('//form');
	$signaux['nb_formulaires'] = $formulaires ? $formulaires->length : 0;

	$inputs = $xpath->query('//input[not(@type="hidden")] | //textarea | //select');
	if ($inputs) {
		foreach ($inputs as $input) {
			$id = trim((string) $input->getAttribute('id'));
			$has_label = false;

			if ($id !== '') {
				$labels = $xpath->query('//label[@for="' . addslashes($id) . '"]');
				if ($labels && $labels->length > 0) {
					$has_label = true;
				}
			}

			if (!$has_label) {
				$parent = $input->parentNode;
				if ($parent && $parent->nodeName === 'label') {
					$has_label = true;
				}
			}

			if (!$has_label) {
				$signaux['nb_champs_sans_label']++;
			}
		}
	}

	return $signaux;
}
