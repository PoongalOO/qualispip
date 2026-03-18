<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function qualispip_lock_cle_audit($id_audit) {
	return 'qualispip_lock_audit_' . (int) $id_audit;
}

function qualispip_lock_acquerir($cle, $ttl = 3600) {
	include_spip('inc/config');

	$meta_cle = 'qualispip/locks/' . md5($cle);
	$lock = lire_config($meta_cle, []);

	if (!is_array($lock)) {
		$lock = [];
	}

	$maintenant = time();
	$expire = (int) ($lock['expire'] ?? 0);

	if ($expire > $maintenant) {
		return false;
	}

	ecrire_config($meta_cle, [
		'cle' => $cle,
		'expire' => $maintenant + (int) $ttl,
		'date' => date('Y-m-d H:i:s'),
	]);

	return true;
}

function qualispip_lock_liberer($cle) {
	include_spip('inc/config');
	$meta_cle = 'qualispip/locks/' . md5($cle);
	effacer_config($meta_cle);
	return true;
}
