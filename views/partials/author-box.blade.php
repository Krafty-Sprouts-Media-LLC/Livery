{{--
    About each of an article's authors who filled in anything about themselves, given $authors: a small version of the
    article's header, their picture beside their words on the story's paint. Teme gives the role, the coverage and the
    links from 5.0; an older one leaves them out.
--}}
@foreach ($authors as $author)
    @php
        $said = ['role' => $author->role ?? null, 'bio' => $author->bio ?? null, 'coverage' => $author->coverage ?? null, 'links' => $author->links ?? []];
    @endphp
    @if (trim($said['role'].$said['bio'].$said['coverage']) !== '' || $said['links'] !== [])
        <section class="author-box" aria-label="{{ __('About :name', ['name' => $author->name]) }}">
            @include('theme::partials.author-face', ['name' => $author->name, 'picture' => $author->picture ?? null])
            <div>
                <h2>@if ($author->url !== '')<a href="{{ $author->url }}">{{ $author->name }}</a>@else{{ $author->name }}@endif</h2>
                @include('theme::partials.author-words', $said)
            </div>
        </section>
    @endif
@endforeach
