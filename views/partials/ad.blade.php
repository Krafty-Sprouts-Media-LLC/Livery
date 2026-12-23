{{-- A place for an ad, given $region, its region's slug: the word Advertisement standing beside the ad, and its space held before it arrives. Nothing while the region is empty. --}}
@regionHasContent($region)
    <div class="ad-place {{ $region }}">
        <span>{{ __('Advertisement') }}</span>
        <div class="ad-space"><x-teme::region :name="$region" /></div>
    </div>
@endregionHasContent
