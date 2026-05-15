<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Prompter or User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{
            --brand:#5b55ff; /* purple tone */
            --brand-dark:#4a44e6;
            --bg:#f3f4f8;
        }
        body{ background: var(--bg); }
        .auth-wrapper{
            max-width: 1100px;
            margin: 0 auto;
            background: #fff;
            border-radius: 0;
            box-shadow: none;
            overflow-x: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
            position: relative;
        }
        .auth-left{
            padding: 40px 40px 0 40px;
            display: flex; flex-direction: column;
        }
        .auth-header{ margin-bottom: 10px; }
        .auth-title{ font-weight: 700; font-size: 28px; margin: 0; }
        .auth-sub{ color:#6b7280; margin: 4px 0 16px; }
        .tabs{
            border-bottom: 1px solid #eef0f4;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .nav-pills .nav-link{ font-weight:600; color:#6b7280; }
        .nav-pills .nav-link.active{ background: var(--brand); }
        .iframe-wrap{ 
            width:100%; 
            border:0; 
            min-height: 400px; 
            background:#fff; 
            margin: 16px 0 0; /* space like first image */
            padding: 0;
            overflow: hidden; /* no internal scroll */
            -webkit-overflow-scrolling: auto;
            height: auto !important;
            max-height: none !important;
            display: block;
        }

        .auth-right{
            background: radial-gradient(1200px 600px at 20% -10%, rgba(255,255,255,0.15) 10%, transparent 60%),
                        linear-gradient(135deg, var(--brand) 0%, var(--brand-dark) 100%);
            color:#fff; display:flex; align-items:center; justify-content:center;
            position: relative;
            padding: 40px;
        }
        .card-illustration{
            width: 85%; max-width: 440px; background: rgba(255,255,255,0.12);
            border-radius: 20px; backdrop-filter: blur(2px); padding: 28px; box-shadow: inset 0 0 0 1px rgba(255,255,255,0.15);
        }
        .illus-hero{ width: 100%; aspect-ratio: 16 / 10; border-radius: 16px; background: rgba(255,255,255,0.18);
            overflow: hidden; display: block; }
        .illus-hero img{ width: 100%; height: 100%; object-fit: contain; display: block; }
        .banner-img{ width: 100%; height: auto; display: block; margin-top: 16px; border-radius: 16px; object-fit: contain; }
        .illus-title{ margin-top: 18px; font-weight: 700; font-size: 20px; }
        .illus-sub{ opacity: .9; }

        /* Responsive adjustments */
        @media (min-width: 768px) and (max-width: 1024px) { /* iPad Mini and other tablets */
            .auth-wrapper { 
                grid-template-columns: 1fr; 
                min-height: 100vh;
                margin: 0;
                border-radius: 0;
                max-width: 100%;
            }
            .auth-left { 
                padding: 30px 25px 40px;
                max-width: 768px;
                margin: 0 auto;
                width: 100%;
                box-sizing: border-box;
            }
            .iframe-wrap { 
                min-height: calc(100vh - 250px);
                height: auto !important;
                margin: 16px 0 0;
                overflow: hidden;
                -webkit-overflow-scrolling: auto;
            }
            .auth-right { 
                display: none; 
            }
            .auth-title { 
                font-size: 28px;
                margin-top: 20px;
            }
            .auth-sub {
                font-size: 16px;
                margin: 10px 0 20px;
            }
        }

        @media (max-width: 767px) { /* small tablets and phones */
            body {
                background: #fff;
                overflow-x: hidden;
            }
            .auth-wrapper {
                margin: 0;
                border-radius: 0;
                min-height: 100vh;
                max-width: 100%;
                display: flex;
                flex-direction: column;
            }
            .auth-left {
                padding: 15px 15px 20px;
                width: 100%;
                box-sizing: border-box;
                flex: 1;
                display: flex;
                flex-direction: column;
            }
            .auth-header {
                margin-bottom: 15px;
            }
            .auth-title {
                font-size: 22px;
                margin: 0 0 5px 0;
            }
            .auth-sub {
                margin: 0 0 15px 0;
                font-size: 14px;
            }
            .tabs {
                margin-bottom: 15px;
                padding-bottom: 8px;
            }
            .tab-content {
                flex: 1;
                display: flex;
                flex-direction: column;
            }
            .tab-pane {
                flex: 1;
                display: flex;
                flex-direction: column;
            }
            .iframe-wrap {
                flex: 1;
                min-height: auto;
                height: auto !important;
                overflow-y: visible;
                -webkit-overflow-scrolling: touch;
            }
        }

        @media (max-width: 576px) { /* phones */
            .auth-wrapper {
                margin: 0;
                border-radius: 0;
                min-height: 100vh;
            }
            .auth-title{ 
                font-size: 22px; 
                margin-top: 0;
            }
            .auth-sub{ 
                font-size: 14px; 
                margin: 5px 0 15px;
            }
            .tabs{ 
                margin-bottom: 10px; 
                padding-bottom: 6px; 
            }
            .nav-pills .nav-link{ 
                padding: 6px 10px; 
                font-size: 14px; 
            }
            .iframe-wrap{ 
                min-height: calc(100vh - 200px);
                margin: 12px 0 0;
            }
            .auth-right{ 
                display: none; 
            }
            .card-illustration{ 
                padding: 16px; 
            }
            .illus-hero{ 
                aspect-ratio: 16 / 11; 
            }
            .banner-img{ 
                margin-top: 10px; 
                border-radius: 12px; 
            }
        }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <!-- Left: Form panel with tabs -->
    <div class="auth-left">
        <div class="auth-header">
            <h2 class="auth-title">Create Your Account</h2>
            <div class="auth-sub">Please sign up to continue</div>
        </div>

        <ul class="nav nav-pills tabs" id="signupTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="user-tab" data-bs-toggle="pill" data-bs-target="#user-pane" type="button" role="tab" aria-controls="user-pane" aria-selected="true">
                    User Signup
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="prompter-tab" data-bs-toggle="pill" data-bs-target="#prompter-pane" type="button" role="tab" aria-controls="prompter-pane" aria-selected="false">
                    Prompter Signup
                </button>
            </li>
        </ul>

        <div class="tab-content" id="signupTabContent">
            <div class="tab-pane fade show active" id="user-pane" role="tabpanel" aria-labelledby="user-tab" tabindex="0">
                <iframe class="iframe-wrap" id="userFrame" src="{{ route('user.register.form') }}" title="User Sign Up"></iframe>
            </div>
            <div class="tab-pane fade" id="prompter-pane" role="tabpanel" aria-labelledby="prompter-tab" tabindex="0">
                <iframe class="iframe-wrap" id="prompterFrame" src="{{ route('prompter.register.form') }}" title="Prompter Sign Up"></iframe>
            </div>
        </div>
    </div>

    <!-- Right: Illustration / marketing panel -->
    <div class="auth-right">
        <div class="card-illustration">
            <div class="illus-hero">
            <img class="banner-img" src="{{ asset('images/login.png') }}" alt="Sign Up Image">
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function resizeIframe(iframe) {
        try {
            const doc = iframe?.contentWindow?.document;
            if (!doc) return;

            // Ensure the embedded page does not show its own scrollbars
            try {
                doc.documentElement.style.overflow = 'hidden';
                doc.body.style.overflow = 'hidden';
            } catch (e) {}

            // Compute full content height of the embedded page
            const contentHeight = Math.max(
                doc.body.scrollHeight,
                doc.documentElement.scrollHeight,
                doc.body.offsetHeight,
                doc.documentElement.offsetHeight
            );

            // Always grow iframe to content height to avoid inner scrollbars
            const finalHeight = Math.max(400, contentHeight); // keep a sane minimum
            iframe.style.height = finalHeight + 'px';
            iframe.style.minHeight = finalHeight + 'px';
        } catch (e) {
            // Cross-origin safety: silently ignore
        }
    }

    function attachAutoResize(iframe){
        try {
            const doc = iframe?.contentWindow?.document;
            if (!doc) return;
            // ResizeObserver reacts to layout changes inside iframe
            if (window.ResizeObserver) {
                const ro = new ResizeObserver(() => resizeIframe(iframe));
                ro.observe(doc.documentElement);
                ro.observe(doc.body);
            }
            // Fallback MutationObserver if ResizeObserver is unavailable
            const mo = new MutationObserver(() => resizeIframe(iframe));
            mo.observe(doc.documentElement, { attributes: true, childList: true, subtree: true });
            // Initial adjust
            resizeIframe(iframe);
        } catch (e) {}
    }

    window.addEventListener('load', function() {
        // Switch tab based on ?tab= query parameter
        try {
            const params = new URLSearchParams(window.location.search);
            const tabParam = (params.get('tab') || '').toLowerCase();
            if (tabParam === 'prompter') {
                const triggerEl = document.getElementById('prompter-tab');
                if (triggerEl) {
                    const tab = new bootstrap.Tab(triggerEl);
                    tab.show();
                }
            } else if (tabParam === 'user') {
                const triggerEl = document.getElementById('user-tab');
                if (triggerEl) {
                    const tab = new bootstrap.Tab(triggerEl);
                    tab.show();
                }
            }
        } catch (e) {}

        const prompterFrame = document.getElementById('prompterFrame');
        const userFrame = document.getElementById('userFrame');
        function multiResize(iframe){
            if (!iframe) return;
            resizeIframe(iframe);
            // a few retries to catch late layout changes
            setTimeout(() => resizeIframe(iframe), 50);
            setTimeout(() => resizeIframe(iframe), 150);
            setTimeout(() => resizeIframe(iframe), 300);
        }
        if (prompterFrame) prompterFrame.addEventListener('load', () => { multiResize(prompterFrame); attachAutoResize(prompterFrame); });
        if (userFrame) userFrame.addEventListener('load', () => { multiResize(userFrame); attachAutoResize(userFrame); });

        // Initial pass for the active tab in case load event fired earlier
        const activePane = document.querySelector('.tab-pane.active');
        const activeIframe = activePane ? activePane.querySelector('iframe') : null;
        if (activeIframe) { multiResize(activeIframe); attachAutoResize(activeIframe); }

        // Short polling loop to catch any late layout/asset loads (prevents initial scroll flash)
        let tries = 0; const maxTries = 12; // ~1.2s
        const poll = setInterval(() => {
            tries++;
            if (userFrame) multiResize(userFrame);
            if (prompterFrame) multiResize(prompterFrame);
            if (tries >= maxTries) clearInterval(poll);
        }, 100);

        // Resize on tab shown
        const tabElList = document.querySelectorAll('#signupTab button[data-bs-toggle="pill"]');
        tabElList.forEach((tabEl) => {
            tabEl.addEventListener('shown.bs.tab', function (event) {
                const targetId = tabEl.getAttribute('data-bs-target');
                if (!targetId) return;
                const pane = document.querySelector(targetId);
                const iframe = pane ? pane.querySelector('iframe') : null;
                if (iframe) { multiResize(iframe); attachAutoResize(iframe); }
            });
        });

        // Resize on window resize for the currently visible pane
        window.addEventListener('resize', function() {
            const activePane = document.querySelector('.tab-pane.active');
            const iframe = activePane ? activePane.querySelector('iframe') : null;
            if (iframe) multiResize(iframe);
        });
    });
</script>
</body>
</html>
