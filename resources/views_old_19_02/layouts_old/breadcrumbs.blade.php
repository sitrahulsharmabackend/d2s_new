<!-- Breadcubs Area Start Here -->
<div class="breadcrumbs-area breadcrumbs-area-n">
    <h3>{{ $page_setting['name'] ?? 'Home' }}</h3>
    <ul>
        @foreach ($page_setting['breadcrumb'] ?? [] as $row)
            <li>
                @if (isset($row['url']) && empty($row['url']))
                    {{ $row['title'] }}
                @else
                    <a href="{{ $row['url'] }}">{{ $row['title'] }}</a>
                @endif
            </li>
        @endforeach
        {{--
        <li>UI Elements</li>
        <li>Modals</li> --}}
    </ul>
</div>
