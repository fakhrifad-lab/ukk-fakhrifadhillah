<?php
if (!function_exists('app_disable_cache')) {
    function app_disable_cache()
    {
        if (!headers_sent()) {
            header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
            header('Cache-Control: post-check=0, pre-check=0', false);
            header('Pragma: no-cache');
            header('Expires: Sat, 01 Jan 2000 00:00:00 GMT');
        }
    }
}

if (!function_exists('app_render_live_reload')) {
    function app_render_live_reload($intervalMs = 15000)
    {
        $intervalMs = (int) $intervalMs;
        if ($intervalMs < 5000) {
            $intervalMs = 5000;
        }

        echo "<meta http-equiv=\"Cache-Control\" content=\"no-store, no-cache, must-revalidate, max-age=0\">\n";
        echo "<meta http-equiv=\"Pragma\" content=\"no-cache\">\n";
        echo "<meta http-equiv=\"Expires\" content=\"0\">\n";
        echo "<script>\n";
        echo "(function () {\n";
        echo "    var reloadKey = 'app_live_reload_' + window.location.pathname + window.location.search;\n";
        echo "    window.addEventListener('pageshow', function (event) {\n";
        echo "        if (event.persisted) {\n";
        echo "            window.location.reload();\n";
        echo "        }\n";
        echo "    });\n";
        echo "    document.addEventListener('visibilitychange', function () {\n";
        echo "        if (document.visibilityState === 'visible') {\n";
        echo "            var lastReload = sessionStorage.getItem(reloadKey);\n";
        echo "            var now = Date.now();\n";
        echo "            if (!lastReload || now - parseInt(lastReload, 10) > 3000) {\n";
        echo "                sessionStorage.setItem(reloadKey, now.toString());\n";
        echo "                window.location.reload();\n";
        echo "            }\n";
        echo "        }\n";
        echo "    });\n";
        echo "    setTimeout(function () {\n";
        echo "        setInterval(function () {\n";
        echo "            if (document.visibilityState === 'visible') {\n";
        echo "                window.location.reload();\n";
        echo "            }\n";
        echo "        }, " . $intervalMs . ");\n";
        echo "    }, " . $intervalMs . ");\n";
        echo "})();\n";
        echo "</script>\n";
    }
}

app_disable_cache();
