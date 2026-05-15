<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Prompter or User</title>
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
            margin: 40px auto;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(41,72,152,0.15);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 680px;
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
        .iframe-wrap{ width:100%; border:0; min-height: 560px; background:#fff; }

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
        @media (max-width: 992px) { /* tablets */
            .auth-wrapper{ grid-template-columns: 1fr; min-height: auto; }
            .auth-left{ padding: 28px 20px 0 20px; }
            .iframe-wrap{ min-height: 520px; }
            .auth-right{ display: none; }
            .card-illustration{ width: 100%; }
        }

        @media (max-width: 576px) { /* phones */
            .auth-title{ font-size: 22px; }
            .auth-sub{ font-size: 14px; }
            .tabs{ margin-bottom: 6px; padding-bottom: 6px; }
            .nav-pills .nav-link{ padding: 6px 10px; font-size: 14px; }
            .iframe-wrap{ min-height: 440px; }
            .auth-right{ display: none; }
            .card-illustration{ padding: 16px; }
            .illus-hero{ aspect-ratio: 16 / 11; }
            .banner-img{ margin-top: 10px; border-radius: 12px; }
        }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <!-- Left: Form panel with tabs -->
    <div class="auth-left">
        <div class="auth-header">
            <h2 class="auth-title">Welcome back!</h2>
            <div class="auth-sub">Please sign in to continue</div>
        </div>

        <ul class="nav nav-pills tabs" id="loginTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="user-tab" data-bs-toggle="pill" data-bs-target="#user-pane" type="button" role="tab" aria-controls="user-pane" aria-selected="true">
                    User Login
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="prompter-tab" data-bs-toggle="pill" data-bs-target="#prompter-pane" type="button" role="tab" aria-controls="prompter-pane" aria-selected="false">
                    Prompter Login
                </button>
            </li>
        </ul>

        <div class="tab-content" id="loginTabContent">
            <div class="tab-pane fade show active" id="user-pane" role="tabpanel" aria-labelledby="user-tab" tabindex="0">
                <iframe class="iframe-wrap" id="userFrame" src="{{ route('user.login') }}" title="User Login"></iframe>
            </div>
            <div class="tab-pane fade" id="prompter-pane" role="tabpanel" aria-labelledby="prompter-tab" tabindex="0">
                <iframe class="iframe-wrap" id="prompterFrame" src="{{ route('prompter.login') }}" title="Prompter Login"></iframe>
            </div>
        </div>
    </div>

    <!-- Right: Illustration / marketing panel -->
    <div class="auth-right">
        <div class="card-illustration">
            <div class="illus-hero">
            <img class="banner-img" src="{{ asset('images/login.png') }}" alt="Login Image">
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function resizeIframe(iframe) {
        try {
            const doc = iframe.contentWindow.document;
            if (!doc) return;
            const height = Math.max(
                doc.body.scrollHeight,
                doc.documentElement.scrollHeight,
                doc.body.offsetHeight,
                doc.documentElement.offsetHeight
            );
            iframe.style.height = Math.max(700, height + 20) + 'px';
        } catch (e) {
            // Cross-origin safety
        }
    }

    window.addEventListener('load', function() {
        const prompterFrame = document.getElementById('prompterFrame');
        const userFrame = document.getElementById('userFrame');
        prompterFrame.addEventListener('load', () => resizeIframe(prompterFrame));
        userFrame.addEventListener('load', () => resizeIframe(userFrame));
    });
 </script>
 <script>
    (function(){
        // Run after Bootstrap is available
        window.addEventListener('load', function(){
            try {
                const params = new URLSearchParams(window.location.search);
                const tabParam = (params.get('tab') || '').toLowerCase();
                if (tabParam === 'prompter') {
                    const triggerEl = document.getElementById('prompter-tab');
                    if (triggerEl && window.bootstrap && bootstrap.Tab) {
                        const tab = new bootstrap.Tab(triggerEl);
                        tab.show();
                    }
                } else if (tabParam === 'user') {
                    const triggerEl = document.getElementById('user-tab');
                    if (triggerEl && window.bootstrap && bootstrap.Tab) {
                        const tab = new bootstrap.Tab(triggerEl);
                        tab.show();
                    }
                }
            } catch(e) {}
        });
    })();
 </script>
 </body>
</html>
