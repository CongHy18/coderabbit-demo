@php
    $nameHost = request()->getHost();
@endphp

<script type="text/javascript" defer="defer">
    function clickIE() {
        if (document.all) return false;
    }

    function clickNS(e) {
        if ((document.layers || document.getElementById && !document.all) && (e.which === 2 || e.which === 3)) return false;
    }

    document.onkeydown = function (e) {
        if (event.keyCode === 123) {
            showNotify('Copyright © {{ $nameHost }}!', 'Thông báo', 'error');
            return false;
        }
        e = e || window.event;
        if (e.ctrlKey) {
            switch (e.which || e.keyCode) {
                case 65: // Ctrl + A
                case 80: // Ctrl + P
                case 83: // Ctrl + S
                case 85: // Ctrl + U
                case 117: // F6
                    showNotify('Copyright © {{ $nameHost }}!', 'Thông báo', 'error');
                    return false;
            }
        }
        if (e.ctrlKey && e.shiftKey) {
            switch (e.which || e.keyCode) {
                case 67: // Ctrl + Shift + C
                    showNotify('Copyright © {{ $nameHost }}!', 'Thông báo', 'error');
                    return false;
            }
        }
    };

    var message = "Copyright © {{ $nameHost }}!";
    if (document.layers) {
        document.captureEvents(Event.MOUSEDOWN);
        document.onmousedown = clickNS;
    } else {
        document.onmouseup = clickNS;
        document.oncontextmenu = clickIE;
        document.onselectstart = clickIE;
    }
    document.oncontextmenu = new Function("showNotify(message,'Thông báo','error'); return false;");
</script>


<script type="text/javascript">
    // Phát hiện mở DevTools
    function detectDevTools() {
        const element = new Image();
        Object.defineProperty(element, 'id', {
            get: function () {
                window.location.href = ""; // Chuyển hướng về trang chính (hoặc tùy chỉnh)
            }
        });
        console.log(element);
    }

    // Ngăn chặn phím F12 (DevTools)
    document.addEventListener('keydown', function (e) {
        if (e.keyCode === 123) { // F12
            e.preventDefault();
            return false;
        }
        if (e.ctrlKey && e.shiftKey && (e.keyCode === 73 || e.keyCode === 67)) { // Ctrl + Shift + I (DevTools) hoặc Ctrl + Shift + C (Inspect)
            e.preventDefault();
            return false;
        }
    });

    // Ngăn chặn nhấp chuột phải
    document.addEventListener('contextmenu', function (e) {
        e.preventDefault();
        return false;
    });

    // Kiểm tra DevTools mỗi 1 giây
    setInterval(detectDevTools, 1000);
</script>


<style>
    body {
        -moz-user-select: none !important;
        -webkit-touch-callout: none !important;
        -webkit-user-select: none !important;
        -khtml-user-select: none !important;
        -moz-user-select: none !important;
        -ms-user-select: none !important;
        user-select: none !important;
    }
</style>
