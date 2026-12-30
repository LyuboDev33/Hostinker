<x-websites>

    @section('SEO')
        <title>{{ $fileName }} - File Manager</title>
    @endsection

    <section class="file-viewer">

        <div class="container">

            <div class="file-viewer__workspace">

                {{-- TOP NAVIGATION --}}
                <div class="file-viewer__navigation">

                    <div class="file-viewer__breadcrumbs">

                        <a href="{{ route('backend.files.show', [
                            'domainName' => $domain->domain_name,
                        ]) }}"
                            class="file-viewer__back" title="Назад">
                            <i class="fa-solid fa-chevron-left"></i>
                        </a>

                        <span class="file-viewer__domain">
                            {{ $domain->domain_name }}
                        </span>

                        <i class="fa-solid fa-chevron-right file-viewer__separator"></i>

                        <a href="{{ route('backend.files.show', [
                            'domainName' => $domain->domain_name,
                        ]) }}">
                            public_html
                        </a>

                        <i class="fa-solid fa-chevron-right file-viewer__separator"></i>

                        @foreach ($breadcrumbs as $breadcrumb)

                            <a href="{{ route('backend.files.show', [
                                'domainName' => $domain->domain_name,
                                'path' => $breadcrumb['path'],
                            ]) }}">
                                {{ $breadcrumb['name'] }}
                            </a>

                            <i class="fa-solid fa-chevron-right file-viewer__separator"></i>

                        @endforeach

                        <span class="file-viewer__filename">
                            {{ $fileName }}
                        </span>

                    </div>

                </div>

                {{-- FILE TOOLBAR --}}
                <div class="file-viewer__toolbar">

                    <div class="file-viewer__information">
                        <span>{{ $fileName }}</span>
                    </div>

                    <div class="file-viewer__actions">

                        <button type="button"
                            id="deploy-file"
                            class="file-viewer__edit-button"
                            data-url="{{ route('backend.files.save-file', [
                                'domainName' => $domain->domain_name,
                            ]) }}"
                            data-file-path="{{ $currentPath }}">

                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <span>Deploy</span>

                        </button>

                    </div>

                </div>

                {{-- MONACO EDITOR --}}
                <div class="file-viewer__editor">

                    <div id="editor"
                        data-file-path="{{ $currentPath }}">
                    </div>

                    <textarea id="editor-content" hidden>{{ $fileContent }}</textarea>

                </div>

            </div>

        </div>

    </section>

  

</x-websites>
