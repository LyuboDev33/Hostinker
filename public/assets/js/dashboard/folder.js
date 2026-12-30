jQuery(document).ready(function ($) {

    initializeFolderFunctionalities($);
    createFolder($);

});


/** Initialize folder functionalities */
function initializeFolderFunctionalities($) {

    if (!$('.file-tree-item--folder').length) {
        return;
    }

    $.contextMenu({
        selector: '.file-tree-item--folder',
        trigger: 'right',
        className: 'hostfox-context-menu',

        items: {

            create: {
                name: 'New folder',
                icon: 'add'
            },

            rename: {
                name: 'Rename',
                icon: 'edit',

                disabled: function (key, options) {
                    return options.$trigger.attr('data-directory-path') === '.';
                }
            },

            delete: {
                name: 'Delete',
                icon: 'delete',

                disabled: function (key, options) {
                    return options.$trigger.attr('data-directory-path') === '.';
                }
            }

        },

        callback: function (key, options) {

            const item = options.$trigger;

            switch (key) {

                case 'create':

                    const directory = item.attr('data-directory-path') || '.';

                    $('#create-folder').trigger('click', [directory]);

                    break;

                case 'rename':

                    renameFolder($, item);

                    break;

                case 'delete':

                    deleteFolder($, item);

                    break;

            }

        }
    });

}


/** Create a folder inside a project */
function createFolder($) {

    $('#create-folder').on('click', function (event, selectedDirectory) {

        const button = $(this);
        const fileManager = $('#file-manager');

        const existingInput = $('.file-tree-new-file input, .file-tree-new-folder input');

        if (existingInput.length) {
            existingInput.first().focus();
            return;
        }

        const directory = selectedDirectory
            ?? (fileManager.attr('data-current-path') || '.');

        const url = button.attr('data-url');

        if (!url) {
            return;
        }

        const newFolder = $($('#new-folder-template').html());

        $('.file-tree-root > .file-tree-children').prepend(newFolder);

        const input = newFolder.find('input').focus();

        input.on('keydown', function (event) {

            if (event.key === 'Escape') {
                newFolder.remove();
                return;
            }

            if (event.key !== 'Enter') {
                return;
            }

            event.preventDefault();

            const folderName = input.val().trim();

            if (!folderName) {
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
                    name: folderName
                },

                success: function (response) {

                    toastr.success('Папката беше създадена успешно.');

                    setTimeout(function () {
                        window.location.href = response.redirect;
                    }, 1500);

                },

                error: function (xhr) {

                    toastr.error(
                        xhr.responseJSON?.message ||
                        'Възникна грешка при създаването на папката.',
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


/** Delete a folder from a project */
function deleteFolder($, item) {

    const directory = item.attr('data-directory-path');
    const url = $('#file-manager').attr('data-delete-directory-url');

    if (!directory || directory === '.' || !url) {
        return;
    }

    if (!confirm('Are you sure you want to delete "' + directory + '" and all its contents?')) {
        return;
    }

    $.ajax({

        url: url,
        type: 'DELETE',
        dataType: 'json',

        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            directory: directory
        },

        success: function (response) {

            item.closest('.file-tree-node').remove();

            toastr.success('Папката беше изтрита успешно.');

        },

        error: function (xhr) {

            toastr.error(
                xhr.responseJSON?.message ||
                'Възникна грешка при изтриването на папката.',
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


/** Rename a folder inside a project */
function renameFolder($, item) {

    const path = item.attr('data-directory-path');
    const url = $('#file-manager').attr('data-rename-url');

    if (!path || path === '.' || !url) {
        return;
    }

    const currentName = path.split('/').pop();

    const newName = prompt('Enter the new folder name:', currentName)?.trim();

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

            toastr.success('Папката беше преименувана успешно.');

            setTimeout(function () {
                window.location.reload();
            }, 1500);

        },

        error: function (xhr) {

            toastr.error(
                xhr.responseJSON?.message ||
                'Възникна грешка при преименуването на папката.',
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
