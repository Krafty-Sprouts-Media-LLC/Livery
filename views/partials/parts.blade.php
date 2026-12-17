{{-- An article's parts as links, given $parts, each with its id and name. --}}
<ol>
    @foreach ($parts as $part)
        <li data-part="{{ $part['id'] }}"><a href="#{{ $part['id'] }}">{{ $part['name'] }}</a></li>
    @endforeach
</ol>
