<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function qualispip_json_encode($data) {
	return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}

function qualispip_safe_array($data) {
	return is_array($data) ? $data : [];
}

function qualispip_tronquer_texte($texte, $longueur = 120) {
	$texte = trim((string) $texte);
	if (mb_strlen($texte) <= $longueur) {
		return $texte;
	}
	return mb_substr($texte, 0, $longueur - 1) . '…';
}
