<?php

declare(strict_types=1);

use App\Support\SonicZkEssayData;

it('provides complete structured sections and tables for the SONIC-ZK essay', function (): void {
    $payload = (new SonicZkEssayData)->payload();

    expect($payload['meta']['brand'])->toBe('SONIC-ZK')
        ->and($payload['heroStats'])->toHaveCount(3)
        ->and($payload['backgroundSections'])->toHaveCount(3)
        ->and($payload['researchPillars'])->toHaveCount(3)
        ->and($payload['designPrinciples'])->toHaveCount(4)
        ->and($payload['conceptualFigures'])->toHaveCount(3)
        ->and($payload['mechanismLayers'])->toHaveCount(5)
        ->and($payload['interactionFlow'])->toHaveCount(5)
        ->and($payload['comparisonRows'])->toHaveCount(5)
        ->and($payload['threatMatrix'])->toHaveCount(7)
        ->and($payload['validationRoadmap'])->toHaveCount(3)
        ->and($payload['sdgImpacts'])->toHaveCount(3)
        ->and($payload['references'])->toHaveCount(27);
});

it('highlights only the SONIC-ZK row in comparison data and keeps valid URLs on linked references', function (): void {
    $payload = (new SonicZkEssayData)->payload();

    $highlighted = array_values(array_filter(
        $payload['comparisonRows'],
        static fn (array $row): bool => $row['highlight'] === true
    ));

    expect($highlighted)->toHaveCount(1)
        ->and($highlighted[0]['pinToTerminal'])->toBe('Tidak');

    foreach ($payload['references'] as $reference) {
        expect($reference['citation'])->not->toBeEmpty();

        if ($reference['url'] !== '') {
            expect($reference['url'])->toStartWith('https://');
        }
    }
});
