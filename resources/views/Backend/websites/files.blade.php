<x-websites>

    @section('SEO')
        <title>File Manager - {{ $domain->domain_name }}</title>
    @endsection

    <section class="file-manager"
        data-delete-directory-url="{{ route('backend.files.delete-directory', ['domainName' => $domain->domain_name]) }}"
        data-delete-file-url="{{ route('backend.files.delete-file', ['domainName' => $domain->domain_name]) }}"
        data-create-file-url="{{ route('backend.files.create-file', ['domainName' => $domain->domain_name]) }}"
        data-upload-file-url="{{ route('backend.files.upload-file', ['domainName' => $domain->domain_name]) }}">

        <div class="container">

            {{-- <div class="file-manager__header">

                <div>
                    <h2>{{ $domain->domain_name }}</h2>

                    <p>
                        Управлявайте файловете на вашия уебсайт.
                    </p>
                </div>

            </div> --}}

            <div class="file-manager__workspace">

                {{-- LEFT SIDEBAR --}}
                <aside class="file-manager__sidebar">

                    <div class="file-manager__sidebar-header">

                        <div>
                            <span>EXPLORER</span>
                        </div>

                        <div class="file-manager__sidebar-actions">

                            <button type="button" title="Нов файл">
                                <i class="fa-regular fa-file"></i>
                            </button>

                            <button type="button" id="create-folder" title="Нова папка"
                                data-url="{{ route('backend.files.create-directory', [
                                    'domainName' => $domain->domain_name,
                                ]) }}">
                                <i class="fa-solid fa-folder-plus"></i>
                            </button>

                            <button type="button" title="Обнови">
                                <i class="fa-solid fa-rotate-right"></i>
                            </button>

                        </div>

                    </div>

                    <div class="file-manager__tree">

                        <div class="file-tree-root">

                            <a href="{{ route('backend.files.show', [
                                'domainName' => $domain->domain_name,
                            ]) }}"
                                class="file-tree-item file-tree-item--folder file-tree-root__button is-selected"
                                data-directory-path=".">

                                <span class="file-tree-arrow">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>

                                <span class="file-tree-icon">
                                    <i class="fa-solid fa-folder-open"></i>
                                </span>

                                <span class="file-tree-name">public_html</span>

                            </a>

                            @if ($currentPath !== '')

                                <div class="file-tree-current-path">

                                    <a
                                        href="{{ route('backend.files.show', [
                                            'domainName' => $domain->domain_name,
                                        ]) }}">
                                        public_html
                                    </a>

                                    @foreach ($breadcrumbs as $breadcrumb)
                                        <i class="fa-solid fa-chevron-right file-tree-path-separator"></i>

                                        <a href="{{ route('backend.files.show', [
                                            'domainName' => $domain->domain_name,
                                            'path' => $breadcrumb['path'],
                                        ]) }}"
                                            @class(['file-tree-path-active' => $loop->last])>
                                            {{ $breadcrumb['name'] }}
                                        </a>
                                    @endforeach

                                </div>

                                <a href="{{ route('backend.files.show', [
                                    'domainName' => $domain->domain_name,
                                    'path' => $parentPath,
                                ]) }}"
                                    class="file-tree-item file-tree-item--folder" style="--tree-level: 1">

                                    <span class="file-tree-arrow file-tree-arrow--empty"></span>

                                    <span class="file-tree-icon">
                                        <i class="fa-solid fa-arrow-turn-up"></i>
                                    </span>

                                    <span class="file-tree-name">Назад</span>

                                </a>

                            @endif

                            <div class="file-tree-children">

                                @forelse ($files as $file)
                                    @include('Backend.websites.partials.file-tree', [
                                        'item' => $file,
                                        'level' => 1,
                                        'domain' => $domain,
                                    ])

                                @empty

                                    <div class="file-tree-empty">
                                        Папката е празна.
                                    </div>
                                @endforelse

                            </div>

                        </div>

                    </div>

                </aside>

                {{-- MAIN AREA --}}
                <main class="file-manager__main">

                    <div class="file-manager__tabs">

                        <div class="file-manager__empty-tab">
                            Няма отворен файл
                        </div>

                    </div>

                    <div class="file-manager__editor">

                        <div class="file-manager__editor-empty">

                            <div class="file-manager__editor-empty-icon">
                                <i class="fa-solid fa-code"></i>
                            </div>

                            <h3>Изберете файл</h3>

                            <p>
                                Кликнете върху файл отляво, за да го отворите в редактора.
                            </p>

                        </div>

                    </div>

                </main>

            </div>

        </div>

    </section>

    <div class="file-upload-preloader" id="file-upload-preloader">

        <div class="file-upload-preloader__content">

            <div class="file-upload-preloader__spinner"></div>

            <h5>Uploading files...</h5>

            <p>Please wait, your files are being uploaded.</p>

            <span>Please do not close this page.</span>

        </div>

    </div>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.contextMenu.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.contextMenu.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.ui.position.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>

    {{-- FOLDER OPEN / CLOSE --}}
    <script
        src="{{ asset('assets/js/dashboard/files.js') }}?v={{ filemtime(public_path('assets/js/dashboard/files.js')) }}">
    </script>
</x-websites>
