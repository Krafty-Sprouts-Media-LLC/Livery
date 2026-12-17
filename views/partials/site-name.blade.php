{{-- The site's logo or its name, as a link home. The logo is decoration when the name is beside it, so the name isn't read twice. --}}
@php($named = $site->logo === null || (bool) ($themeSettings['show_name_with_logo'] ?? false))
<a href="{{ $site->url }}">@if ($site->logo !== null)<x-teme::image :id="$site->logo->id" context="logo" :alt="$site->logo->alt" :decorative="$named" class="site-logo" />@endif @if ($named)<span>{{ $site->name }}</span>@endif</a>
