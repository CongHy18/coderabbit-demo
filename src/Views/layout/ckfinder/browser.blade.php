<!DOCTYPE html>
<!--
Copyright (c) 2007-2024, CKSource Holding sp. z o.o. All rights reserved.
For licensing, see LICENSE.html or https://ckeditor.com/sales/license/ckfinder
-->
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=no">
    <title>NASANI - File Browser</title>
</head>

<body>

    <script src="{{ assets('assets/ckfinder/ckfinder.js') }}"></script>
    <script>
        CKFinder.config({
            connectorPath: "{{ request()->root() }}/admin/ckfinder/connector"
        });
        CKFinder.start({
            plugins: [
                '{{ @assets('assets/ckfinder/plugins/StatusBarInfo/StatusBarInfo.js') }}'
            ],
            onInit: function(finder) {
                function isTrashPath(path) {
                    if (!path) return false;
                    var cleaned = String(path).replace(/^\/+/, '').replace(/\/+$/, '');
                    return /(^|\/)trash(\/|$)/.test(cleaned);
                }

                function isTrashUrl(url) {
                    if (!url) return false;
                    return /\/trash(\/|$)/.test(String(url));
                }

                function isTrashFile(file) {
                    if (!file) return false;
                    var folder = file.get ? (file.get('folder') || file.get('path') || file.get('dir')) : (file.folder || file.path || file.dir);
                    var name = file.get ? file.get('name') : file.name;
                    var fullPath = folder ? (folder.replace(/\/+$/, '') + '/' + (name || '')) : (name || '');
                    return isTrashPath(folder) || isTrashPath(fullPath);
                }

                function blockTrashSelection(event) {
                    var file = event && event.data ? event.data.file : null;
                    var items = event && event.data ? (event.data.files || event.data.items) : null;
                    var hasTrash = false;

                    if (file && isTrashFile(file)) {
                        hasTrash = true;
                    }

                    if (!hasTrash && Array.isArray(items)) {
                        for (var i = 0; i < items.length; i++) {
                            if (isTrashFile(items[i])) {
                                hasTrash = true;
                                break;
                            }
                        }
                    }
                    console.log('xxxx');

                    if (hasTrash) {
                        if (event && typeof event.cancel === 'function') {
                            event.cancel();
                        } else if (event && typeof event.stopPropagation === 'function') {
                            event.stopPropagation();
                        }
                        showErrorDialog('Không thể chọn file trong Trash.');
                    }
                }

                function showErrorDialog(errorMessage) {
                    finder.request('dialog:info', {
                        msg: errorMessage
                    });
                }
                finder.request('files:deleted', function(event) {});
                finder.on('command:error:FileUpload', function(event) {
                    const response = event.data.response;
                    showErrorDialog(response.error.message);
                });
                finder.on('file:choose', blockTrashSelection);
                finder.on('files:choose', blockTrashSelection);

                if (finder.config.ckeditor && typeof finder.config.ckeditor.callback === 'function') {
                    var originalCallback = finder.config.ckeditor.callback;
                    finder.config.ckeditor.callback = function(url, data) {
                        if (isTrashUrl(url)) {
                            showErrorDialog('Không thể chọn file trong Trash.');
                            return;
                        }
                        return originalCallback(url, data);
                    };
                }
            }
        });
    </script>
</body>

</html>
