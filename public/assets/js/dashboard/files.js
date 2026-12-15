jQuery(document).ready(function ($) {

    initializeFolderToggle($);
    initializeCreateFolder($);
    initializeContextMenu($);
    initializeDropzone($);
});

function initializeContextMenu($) {

    if (!$('.file-tree-item--folder, .file-tree-item--file').length) {
        return;
    }

    $.contextMenu({
        selector: '.file-tree-item--folder, .file-tree-item--file',
        trigger: 'right',
        className: 'hostfox-context-menu',

        items: {

            open: {
                name: 'Open'
            },

            separator1: '---------',

            new: {
                name: 'New',
                icon: 'add',
                items: {
                    newFile: {
                        name: 'New file'
                    },
                    newFolder: {
                        name: 'New folder'
                    }
                }
            },

            separator2: '---------',

            download: {
                name: 'Download'
            },

            archive: {
                name: 'Archive'
            },

            separator3: '---------',

            cut: {
                name: 'Cut',
                icon: 'cut'
            },

            copy: {
                name: 'Copy',
                icon: 'copy'
            },

            paste: {
                name: 'Paste',
                icon: 'paste'
            },

            duplicate: {
                name: 'Duplicate'
            },

            separator4: '---------',

            copyPath: {
                name: 'Copy path',
                items: {
                    fullPath: {
                        name: 'Full path'
                    },
                    relativePath: {
                        name: 'Relative path'
                    }
                }
            },

            information: {
                name: 'Information'
            },

            permissions: {
                name: 'Permissions'
            },

            separator5: '---------',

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

                case 'newFolder':

                    if (!item.hasClass('file-tree-item--folder')) {
                        return;
                    }

                    $('[data-folder-toggle]').removeClass('is-selected');
                    item.addClass('is-selected');

                    $('#create-folder').trigger('click');

                    break;

                case 'newFile':

                    if (!item.hasClass('file-tree-item--folder')) {
                        return;
                    }

                    $('[data-folder-toggle]').removeClass('is-selected');
                    item.addClass('is-selected');

                    createFile($);

                    break;

                case 'rename':

                    console.log('Rename', item);

                    break;

                case 'delete':

                    if (item.hasClass('file-tree-item--folder')) {
                        deleteFolder($, item);
                    } else {
                        deleteFile($, item);
                    }

                    break;

            }

        }
    });

}

function initializeFolderToggle($) {

    $(document).on('click', '[data-folder-toggle]', function () {

        if ($('.file-tree-new-folder').length) {
            return;
        }

        const folder = $(this);
        const wrapper = folder.closest('.file-tree-node, .file-tree-root');

        $('[data-folder-toggle]').removeClass('is-selected');
        folder.addClass('is-selected');

        wrapper.toggleClass('is-collapsed');

        const isCollapsed = wrapper.hasClass('is-collapsed');

        folder.find('.file-tree-arrow i')
            .toggleClass('fa-chevron-right', isCollapsed)
            .toggleClass('fa-chevron-down', !isCollapsed);

        folder.find('.file-tree-icon i')
            .toggleClass('fa-folder', isCollapsed)
            .toggleClass('fa-folder-open', !isCollapsed);

    });

}

function initializeCreateFolder($) {

    $('#create-folder').on('click', function () {

        const button = $(this);

        if ($('.file-tree-new-folder').length) {
            $('.file-tree-new-folder input').focus();
            return;
        }

        let folder = $('[data-folder-toggle].is-selected').first();

        // Default to public_html if no directory is selected.
        if (!folder.length) {
            folder = $('.file-tree-root__button').first();
        }

        if (!folder.length) {
            return;
        }

        const directory = folder.attr('data-directory-path') || '.';
        const wrapper = folder.closest('.file-tree-node, .file-tree-root');
        const children = wrapper.children('.file-tree-children');

        const level = Number(folder[0].style.getPropertyValue('--tree-level')) || 0;

        // Expand the selected directory.
        wrapper.removeClass('is-collapsed');

        folder.find('.file-tree-arrow i')
            .removeClass('fa-chevron-right')
            .addClass('fa-chevron-down');

        folder.find('.file-tree-icon i')
            .removeClass('fa-folder')
            .addClass('fa-folder-open');

        // Create the temporary folder input.
        const newFolder = $(`
            <div class="file-tree-item file-tree-new-folder">

                <span class="file-tree-arrow">
                    <i class="fa-solid fa-chevron-right"></i>
                </span>

                <span class="file-tree-icon">
                    <i class="fa-solid fa-folder"></i>
                </span>

                <input
                    type="text"
                    class="file-tree-folder-input"
                    placeholder="Име на папката"
                    autocomplete="off"
                    aria-label="Име на папката"
                >

            </div>
        `);

        newFolder.css('--tree-level', level + 1);

        children.prepend(newFolder);

        const input = newFolder.find('input');

        input.focus();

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
                url: button.attr('data-url'),
                type: 'POST',
                dataType: 'json',

                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    directory: directory,
                    name: folderName
                },

                success: function (response) {

                    window.location.href = response.redirect;

                },

                error: function (xhr) {

                    alert(
                        xhr.responseJSON?.message ||
                        'Възникна грешка при създаването на папката.'
                    );

                    input.prop('disabled', false).focus();

                },

                complete: function () {

                    button.prop('disabled', false);

                }
            });

        });

    });

}

/** Delete the folder */
function deleteFolder($, item) {

    const directory = item.attr('data-directory-path');
    const url = $('.file-manager').attr('data-delete-directory-url');

    if (!directory || directory === '.') {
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
        },

        error: function (xhr) {
            alert(xhr.responseJSON?.message || 'Unable to delete the folder.');
        }
    });

}


/** Delete the file */
function deleteFile($, item) {

    const path = item.attr('data-file-path');
    const url = $('.file-manager').attr('data-delete-file-url');


    if (!path) {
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

/** Deploy the file content */
function deployFile($) {

    const button = $('#deploy-file');

    if (!window.editor) {
        return;
    }

    const content = window.editor.getValue();
    const path = button.attr('data-file-path');
    const url = button.attr('data-url');

    const bytes = new TextEncoder().encode(content);

    if (bytes.length > 32768) {
        alert('The file exceeds the current 32 KB limit.');
        return;
    }

    const encodedContent = btoa(String.fromCharCode(...bytes));

    button.prop('disabled', true);
    button.find('span').text('Deploying...');

    $.ajax({
        url: url,
        type: 'PUT',
        dataType: 'json',

        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            path: path,
            content: encodedContent
        },

        success: function (response) {

            alert(response.message);

        },

        error: function (xhr) {

            alert(xhr.responseJSON?.message || 'Unable to deploy the file.');

        },

        complete: function () {

            button.prop('disabled', false);
            button.find('span').text('Deploy');

        }
    });

}


/** Create a new file */
function createFile($) {

    const button = $('#create-file');

    if ($('.file-tree-new-file, .file-tree-new-folder').length) {
        $('.file-tree-new-file input, .file-tree-new-folder input').first().focus();
        return;
    }

    let folder = $('[data-folder-toggle].is-selected').first();

    if (!folder.length) {
        folder = $('.file-tree-root__button').first();
    }

    if (!folder.length) {
        return;
    }

    const directory = folder.attr('data-directory-path') || '.';
    const wrapper = folder.closest('.file-tree-node, .file-tree-root');
    const children = wrapper.children('.file-tree-children');
    const url = $('.file-manager').attr('data-create-file-url');

    const level = Number(folder[0].style.getPropertyValue('--tree-level')) || 0;

    // Expand the selected directory.
    wrapper.removeClass('is-collapsed');

    folder.find('.file-tree-arrow i')
        .removeClass('fa-chevron-right')
        .addClass('fa-chevron-down');

    folder.find('.file-tree-icon i')
        .removeClass('fa-folder')
        .addClass('fa-folder-open');

    // Create the temporary file input.
    const newFile = $(`
        <div class="file-tree-item file-tree-new-file">

            <span class="file-tree-arrow"></span>

            <span class="file-tree-icon">
                <i class="fa-solid fa-file"></i>
            </span>

            <input
                type="text"
                class="file-tree-folder-input"
                placeholder="File name"
                autocomplete="off"
                aria-label="File name"
            >

        </div>
    `);

    newFile.css('--tree-level', level + 1);

    children.prepend(newFile);

    const input = newFile.find('input');

    input.focus();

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

                window.location.href = response.redirect;

            },

            error: function (xhr) {

                alert(xhr.responseJSON?.message || 'Unable to create the file.');

                input.prop('disabled', false).focus();

            },

            complete: function () {

                button.prop('disabled', false);

            }
        });

    });

}

function initializeDropzone($) {

    const tree = $('.file-manager__tree');

    if (!tree.length) {
        return;
    }

    Dropzone.autoDiscover = false;

    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: 'toast-top-right',
        timeOut: 3000,
        escapeHtml: true
    };

    const url = $('.file-manager').attr('data-upload-file-url');

    function getDestination(target) {

        const item = $(target).closest('.file-tree-item');

        if (item.hasClass('file-tree-item--folder')) {
            return item;
        }

        if (item.hasClass('file-tree-item--file')) {
            return item.closest('.file-tree-children')
                .parent()
                .children('[data-directory-path]')
                .first();
        }

        const selected = tree.find('[data-directory-path].is-selected').first();

        return selected.length
            ? selected
            : tree.find('.file-tree-root__button').first();
    }

    let destination = '.';
    let hasSuccessfulUpload = false;
    let reloadTimer = null;

    new Dropzone(tree[0], {
        url: url,
        clickable: false,
        disablePreviews: true,
        maxFilesize: 100,
        parallelUploads: 3,

        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },

        init: function () {

            this.on('dragover', function (e) {

                const folder = getDestination(e.target);

                tree.find('.is-dragover').removeClass('is-dragover');

                folder.addClass('is-dragover');
                tree.addClass('is-upload-dragover');

            });

            this.on('dragleave', function (e) {

                if (e.relatedTarget && tree[0].contains(e.relatedTarget)) {
                    return;
                }

                tree.find('.is-dragover').removeClass('is-dragover');
                tree.removeClass('is-upload-dragover');

            });

            this.on('drop', function (e) {

                const folder = getDestination(e.target);

                destination = folder.attr('data-directory-path') || '.';

                tree.find('.is-dragover').removeClass('is-dragover');
                tree.removeClass('is-upload-dragover');

            });

            this.on('addedfile', function (file) {

                clearTimeout(reloadTimer);

                file.destinationDirectory = destination;

            });

            this.on('sending', function (file, xhr, formData) {

                $('#file-upload-preloader').addClass('is-active');

                formData.append('directory', file.destinationDirectory);

            });

            this.on('success', function (file, response) {

                hasSuccessfulUpload = true;

                toastr.success(
                    response.message || 'File uploaded successfully.',
                    file.name
                );

            });

            this.on('error', function (file, error) {

                const message = typeof error === 'string'
                    ? error
                    : error?.message || 'Unable to upload the file.';

                toastr.error(message, file.name);

                console.error('Upload failed:', error);

            });

            this.on('queuecomplete', function () {

                $('#file-upload-preloader').removeClass('is-active');

                if (!hasSuccessfulUpload) {
                    return;
                }

                window.location.reload();

            });

        }
    });
}