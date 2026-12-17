{{-- A listing's or a plain page's heading, given $title and optionally $line, its text. --}}
<header class="head">
    <h1 @include('theme::partials.cut', ['title' => $title])>{{ $title }}</h1>
    @if (($line ?? '') !== '')
        <p>{{ $line }}</p>
    @endif
</header>
