<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function qualispip_score_etat($etat, $poids) {
	$poids = (float) $poids;

	switch ($etat) {
		case 'ok':
			return $poids;
		case 'warning':
			return $poids * 0.5;
		case 'ko':
		case 'error':
			return 0.0;
		case 'na':
		default:
			return null;
	}
}

function qualispip_calculer_score_depuis_resultats($resultats) {
	$total_poids = 0.0;
	$total_score = 0.0;
	$stats = [
		'ok' => 0,
		'warning' => 0,
		'ko' => 0,
		'na' => 0,
		'error' => 0,
	];

	foreach ($resultats as $resultat) {
		$etat = $resultat['etat'] ?? 'na';
		$poids = (float) ($resultat['poids'] ?? 0);
		$score = qualispip_score_etat($etat, $poids);

		if (isset($stats[$etat])) {
			$stats[$etat]++;
		}

		if ($score !== null) {
			$total_poids += $poids;
			$total_score += $score;
		}
	}

	$note = $total_poids > 0 ? round(($total_score / $total_poids) * 100, 2) : 0.0;

	return [
		'note' => $note,
		'total_poids' => $total_poids,
		'total_score' => $total_score,
		'stats' => $stats,
	];
}

function qualispip_calculer_scores_par_referentiel($resultats) {
	$groupes = [];

	foreach ($resultats as $resultat) {
		$ref = $resultat['referentiel'] ?? 'autre';
		if (!isset($groupes[$ref])) {
			$groupes[$ref] = [];
		}
		$groupes[$ref][] = $resultat;
	}

	$scores = [];
	foreach ($groupes as $ref => $items) {
		$scores[$ref] = qualispip_calculer_score_depuis_resultats($items);
	}

	return $scores;
}

function qualispip_libelle_classe_score($note) {
	if ($note >= 90) {
		return 'excellent';
	}
	if ($note >= 75) {
		return 'satisfaisant';
	}
	if ($note >= 60) {
		return 'fragile';
	}
	if ($note >= 40) {
		return 'insuffisant';
	}
	return 'critique';
}
