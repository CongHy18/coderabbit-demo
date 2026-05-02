@extends('layout')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y container-fluid">
        <h4>
            <span>{{ __('admin.quanly') }}</span>/<span class="text-muted fw-light"></span>{{ __('admin.thuvinfilehinhanh') }}
        </h4>
        <div class="card pd-15 bg-main mb-3">
            <div class="flex-folder">
                <div class="folder-search">
                    <div class="input-group input-group-sm">
                        <input class="form-control form-search text-sm " type="search" id="keyword" placeholder="{{ __('admin.timkim') }}"
                            aria-label="{{ __('admin.timkim') }}" value="">
                        <div class="input-group-append bg-primary rounded ms-1">
                            <button class="btn btn-navbar text-white" type="button" id="btnSearchFile">
                                <i class="ti ti-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="custom-file my-custom-file folder-upload-file" data-bs-toggle="tooltip" data-bs-trigger="hover"
                    aria-label="{{ __('admin.themfile') }}" data-bs-original-title="{{ __('admin.themfile') }}">
                    <input type="file" class="custom-file-input" name="file-folder" id="file-folder" multiple>
                    <label class="custom-file-label mb-0" data-browse="{{ __('admin.file') }}" for="file-folder"><i
                            class="ti ti-upload"></i></label>
                </div>
                <button class="delete-folder" type="button" data-bs-toggle="tooltip" data-bs-trigger="hover"
                    aria-label="{{ __('admin.xoathumuc') }}" data-bs-original-title="{{ __('admin.xoathumuc') }}"><i class="ti ti-folder-x"></i></button>
                <button class="add-folder" type="button" data-bs-toggle="tooltip" data-bs-trigger="hover"
                    aria-label="{{ __('admin.themfoldercon') }}" data-bs-original-title="{{ __('admin.themfoldercon') }}"><i
                        class="ti ti-folder-plus"></i></button>
              
                 <button class="unused-folder" type="button" data-bs-toggle="tooltip" data-bs-trigger="hover"
                    aria-label="{{ __('admin.anhkhongsudung') }}" data-bs-original-title="{{ __('admin.anhkhongsudung') }}"><i class="ti ti-photo-cancel"></i></button>
                        
                <button class="delete-selected-files" type="button" data-bs-toggle="tooltip" data-bs-trigger="hover"
                    aria-label="{{ __('admin.xoaanhdachon') }}" data-bs-original-title="{{ __('admin.xoaanhdachon') }}"><i class="ti ti-photo-x"></i> </button>

            </div>
        </div>

        <div class="card mb-3">
            <div class="card-datatable table-responsive">
                <div class="wrap">
                    <div class="folder-upload pd-15">
                        <!-- LEFT: FOLDERS ONLY -->
                        <div class="fu-left">
                            <h3>📁 {{ __('admin.thumuc') }}</h3>
                            <ul class="fu-tree">
                                @php
                                    function renderFolderOnly($node)
                                    {
                                        if (!is_array($node) || ($node['type'] ?? '') !== 'dir') {
                                            return '';
                                        }
                                        $subtree = (int) ($node['subtree_files_count'] ?? 0);
                                        $cls = $subtree === 0 ? 'fu-folder fu-branch-empty' : 'fu-folder';
                                        $path = $node['path'] ?? '/';
                                        $name = $node['name'] ?? '';
                                        $html = '<li class="fu-dir">';
                                        $html .= '<details open>';
                                        $html .=
                                            '<summary class="' .
                                            $cls .
                                            '" data-path="' .
                                            e($path) .
                                            '"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-folder"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 3a1 1 0 0 1 .608 .206l.1 .087l2.706 2.707h6.586a3 3 0 0 1 2.995 2.824l.005 .176v8a3 3 0 0 1 -2.824 2.995l-.176 .005h-14a3 3 0 0 1 -2.995 -2.824l-.005 -.176v-11a3 3 0 0 1 2.824 -2.995l.176 -.005h4z" /></svg> ' .
                                            e($name) .
                                            '</summary>';
                                        if (!empty($node['children'])) {
                                            $html .= '<ul class="fu-tree">';
                                            foreach ($node['children'] as $child) {
                                                if (($child['type'] ?? '') !== 'dir') {
                                                    continue;
                                                }
                                                $html .= renderFolderOnly($child);
                                            }
                                            $html .= '</ul>';
                                        }
                                        $html .= '</details></li>';
                                        return $html;
                                    }
                                @endphp
                                {!! renderFolderOnly($folderTree) !!}
                            </ul>
                        </div>
                        <!-- RIGHT: FILES -->
                        <div class="fu-right">
                            <div class="fu-upload-progress" id="fuUploadProgress" style="display:none;">
                                <div class="fu-up-head">
                                    <div class="fu-up-title">{{ __('admin.dangupload') }}</div>
                                    <div class="fu-up-count" id="fuUpCount">0/0</div>
                                </div>
                                <div class="fu-up-bar">
                                    <div class="fu-up-bar-fill" id="fuUpFill" style="width:0%"></div>
                                </div>
                                <div class="fu-up-percent" id="fuUpPercent">0%</div>
                            </div>
                            <h3>📄 {{ __('admin.file') }}</h3>
                            <ul class="fu-files" id="fileList"></ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@pushonce('styles')
@endpushonce
@pushonce('scripts')
    <script>
        const FILES_MAP = @json($filesMap);
        const IMAGE_EXTS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
        const FOLDER_TEXT = {
            emptyFile: @json(__('admin.khongcofile')),
            emptyUnusedPhotos: @json(__('admin.khongcoanhkhongsudung')),
            restoreFile: @json(__('admin.khoiphucfile')),
            deleteFile: @json(__('admin.xoafile')),
            confirmDeleteFile: @json(__('admin.bancochacmuonxoafile')),
            deleteFileFail: @json(__('admin.khongxoaduocfile')),
            serverError: @json(__('admin.loiketnoiserver')),
            notFoundFileInUpload: @json(__('admin.khongtimthayfiletrongupload')),
            focusFolderFail: @json(__('admin.timthayfilenhungkhongfocusduocfoldertrencaythumuc')),
            copied: @json(__('admin.dacopy')),
            confirmRestoreFile: @json(__('admin.khoiphucfileconfirm')),
            restoreFail: @json(__('admin.khoiphucthatbai')),
            restoredFile: @json(__('admin.dakhoiphucfile')),
            noFolderSelected: @json(__('admin.banchuachonfoldernao')),
            cannotDeleteRootFolder: @json(__('admin.khongduocxoathumucgocupload')),
            confirmDeleteFolder: @json(__('admin.xoavinhvienthumuc')),
            confirmDeleteFolderWarning: @json(__('admin.xoavinhvienthumuccanhbao')),
            deleteFolderFail: @json(__('admin.xoathumucthatbai')),
            deletedFolder: @json(__('admin.daxoavinhvienthumuc')),
            noFolderSelectedForUpload: @json(__('admin.banchuachonfolderdeupload')),
            cannotUploadToTrash: @json(__('admin.khongtheuploadvaotrash')),
            uploadFailed: @json(__('admin.uploadthatbai')),
            cannotCreateFolderInTrash: @json(__('admin.khongthetaothumuctrongtrash')),
            promptNewFolderName: @json(__('admin.nhaptenthumucmoi')),
            invalidFolderName: @json(__('admin.tenthumucchiduocchuachuso')),
            createFolderFail: @json(__('admin.khongthetaothumuc')),
            createdFolder: @json(__('admin.dataothumuc')),
            selectSubfolder: @json(__('admin.vuilongchonthumuccon')),
            confirmScanUnused: @json(__('admin.quetanhkhongsudungtrong')),
            confirmScanUnusedContinue: @json(__('admin.tieptuc')),
            scanUnusedFail: @json(__('admin.khongthequetanh')),
            foundUnusedPhotos: @json(__('admin.timthayanhkhongsudung')),
            banchuachonfilenao: @json(__('admin.banchuachonfilenao')),
            bancochatmuonxoa: @json(__('admin.bancochatmuonxoa')),
            filedachon: @json(__('admin.filedachon'))
            
        };

        function isImageFile(name) {
            const ext = name.split('.').pop().toLowerCase();
            return IMAGE_EXTS.includes(ext);
        }

        function renderFiles(path) {
            const list = document.getElementById('fileList');
            list.innerHTML = '';
            const files = FILES_MAP[path] || [];
            console.log(files);
            if (!files.length) {
                list.innerHTML = `<li class="fu-empty">${FOLDER_TEXT.emptyFile}</li>`;
                return;
            }
            const isTrash = path === 'trash' || path.startsWith('trash/');
            files.forEach(f => {
                const li = document.createElement('li');
                if (f.name === '.htaccess' || f.name === 'firewall.json' || f.name === '.DS_Store' || f.name ===
                    '*.DS_Store') return;
                const isImg = isImageFile(f.name);
                const imgSrc = isImg ?
                    `../upload/${f.dir !== '/' ? f.dir + '/' : ''}${f.name}` :
                    `../assets/images/file.png`;

                li.innerHTML = `
                <div class="fu-file" data-dir="${path}" data-name="${f.name}">
                    <div class="fu-thumb-wrap">
                        <img class="ss" src="${imgSrc}"
                            onerror="this.onerror=null;this.src='../assets/images/noimage.png';">

                        ${isTrash ? `
                                                                    <button class="fu-restore" title="${FOLDER_TEXT.restoreFile}"><i class="ti ti-arrow-back-up-double"></i></button>
                                                                ` : ''}

                        <button class="fu-delete" title="${FOLDER_TEXT.deleteFile}">
                            <i class="ti ti-trash"></i>
                        </button>
                    </div>
                    <h3 class="fu-name">${f.name}</h3>
                    <span class="fu-size">${(f.size||0).toLocaleString()} B</span>
                </div>
                `;

                list.appendChild(li);
            });
        }

        // click folder
        document.addEventListener('click', function(e) {
            const el = e.target.closest('.fu-folder');
            if (!el) return;
            document.querySelectorAll('.fu-folder').forEach(f => f.classList.remove('active'));
            el.classList.add('active');
            renderFiles(el.dataset.path || '/');
        });

        // auto load folder đầu tiên
        document.addEventListener('DOMContentLoaded', function() {
            const first = document.querySelector('.fu-folder');
            if (first) {
                first.classList.add('active');
                renderFiles(first.dataset.path || '/');
            }
        });
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.fu-delete');
            if (!btn) return;
            const fileBox = btn.closest('.fu-file');
            const dir = fileBox.dataset.dir;
            const name = fileBox.dataset.name;
            if (!confirm(`${FOLDER_TEXT.confirmDeleteFile}\n${name} ?`)) return;
            deleteFile(dir, name, fileBox);
        });

        function deleteFile(dir, name, fileBox) {
            fetch('deleteimg', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({
                        dir: dir,
                        name: name
                    })
                })
                .then(res => res.json())
                .then(res => {
                    if (!res.ok) {
                        alert(res.error || FOLDER_TEXT.deleteFileFail);
                        return;
                    }

                    // xoá khỏi DOM
                    fileBox.remove();

                    // xoá khỏi FILES_MAP để không hiện lại
                    FILES_MAP[dir] = (FILES_MAP[dir] || []).filter(f => f.name !== name);

                    if (!FILES_MAP[dir].length) {
                        document.getElementById('fileList').innerHTML =
                            `<li class="fu-empty">${FOLDER_TEXT.emptyFile}</li>`;
                    }
                })
                .catch(() => alert(FOLDER_TEXT.serverError));
        }

        function normalizeText(s) {
            return String(s || '').trim().toLowerCase();
        }

        /**
         * Tìm folder path đầu tiên chứa file có tên khớp keyword.
         * Match theo "contains" (chứa chuỗi). Bạn có thể đổi thành equals nếu muốn.
         */
        function findFolderByFilename(keyword) {
            const key = normalizeText(keyword);
            if (!key) return null;

            // Duyệt tất cả folder trong FILES_MAP
            for (const dir in FILES_MAP) {
                const files = FILES_MAP[dir] || [];
                const hit = files.some(f => normalizeText(f.name).includes(key));
                if (hit) return dir;
            }
            return null;
        }

        /**
         * Mở các <details> tổ tiên để hiện node, set active, scroll into view, và render files.
         */
        function focusFolderInTree(dir) {
            const target = document.querySelector(`.fu-folder[data-path="${CSS.escape(dir)}"]`);
            if (!target) return false;

            // Mở tất cả details cha
            let el = target;
            while (el) {
                if (el.tagName && el.tagName.toLowerCase() === 'details') el.open = true;
                el = el.parentElement;
            }

            // Active
            document.querySelectorAll('.fu-folder').forEach(x => x.classList.remove('active'));
            target.classList.add('active');

            // Scroll đến folder
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            // Render files cột phải
            renderFiles(dir);
            return true;
        }

        /**
         * Handler search
         */
        function handleSearch() {
            const input = document.getElementById('keyword');
            if (!input) return;
            const keyword = input.value;
            const dir = findFolderByFilename(keyword);
            if (!dir) {
                alert(FOLDER_TEXT.notFoundFileInUpload);
                return;
            }
            const ok = focusFolderInTree(dir);
            if (!ok) {
                alert(FOLDER_TEXT.focusFolderFail);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('btnSearchFile');
            const input = document.getElementById('keyword');
            if (btn) btn.addEventListener('click', handleSearch);
            if (input) {
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        handleSearch();
                    }
                });
            }
        });

        document.addEventListener('click', function(e) {
            // Nếu click vào nút xoá thì KHÔNG copy
            if (e.target.closest('.fu-delete')) return;
            const item = e.target.closest('.fu-file');
            if (!item) return;
            const nameEl = item.querySelector('.fu-name');
            if (!nameEl) return;
            const filename = nameEl.textContent.trim();
            if (!filename) return;
            copyToClipboard(filename);
            showCopyToast(`${FOLDER_TEXT.copied}: ${filename}`);
        });

        function copyToClipboard(text) {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text);
            } else {
                // Fallback cho http / browser cũ
                const textarea = document.createElement('textarea');
                textarea.value = text;
                textarea.style.position = 'fixed';
                textarea.style.left = '-9999px';
                document.body.appendChild(textarea);
                textarea.focus();
                textarea.select();
                document.execCommand('copy');
                textarea.remove();
            }
        }

        function showCopyToast(text) {
            let toast = document.getElementById('fuCopyToast');

            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'fuCopyToast';
                toast.className = 'fu-toast';
                document.body.appendChild(toast);
            }

            toast.textContent = text;
            toast.classList.add('show');

            setTimeout(() => {
                toast.classList.remove('show');
            }, 1500);
        }

        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.fu-restore');
            if (!btn) return;
            e.stopPropagation();
            const box = btn.closest('.fu-file');
            const dir = box.dataset.dir;
            const name = box.dataset.name;
            if (!confirm(`${FOLDER_TEXT.confirmRestoreFile}\n${name} ?`)) return;
            restoreFile(dir, name, box);
        });

        function restoreFile(dir, name, fileBox) {
            fetch('restore', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({
                        dir,
                        name
                    })
                })
                .then(r => r.json())
                .then(res => {
                    if (!res.ok) {
                        alert(res.error || FOLDER_TEXT.restoreFail);
                        return;
                    }

                    // Xoá khỏi UI trash
                    fileBox.remove();
                    FILES_MAP[dir] = (FILES_MAP[dir] || []).filter(f => f.name !== name);

                    if (!FILES_MAP[dir].length) {
                        document.getElementById('fileList').innerHTML =
                            `<li class="fu-empty">${FOLDER_TEXT.emptyFile}</li>`;
                    }

                    alert(FOLDER_TEXT.restoredFile);
                })
                .catch(() => alert(FOLDER_TEXT.serverError));
        }

        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.delete-folder');
            if (!btn) return;
            const active = document.querySelector('.fu-folder.active');
            if (!active) {
                alert(FOLDER_TEXT.noFolderSelected);
                return;
            }
            const dir = active.dataset.path || '/';
            if (dir === '/' || dir === '') {
                alert(FOLDER_TEXT.cannotDeleteRootFolder);
                return;
            }
            if (!confirm(
                    `${FOLDER_TEXT.confirmDeleteFolder}\n${dir}\n\n${FOLDER_TEXT.confirmDeleteFolderWarning}`
                )) {
                return;
            }
            deleteFolder(dir);
        });
        function deleteFolder(dir) {
            fetch('delete-folder', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({
                        dir
                    })
                })
                .then(r => r.json())
                .then(res => {
                    if (!res.ok) {
                        alert(res.error || FOLDER_TEXT.deleteFolderFail);
                        return;
                    }

                    // 1) Xoá node folder khỏi tree
                    const node = document.querySelector(`.fu-folder[data-path="${CSS.escape(dir)}"]`);
                    if (node) {
                        const li = node.closest('li');
                        if (li) li.remove();
                    }
                    // 2) Clear files panel
                    const fileList = document.getElementById('fileList');
                    if (fileList) fileList.innerHTML = `<li class="fu-empty">${FOLDER_TEXT.emptyFile}</li>`;

                    // 3) Dọn FILES_MAP (xóa tất cả key nằm trong folder bị xóa)
                    const prefix = dir.endsWith('/') ? dir : (dir + '/');
                    Object.keys(FILES_MAP).forEach(k => {
                        if (k === dir || k.startsWith(prefix)) delete FILES_MAP[k];
                    });
                    alert(FOLDER_TEXT.deletedFolder);
                })
                .catch(() => alert(FOLDER_TEXT.serverError));
        }

        document.addEventListener('change', function(e) {
            const input = e.target.closest('#file-folder');
            if (!input) return;

            const files = Array.from(input.files || []);
            if (!files.length) return;

            const active = document.querySelector('.fu-folder.active');
            if (!active) {
                alert(FOLDER_TEXT.noFolderSelectedForUpload);
                input.value = '';
                return;
            }
            let dir = String(active.dataset.path || '/').replace(/^\/+|\/+$/g, '');
            if (dir === 'trash' || dir.startsWith('trash/')) {
                alert(FOLDER_TEXT.cannotUploadToTrash);
                input.value = '';
                return;
            }
            fuShowProgress(files.length);
            uploadMultipleFilesWithProgress(dir, files)
                .then(() => {
                    fuUpdateProgress(files.length, files.length);
                    fuHideProgress(900);
                })
                .finally(() => {
                    input.value = '';
                });
        });
        async function uploadMultipleFilesWithProgress(dir, files) {
            let done = 0;
            const total = files.length;
            for (const file of files) {
                try {
                    await uploadToFolder(dir, file); // giữ hàm cũ upload 1 file
                } catch (err) {
                    console.error('Upload failed:', file.name, err);
                    // không alert từng file (đỡ spam). Nếu muốn, bạn có thể gom lỗi lại.
                } finally {
                    done++;
                    fuUpdateProgress(done, total);
                }
            }
        }


        async function uploadMultipleFiles(dir, files) {
            for (const file of files) {
                try {
                    await uploadToFolder(dir, file);
                } catch (e) {
                    console.error('Upload error:', file.name, e);
                    alert(`${FOLDER_TEXT.uploadFailed}: ${file.name}`);
                }
            }
        }


        function uploadToFolder(dir, file) {
            const fd = new FormData();
            fd.append('dir', dir);
            fd.append('file', file);

            return fetch('upload-file', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: fd
                })
                .then(r => r.json())
                .then(res => {
                    if (!res.ok) throw new Error(res.error || FOLDER_TEXT.uploadFailed);

                    FILES_MAP[dir] = FILES_MAP[dir] || [];
                    FILES_MAP[dir].unshift({
                        name: res.name,
                        size: res.size,
                        dir: dir
                    });

                    renderFiles(dir);
                    return res;
                });
        }


        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.add-folder');
            if (!btn) return;

            const active = document.querySelector('.fu-folder.active');
            if (!active) {
                alert(FOLDER_TEXT.noFolderSelected);
                return;
            }

            let parentDir = active.dataset.path || '/';
            parentDir = parentDir.replace(/^\/+|\/+$/g, '');

            // Không cho tạo folder trong trash (khuyến nghị)
            if (parentDir === 'trash' || parentDir.startsWith('trash/')) {
                alert(FOLDER_TEXT.cannotCreateFolderInTrash);
                return;
            }

            const name = prompt(FOLDER_TEXT.promptNewFolderName);
            if (!name) return;

            const folderName = name.trim();
            if (!folderName) return;

            // validate tên folder
            if (!/^[a-zA-Z0-9_\- ]+$/.test(folderName)) {
                alert(FOLDER_TEXT.invalidFolderName);
                return;
            }

            createFolder(parentDir, folderName);
        });

        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.delete-selected-files');
            if (!btn) return;

            const selected = getSelectedUnusedFiles();

            if (!selected.length) {
                alert(FOLDER_TEXT.banchuachonfilenao);
                return;
            }
      
            if (!confirm(`${FOLDER_TEXT.bancochatmuonxoa} ${selected.length} ${FOLDER_TEXT.filedachon}?`)) {
                return;
            }

            deleteSelectedFiles(selected);
        });

        async function deleteSelectedFiles(items) {
            for (const item of items) {
                try {
                    await deleteFilePromise(item.dir, item.name);

                    if (item.el) {
                        const li = item.el.closest('li');
                        if (li) li.remove();
                    }
                } catch (err) {
                    console.error('Delete failed:', item.name, err);
                }
            }

            const list = document.getElementById('fileList');
            if (!list.querySelector('li')) {
                list.innerHTML = `<li class="fu-empty">${FOLDER_TEXT.emptyUnusedPhotos}</li>`;
            }
        }

        function getSelectedUnusedFiles() {
            const selected = [];

            document.querySelectorAll('#fileList .fu-file[data-unused="1"]').forEach(box => {
                const check = box.querySelector('.fu-item-check');
                if (check && check.checked) {
                    selected.push({
                        dir: box.dataset.dir,
                        name: box.dataset.name,
                        el: box
                    });
                }
            });

            return selected;
        }

        function deleteFilePromise(dir, name) {
            return fetch('delete-file', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({ dir, name })
            })
            .then(r => r.json())
            .then(res => {
                if (!res.ok) {
                    throw new Error(res.error || FOLDER_TEXT.deleteFileFail);
                }
                return res;
            });
        }

        function createFolder(parentDir, name) {
            fetch('create-folder', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({
                        parent: parentDir,
                        name: name
                    })
                })
                .then(r => r.json())
                .then(res => {
                    if (!res.ok) {
                        alert(res.error || FOLDER_TEXT.createFolderFail);
                        return;
                    }

                    // ===== Update tree UI =====
                    const parentNode = document.querySelector(
                        `.fu-folder[data-path="${CSS.escape(parentDir || '/')}"]`
                    );

                    if (!parentNode) return;

                    let details = parentNode.closest('details');
                    if (!details) return;

                    let ul = details.querySelector(':scope > ul.fu-tree');
                    if (!ul) {
                        ul = document.createElement('ul');
                        ul.className = 'fu-tree';
                        details.appendChild(ul);
                    }

                    const li = document.createElement('li');
                    li.innerHTML = `
      <details open>
        <summary class="fu-folder" data-path="${res.path}">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-folder"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 3a1 1 0 0 1 .608 .206l.1 .087l2.706 2.707h6.586a3 3 0 0 1 2.995 2.824l.005 .176v8a3 3 0 0 1 -2.824 2.995l-.176 .005h-14a3 3 0 0 1 -2.995 -2.824l-.005 -.176v-11a3 3 0 0 1 2.824 -2.995l.176 -.005h4z" /></svg> ${res.name}
        </summary>
      </details>
    `;
                    ul.appendChild(li);

                    alert(FOLDER_TEXT.createdFolder);
                })
                .catch(() => alert(FOLDER_TEXT.serverError));
        }

        document.addEventListener('click', function(e) {
            const btn = e.target.closest('button.unused-folder');
            if (!btn) return;

            // nếu bạn không cần check icon nữa thì bỏ 2 dòng này
            const hasUnusedIcon = btn.querySelector('.ti-photo-cancel');
            if (!hasUnusedIcon) return;

            const active = document.querySelector('.fu-folder.active');
            if (!active) {
                alert(FOLDER_TEXT.noFolderSelected);
                return;
            }

            const dir = (active.dataset.path || '').replace(/^\/+|\/+$/g, '');
            if (!dir) {
                alert(FOLDER_TEXT.selectSubfolder);
                return;
            }

            if (!confirm(`${FOLDER_TEXT.confirmScanUnused}\n${dir}\n\n${FOLDER_TEXT.confirmScanUnusedContinue}`)) return;

            fetch('unused-photos', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({
                        dir
                    })
                })
                .then(r => r.json())
                .then(res => {
                    if (!res.ok) {
                        alert(res.error || FOLDER_TEXT.scanUnusedFail);
                        return;
                    }

                    const list = document.getElementById('fileList');
                    list.innerHTML = '';

                     // NÚT XOÁ HÀNG LOẠT
                    const btnDeleteAll = document.querySelector('.delete-selected-files');
                    if(btnDeleteAll) btnDeleteAll.style.display = 'block';

                    if (!res.files || !res.files.length) {
                        list.innerHTML = `<li class="fu-empty">${FOLDER_TEXT.emptyUnusedPhotos}</li>`;
                        return;
                    }

                    res.files.forEach(f => {
                        const li = document.createElement('li');

                        // ===== TÍNH ĐƯỜNG DẪN ẢNH ĐÚNG =====
                        const rel = (f.path && String(f.path).trim()) ?
                            String(f.path).replace(/^\/+/, '') :
                            ((f.dir && String(f.dir).trim()) ? (String(f.dir).replace(/^\/+|\/+$/g,
                                '') + '/' + f.name) : (dir + '/' + f.name));

                        const imgSrc = `../upload/${rel}`;

                        // data-dir nên dùng đúng thư mục chứa file (để xoá/trash chính xác)
                        const dataDir = (f.dir && String(f.dir).trim()) ?
                            String(f.dir).replace(/^\/+|\/+$/g, '') :
                            (f.path ? String(f.path).split('/').slice(0, -1).join('/') : dir);

                        li.innerHTML = `
                            <div class="fu-file" data-dir="${dataDir}" data-name="${f.name}" data-unused="1">
                                <div class="fu-thumb-wrap">
                                    <label class="fu-check">
                                        <input type="checkbox" class="fu-item-check">
                                        <span></span>
                                    </label>
                                    <img src="${imgSrc}" alt="${f.name}" loading="lazy"
                                        onerror="this.onerror=null;this.src='../assets/images/noimage.png';">
                                    <button class="fu-delete" title="${FOLDER_TEXT.deleteFile}"><i class="ti ti-trash"></i></button>
                                </div>
                                <h3 class="fu-name">${f.name}</h3>
                                <span class="fu-size">${(f.size||0).toLocaleString()} B</span>
                            </div>
                        `;
                        list.appendChild(li);
                    });

                    alert(FOLDER_TEXT.foundUnusedPhotos.replace(':count', res.count));
                })
                .catch(() => alert(FOLDER_TEXT.serverError));
        });

        function fuShowProgress(total) {
            const box = document.getElementById('fuUploadProgress');
            if (!box) return;

            const fill = document.getElementById('fuUpFill');
            const count = document.getElementById('fuUpCount');
            const percent = document.getElementById('fuUpPercent');

            box.style.display = 'block';
            if (fill) fill.style.width = '0%';
            if (count) count.textContent = `0/${total}`;
            if (percent) percent.textContent = '0%';
        }

        function fuUpdateProgress(done, total) {
            const fill = document.getElementById('fuUpFill');
            const count = document.getElementById('fuUpCount');
            const percent = document.getElementById('fuUpPercent');

            const p = total ? Math.round((done / total) * 100) : 0;
            if (fill) fill.style.width = `${p}%`;
            if (count) count.textContent = `${done}/${total}`;
            if (percent) percent.textContent = `${p}%`;
        }

        function fuHideProgress(delay = 800) {
            const box = document.getElementById('fuUploadProgress');
            if (!box) return;

            setTimeout(() => {
                box.style.display = 'none';
            }, delay);
        }
    </script>
@endpushonce
