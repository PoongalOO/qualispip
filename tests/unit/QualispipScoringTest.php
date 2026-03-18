<?php

use PHPUnit\Framework\TestCase;

class QualispipScoringTest extends TestCase
{
	public function test_score_global_simple()
	{
		include_spip('inc/qualispip_service_scoring');

		$resultats = [
			['etat' => 'ok', 'poids' => 5],
			['etat' => 'warning', 'poids' => 4],
			['etat' => 'ko', 'poids' => 3],
		];

		$score = qualispip_calculer_score_depuis_resultats($resultats);

		$this->assertIsArray($score);
		$this->assertArrayHasKey('note', $score);
		$this->assertGreaterThanOrEqual(0, $score['note']);
		$this->assertLessThanOrEqual(100, $score['note']);
	}
}
