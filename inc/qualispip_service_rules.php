<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function qualispip_evaluer_regles_sur_page(array $signaux, array $regles) {
	$resultats = [];

	foreach ($regles as $regle) {
		$etat = 'na';
		$message_court = '';
		$message_detaille = '';
		$valeur_mesuree = '';
		$details = [];

		$methode = $regle['methode'] ?? '';
		$parametres = $regle['parametres'] ?? [];

		switch ($methode) {
			case 'title_exists':
				$title = trim((string) ($signaux['title'] ?? ''));
				$valeur_mesuree = $title;
				$etat = $title !== '' ? 'ok' : 'ko';
				break;

			case 'meta_description_exists':
				$desc = trim((string) ($signaux['meta_description'] ?? ''));
				$valeur_mesuree = $desc;
				$etat = $desc !== '' ? 'ok' : 'warning';
				break;

			case 'single_h1':
				$nb = (int) ($signaux['nb_h1'] ?? 0);
				$valeur_mesuree = (string) $nb;
				$etat = ($nb === 1) ? 'ok' : 'ko';
				break;

			case 'lang_defined':
				$lang = trim((string) ($signaux['lang'] ?? ''));
				$valeur_mesuree = $lang;
				$etat = $lang !== '' ? 'ok' : 'ko';
				break;

			case 'images_alt':
				$nb_images = (int) ($signaux['nb_images'] ?? 0);
				$sans_alt = (int) ($signaux['nb_images_sans_alt'] ?? 0);
				$valeur_mesuree = $sans_alt . '/' . $nb_images;
				if ($nb_images === 0) {
					$etat = 'na';
				} else {
					$etat = ($sans_alt === 0) ? 'ok' : 'warning';
				}
				break;

			case 'links_no_broken_internal':
				$nb = (int) ($signaux['nb_liens_casses'] ?? 0);
				$valeur_mesuree = (string) $nb;
				$etat = ($nb === 0) ? 'ok' : 'ko';
				break;

			case 'form_labels':
				$nb_formulaires = (int) ($signaux['nb_formulaires'] ?? 0);
				$nb_sans_label = (int) ($signaux['nb_champs_sans_label'] ?? 0);
				$valeur_mesuree = (string) $nb_sans_label;
				if ($nb_formulaires === 0) {
					$etat = 'na';
				} else {
					$etat = ($nb_sans_label === 0) ? 'ok' : 'warning';
				}
				break;

			default:
				$etat = 'na';
				$message_detaille = 'Méthode non implémentée : ' . $methode;
		}

		$messages = $regle['messages'] ?? [];
		if (!$message_court) {
			$message_court = $messages[$etat] ?? '';
		}

		$resultats[] = [
			'code_regle' => $regle['code'] ?? '',
			'referentiel' => $regle['referentiel'] ?? '',
			'niveau' => $regle['niveau'] ?? 'normal',
			'etat' => $etat,
			'poids' => (float) ($regle['poids'] ?? 1),
			'message_court' => $message_court,
			'message_detaille' => $message_detaille,
			'recommandation' => $regle['recommandation'] ?? '',
			'valeur_mesuree' => $valeur_mesuree,
			'details_json' => json_encode($details, JSON_UNESCAPED_UNICODE),
		];
	}

	return $resultats;
}
