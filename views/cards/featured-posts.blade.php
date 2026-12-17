{{-- A Featured posts card, given $heading, $items and $images: a wall of its own when it shows pictures, and lines when it doesn't. --}}
<section class="card-featured-posts">
    @if ($heading !== null)
        <h2 class="card-featured-posts-heading">{{ $heading }}</h2>
    @endif
    @if ($items !== [])
        <div class="rows{{ $images ? '' : ' bare' }}">
            @foreach ($items as $item)
                @include('theme::partials.row', ['item' => $item, 'level' => $heading !== null ? 3 : 2])
            @endforeach
        </div>
    @endif
</section>
