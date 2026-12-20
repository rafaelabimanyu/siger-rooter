<x-layouts.public :metadata="$metadata" :schemas="$schemas" :active-city="$activeCity" :wa-url="$waUrl" :wa-area-slug="$area->city_slug">
    <x-area-full-sections
        :area="$area"
        :hero-image-url="$heroImageUrl"
        :location-label="'Kecamatan '.$area->district_name.', '.$area->city_name"
        :short-area-name="$area->district_name"
        :services="$services"
        :equipments="$equipments"
        :documentations="$documentations"
        :documentation-fallback="$documentationFallback"
        :review-summary="$reviewSummary"
        :related-articles="$relatedArticles"
        :sop-pillars="$sopPillars"
        :comparison-rows="$comparisonRows"
        :faqs="$faqs"
        :wa-url="$waUrl"
        :child-links="$siblingDistricts"
        :child-heading="'Kecamatan Lain di '.$cityArea->city_name"
        :other-cities="$otherCities"
    >
        <x-slot:breadcrumb>
            <nav aria-label="Breadcrumb" class="text-xs font-medium {{ $heroImageUrl ? 'text-ink-inverse-muted' : 'text-ink-muted' }}">
                <a href="{{ route('home') }}" class="underline underline-offset-4">Beranda</a>
                <span class="mx-2">/</span>
                <a href="{{ route('areas.index') }}" class="underline underline-offset-4">Area Lampung</a>
                <span class="mx-2">/</span>
                <a href="{{ route('areas.city', $cityArea->city_slug) }}" class="underline underline-offset-4">{{ $cityArea->city_name }}</a>
                <span class="mx-2">/</span>
                <span class="{{ $heroImageUrl ? 'text-ink-inverse' : 'text-ink' }}">{{ $area->district_name }}</span>
            </nav>
        </x-slot:breadcrumb>
    </x-area-full-sections>
</x-layouts.public>
