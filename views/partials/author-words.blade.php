{{--
    What an author says of themselves, under their name: given $role, $bio, $coverage and $links, each left out when empty.
    A link shows its network's icon; on a Teme older than 5.0, which gives none, it shows its words.
--}}
@if (trim((string) $role) !== '')
    <p class="author-role">{{ $role }}</p>
@endif
@if (trim((string) $bio) !== '')
    <p class="author-bio">{{ $bio }}</p>
@endif
@if (trim((string) $coverage) !== '')
    <p class="author-covers">{{ __('Covers: :topics', ['topics' => $coverage]) }}</p>
@endif
@if ($links !== [])
    <ul class="author-links">
        @foreach ($links as $link)
            <li><a href="{{ $link->url }}" rel="me noopener">@if (method_exists($link, 'icon')){!! $link->icon() !!}<span class="sr-only">{{ $link->label }}</span>@else{{ $link->label }}@endif</a></li>
        @endforeach
    </ul>
@endif
