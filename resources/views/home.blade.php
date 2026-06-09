<h1>ola mundo</h1>
<p>
    Ola, {{$name}}
</p>

<ul>
    @foreach ($habits as $item)
        <li>
            {{$item}}
        </li>
    @endforeach
</ul>