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

                        <a
                            href="{{ route('backend.files.show', [
                                'domainName' => $domain->domain_name,
                            ]) }}">
                            public_html
                        </a>

                        <i class="fa-solid fa-chevron-right file-viewer__separator"></i>

                        @foreach ($breadcrumbs as $breadcrumb)
                            <a
                                href="{{ route('backend.files.show', [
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

                        <button type="button" id="deploy-file" class="file-viewer__edit-button"
                            data-url="{{ route('backend.files.save-file', ['domainName' => $domain->domain_name]) }}"
                            data-file-path="{{ $currentPath }}">

                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <span>Deploy</span>

                        </button>

                    </div>

                </div>

                {{-- MONACO EDITOR --}}
                <div class="file-viewer__editor">

                    <div id="editor"></div>

                </div>

            </div>

        </div>

    </section>

    {{-- MONACO EDITOR --}}

    <script src="https://cdn.jsdelivr.net/npm/monaco-editor@0.55.1/min/vs/loader.js"></script>
  {{-- FOLDER OPEN / CLOSE --}}
    <script src="{{ asset('assets/js/dashboard/files.js') }}?v={{ filemtime(public_path('assets/js/dashboard/files.js')) }}"></script>

    <script>
        jQuery(document).ready(function($) {

            initiateMonacoEditor();

            $('#deploy-file').on('click', function() {
                deployFile($);
            });

        });

          function initiateMonacoEditor() {
                require.config({
                    paths: {
                        vs: 'https://cdn.jsdelivr.net/npm/monaco-editor@0.55.1/min/vs'
                    }
                });

                require(['vs/editor/editor.main'], function() {

                    const fileContent = @json($fileContent);
                    const filePath = @json($currentPath);

                    window.editor = monaco.editor.create(
                        document.getElementById('editor'), {
                            value: fileContent,
                            model: null,
                            theme: 'vs',
                            automaticLayout: true,
                            fontSize: 13,
                            readOnly: false,
                            scrollBeyondLastLine: false,
                            minimap: {
                                enabled: false
                            }
                        }
                    );

                    const model = monaco.editor.createModel(
                        fileContent,
                        undefined,
                        monaco.Uri.file('/' + filePath)
                    );

                    window.editor.setModel(model);

                });
            };
    </script>



</x-websites>
