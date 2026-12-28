@if ($item['type'] === 'directory')

    <a href="{{ route('backend.files.show', [
        'domainName' => $domain->domain_name,
        'path' => $item['relative_path'],
    ]) }}"
        class="file-tree-item file-tree-item--folder"
        data-directory-path="{{ $item['relative_path'] }}"
        style="--tree-level: {{ $level }}">

        <span class="file-tree-arrow">
            <i class="fa-solid fa-chevron-right"></i>
        </span>

        <span class="file-tree-icon">
            <i class="fa-solid fa-folder"></i>
        </span>

        <span class="file-tree-name">
            {{ $item['name'] }}
        </span>

    </a>

@elseif ($item['type'] === 'file')

    <a href="{{ route('backend.files.content', [
        'domainName' => $domain->domain_name,
        'path' => $item['relative_path'],
    ]) }}"
        class="file-tree-item file-tree-item--file {{ $item['is_active'] ?? false ? 'file-tree-item--active' : '' }}"
        data-file-path="{{ $item['relative_path'] }}"
        style="--tree-level: {{ $level }}">

        <span class="file-tree-arrow file-tree-arrow--empty"></span>

        <span class="file-tree-icon">

            @switch(strtolower(pathinfo($item['name'], PATHINFO_EXTENSION)))

                @case('php')
                    <i class="fa-brands fa-php"></i>
                    @break

                @case('js')
                    <i class="fa-brands fa-js"></i>
                    @break

                @case('css')
                    <i class="fa-brands fa-css3-alt"></i>
                    @break

                @case('html')
                @case('htm')
                    <i class="fa-brands fa-html5"></i>
                    @break

                @case('png')
                @case('jpg')
                @case('jpeg')
                @case('gif')
                @case('webp')
                @case('svg')
                    <i class="fa-regular fa-image"></i>
                    @break

                @default
                    <i class="fa-regular fa-file-lines"></i>

            @endswitch

        </span>

        <span class="file-tree-name">
            {{ $item['name'] }}
        </span>

    </a>

@else

    <div class="file-tree-item"
        style="--tree-level: {{ $level }}">

        <span class="file-tree-arrow file-tree-arrow--empty"></span>

        <span class="file-tree-icon">
            <i class="fa-solid fa-link"></i>
        </span>

        <span class="file-tree-name">
            {{ $item['name'] }}
        </span>

    </div>

@endif
