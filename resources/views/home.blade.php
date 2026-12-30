<x-layouts.app
    title="SONIC-ZK — Screenless Acoustic-AR & Pembayaran Zero-Knowledge"
    description="{{ $meta['subtitle'] }}"
>
    <x-soniczk.navbar :meta="$meta" />

    <main id="main-content">
        <x-soniczk.hero :meta="$meta" :hero-stats="$heroStats" />

        <x-soniczk.prototype-studio :meta="$meta" :interaction-flow="$interactionFlow" />

        <x-soniczk.background-principles
            :background-sections="$backgroundSections"
            :research-pillars="$researchPillars"
            :design-principles="$designPrinciples"
        />

        <x-soniczk.architecture-hardware :conceptual-figures="$conceptualFigures" />

        <x-soniczk.mechanism-layers
            :mechanism-layers="$mechanismLayers"
            :interaction-flow="$interactionFlow"
        />

        <x-soniczk.comparison-threats
            :comparison-rows="$comparisonRows"
            :threat-matrix="$threatMatrix"
        />

        <x-soniczk.roadmap-references
            :validation-roadmap="$validationRoadmap"
            :sdg-impacts="$sdgImpacts"
            :conclusion="$conclusion"
            :references="$references"
        />
    </main>

    <x-soniczk.footer :meta="$meta" />
</x-layouts.app>
