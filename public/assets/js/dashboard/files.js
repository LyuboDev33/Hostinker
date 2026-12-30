jQuery(document).ready(function ($) {

    initiateMonacoEditor();
    initializeFileFunctionalities($);
    createFile($);
    saveFile($);

});


/** Initialize file functionalities */
function initializeFileFunctionalities($) {

    if (!$('.file-tree-item--file').length) {
        return;
    }

    $.contextMenu({
        selector: '.file-tree-item--file',
        trigger: 'right',
        className: 'hostfox-context-menu',

        items: {

            rename: {
                name: 'Rename',
                icon: 'edit'
            },

            delete: {
                name: 'Delete',
                icon: 'delete'
            }

        },

        callback: function (key, options) {

            const item = options.$trigger;

            switch (key) {

                case 'rename':

                    renameFile($, item);

                    break;

                case 'delete':

                    deleteFile($, item);

                    break;

            }

        }
    });

}


/** Delete the file */
function deleteFile($, item) {

    const path = item.attr('data-file-path');
    const url = $('#file-manager').attr('data-delete-file-url');

    if (!path || !url) {
        return;
    }

    if (!confirm('Are you sure you want to delete "' + path + '"?')) {
        return;
    }

    $.ajax({
        url: url,
        type: 'DELETE',
        dataType: 'json',

        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            path: path
        },

        success: function (response) {

            item.remove();

        },

        error: function (xhr) {

            alert(xhr.responseJSON?.message || 'Unable to delete the file.');

        }
    });

}


/** Rename a file inside a project */
function renameFile($, item) {

    const path = item.attr('data-file-path');
    const url = $('#file-manager').attr('data-rename-url');

    if (!path || !url) {
        return;
    }

    const currentName = path.split('/').pop();

    const newName = prompt('Enter the new file name:', currentName)?.trim();

    if (!newName || newName === currentName) {
        return;
    }

    $.ajax({

        url: url,
        type: 'POST',
        dataType: 'json',

        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            path: path,
            name: newName
        },

        success: function (response) {

            toastr.success('Файлът беше преименуван успешно.');

            setTimeout(function () {
                window.location.reload();
            }, 1500);

        },

        error: function (xhr) {

            toastr.error(
                xhr.responseJSON?.message ||
                'Възникна грешка при преименуването на файла.',
                '',
                {
                    timeOut: 4000,
                    progressBar: true,
                    closeButton: true,
                    escapeHtml: true
                }
            );

        }

    });

}


/** Deploy the file content */
function saveFile($) {

    $('#deploy-file').on('click', function () {

        const button = $(this);

        if (typeof window.editor?.getValue !== 'function') {
            toastr.error('Редакторът все още не е зареден.');
            return;
        }

        const content = window.editor.getValue();
        const filePath = button.attr('data-file-path');
        const url = button.attr('data-url');

        // Encode file content to Base64
        const bytes = new TextEncoder().encode(content);
        const encodedContent = btoa(
            Array.from(bytes, byte => String.fromCharCode(byte)).join('')
        );

        button.prop('disabled', true);
        button.find('span').text('Deploying...');

        $.ajax({

            url: url,
            type: 'POST',
            dataType: 'json',

            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                path: filePath,
                content: encodedContent
            },

            success: function (response) {

                toastr.success('Файлът беше запазен успешно.');

            },

            error: function (xhr) {

                toastr.error(
                    xhr.responseJSON?.message ||
                    'Възникна грешка при запазването на файла.',
                    '',
                    {
                        timeOut: 4000,
                        progressBar: true,
                        closeButton: true,
                        escapeHtml: true
                    }
                );

            },

            complete: function () {

                button.prop('disabled', false);
                button.find('span').text('Deploy');

            }

        });

    });

}


/** Initialize file creation inside the folder structure of a project */
function createFile($) {

    $('#create-file').on('click', function () {

        const button = $(this);
        const fileManager = $('#file-manager');

        const existingInput = $('.file-tree-new-file input, .file-tree-new-folder input');

        if (existingInput.length) {
            existingInput.first().focus();
            return;
        }

        const directory = fileManager.attr('data-current-path') || '.';
        const url = fileManager.attr('data-create-file-url');

        const newFile = $($('#new-file-template').html());

        $('.file-tree-root > .file-tree-children').prepend(newFile);

        const input = newFile.find('input').focus();

        input.on('keydown', function (event) {

            if (event.key === 'Escape') {
                newFile.remove();
                return;
            }

            if (event.key !== 'Enter') {
                return;
            }

            event.preventDefault();

            const fileName = input.val().trim();

            if (!fileName) {
                return;
            }

            input.prop('disabled', true);
            button.prop('disabled', true);

            $.ajax({

                url: url,
                type: 'POST',
                dataType: 'json',

                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    directory: directory,
                    name: fileName
                },

                success: function (response) {

                    toastr.success('Файлът беше създаден успешно.');

                    setTimeout(function () {
                        window.location.href = response.redirect;
                    }, 4000);

                },

                error: function (xhr) {

                    toastr.error(
                        xhr.responseJSON?.message ||
                        'Възникна грешка при създаването на файла.',
                        '',
                        {
                            timeOut: 4000,
                            progressBar: true,
                            closeButton: true,
                            escapeHtml: true
                        }
                    );

                    input.prop('disabled', false).focus();
                    button.prop('disabled', false);

                }

            });

        });

    });

}


/** Initialize Monaco Editor */
function initiateMonacoEditor() {

    const editor = document.getElementById('editor');

    if (!editor) {
        return;
    }

    const fileContent = document.getElementById('editor-content').value;
    const filePath = editor.dataset.filePath;

    require.config({
        paths: {
            vs: 'https://cdn.jsdelivr.net/npm/monaco-editor@0.55.1/min/vs'
        }
    });

    require(['vs/editor/editor.main'], function () {

        const model = monaco.editor.createModel(
            fileContent,
            undefined,
            monaco.Uri.file('/' + filePath)
        );

        window.editor = monaco.editor.create(editor, {
            model: model,
            theme: 'vs-dark',
            automaticLayout: true,
            fontSize: 13,
            readOnly: false,
            scrollBeyondLastLine: false,
            minimap: {
                enabled: false
            }
        });

    });

}
