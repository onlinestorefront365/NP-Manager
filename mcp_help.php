<?php
/**
 * MCP help documentation
 *
 * @since 2025/07/23
 */
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
require_once __DIR__ . '/lang.php';
// English/Russian body fragments (including all tool entries); when no translation exists, the page's built-in content is used
$npLangFile = np_lang_content('mcp_help');
?>
<!DOCTYPE html>
<html lang="<?php echo np_html_lang(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo np_t('NP Manager MCP Help', 'NP Manager MCP Help', 'Руководство по MCP в NP Manager'); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: #2c3e50;
            line-height: 1.8;
        }
        .container {
            max-width: 860px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        /* Header */
        .header {
            background: #fff;
            border-radius: 16px;
            padding: 48px 40px 36px;
            margin-bottom: 32px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.06);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        .header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 8px;
        }
        .header p {
            font-size: 15px;
            color: #6b7280;
        }
        .header .badge {
            display: inline-block;
            margin-top: 12px;
            padding: 4px 14px;
            background: #eef2ff;
            color: #4f46e5;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }
        /* Card */
        .card {
            background: #fff;
            border-radius: 16px;
            padding: 36px 40px;
            margin-bottom: 24px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.06);
        }
        .card h2 {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f0f0f5;
        }
        .card h2 .icon {
            margin-right: 8px;
        }
        .card h3 {
            font-size: 16px;
            font-weight: 600;
            color: #374151;
            margin: 24px 0 12px;
        }
        .card p, .card li {
            font-size: 15px;
            color: #4b5563;
        }
        .card ul, .card ol {
            padding-left: 24px;
        }
        .card li {
            margin-bottom: 6px;
        }
        /* Tool Grid */
        .tool-grid {
            display: grid;
            grid-template-columns: 1fr; /* single column: reading experience of long descriptions comes first */
            gap: 14px;
            margin-top: 8px;
            align-items: start; /* cards size to their own content, removing the blank space caused by same-row stretch */
        }
        /* Category title: spans the full row, click to collapse/expand */
        .tool-group-title {
            grid-column: 1 / -1;
            font-size: 15px;
            font-weight: 700;
            color: #4f46e5;
            background: #eef2ff;
            border-radius: 8px;
            padding: 8px 14px;
            margin-top: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            user-select: none;
        }
        .tool-group-title small {
            font-weight: 400;
            color: #6b7280;
            font-size: 12px;
            margin-left: 8px;
        }
        .tool-group-title .chev {
            margin-left: auto;
            color: #9ca3af;
            font-size: 12px;
            transition: transform 0.2s;
        }
        .tool-group-title .chev::before { content: "\25BE"; }
        .tool-group.collapsed .tool-group-title .chev::before { content: "\25B8"; }
        .tool-group.collapsed .tool-group-body { display: none; }
        /* anchor jumps reserve the sticky navigation height so group titles are not covered */
        .tool-group { scroll-margin-top: 64px; }
        @media (max-width: 600px) {
            .tool-group { scroll-margin-top: 118px; } /* on phones the navigation bar wraps and is taller */
        }
        /* card spacing comes from the body's own grid gap (items are no longer direct children of the outer grid) */
        .tool-group-body {
            display: grid;
            gap: 14px;
            padding: 14px 0 4px;
        }
        /* Group anchor navigation: sticky */
        .group-nav {
            grid-column: 1 / -1;
            position: sticky;
            top: 0;
            z-index: 20;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            padding: 8px 10px;
            background: rgba(255,255,255,0.96);
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 4px;
        }
        .group-nav a {
            font-size: 12px;
            padding: 4px 12px;
            background: #f3f4f6;
            border-radius: 14px;
            color: #4b5563;
        }
        .group-nav a.active { background: #667eea; color: #fff; }
        .tool-item {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 18px 20px;
            transition: border-color 0.2s, box-shadow 0.2s;
            position: relative; /* for positioning the birth-date badge */
        }
        .tool-item .tool-birth {
            position: absolute;
            right: 14px;
            bottom: 10px;
            font-size: 11px;
            color: #b3bac4;
            letter-spacing: 0.3px;
        }
        .tool-item:hover {
            border-color: #667eea;
            box-shadow: 0 2px 12px rgba(102,126,234,0.1);
        }
        .tool-item .tool-name {
            font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
            font-size: 14px;
            font-weight: 600;
            color: #4f46e5;
            margin-bottom: 4px;
        }
        .tool-item .tool-desc {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.6;
            /* 75+ tool descriptions are generally long: truncate to 6 lines by default to keep a scannable rhythm, expand fully on hover */
            display: -webkit-box;
            -webkit-line-clamp: 6;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .tool-item:hover .tool-desc {
            -webkit-line-clamp: unset;
            overflow: visible;
        }
        /* no hover on phones: single-column layout shows the full text directly */
        @media (max-width: 600px) {
            .tool-item .tool-desc {
                display: block;
                -webkit-line-clamp: unset;
                overflow: visible;
            }
        }
        .tool-item .tool-tag {
            display: inline-block;
            margin-top: 8px;
            padding: 2px 10px;
            font-size: 11px;
            border-radius: 10px;
            background: #f0fdf4;
            color: #16a34a;
        }
        .tool-item .tool-tag.destructive {
            background: #fef2f2;
            color: #dc2626;
        }
        /* Step */
        .step {
            display: flex;
            gap: 16px;
            margin-bottom: 20px;
            align-items: flex-start;
        }
        .step-num {
            flex-shrink: 0;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            margin-top: 2px;
        }
        .step-content {
            flex: 1;
            min-width: 0;
        }
        .step-content p {
            margin-bottom: 4px;
        }
        .step-content .code {
            display: inline-block;
            font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
            font-size: 13px;
            background: #f3f4f6;
            padding: 2px 8px;
            border-radius: 4px;
            color: #374151;
        }
        .step-content .highlight {
            background: #fefce8;
            padding: 10px 14px;
            border-radius: 8px;
            border-left: 3px solid #eab308;
            font-size: 14px;
            color: #713f12;
            margin-top: 8px;
        }
        /* Divider */
        .divider {
            text-align: center;
            margin: 32px 0 24px;
            color: #d1d5db;
            font-size: 20px;
            letter-spacing: 8px;
        }
        /* Footer */
        .footer {
            text-align: center;
            padding: 16px 0 8px;
            font-size: 13px;
            color: #9ca3af;
        }
        /* Link */
        a {
            color: #4f46e5;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        /* ====== Capability intro ====== */
        .intro-lead {
            font-size: 15px;
            color: #4b5563;
            margin-bottom: 14px;
        }
        .path {
            font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
            font-size: 13px;
            color: #4f46e5;
            background: #eef2ff;
            padding: 1px 6px;
            border-radius: 4px;
        }
        .example-box {
            border: 1px solid #e0e7ff;
            border-left: 4px solid #667eea;
            border-radius: 12px;
            background: #f8faff;
            padding: 14px 18px;
            margin-bottom: 14px;
        }
        .example-label {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            color: #4f46e5;
            background: #eef2ff;
            border-radius: 10px;
            padding: 2px 10px;
            margin-bottom: 8px;
        }
        .example-text {
            font-size: 14px;
            color: #374151;
            line-height: 1.9;
        }
        /* ====== Image styles ====== */
        /* All images responsive */
        .card img {
            display: block;
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            margin: 12px auto;
        }
        /* Image container inside steps */
        .step-content .img-wrap {
            text-align: center;
            margin: 12px 0 4px;
        }
        /* Multi-image container — three screenshots in a row */
        .step-images {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 12px 0 4px;
            justify-content: center;
        }
        .step-images img {
            flex: 1 1 160px;
            max-width: 220px;
            min-width: 0;
            margin: 0; /* overrides the margin of .card img */
        }
        /* Narrow phone screens: three images in two rows */
        @media (max-width: 560px) {
            .step-images {
                gap: 10px;
            }
            .step-images img {
                flex: 1 1 calc(50% - 5px);
                max-width: none;
            }
        }
        /* Very small screens: full-width single column */
        @media (max-width: 380px) {
            .step-images img {
                flex: 1 1 100%;
            }
        }
    </style>
    <?php require __DIR__ . '/theme.php'; ?>
</head>
<body>
    <div class="container">
<?php if ($npLangFile !== null) { include $npLangFile; } else { ?>

        <!-- ========== Header ========== -->
        <div class="header">
            <h1>NP Manager MCP Service</h1>
            <p>Through the MCP protocol, let an AI assistant understand, optimize and refine the APKs on your device — for learning and research, quality improvement and value creation</p>
            <span class="badge" id="tool-count-badge">Tool count is calculated automatically</span>
        </div>

        <!-- ========== Part 0: Capability intro ========== -->
        <div class="card">
            <h2>See what it can do for you first</h2>
            <p class="intro-lead">
                In one sentence: <strong>hand the APK to an AI, speak plain language, get results.</strong>
                The MCP tools cover the full loop of "understand → optimize → build → sign → install → verify" —
                the AI opens the APK on your device directly, reads and improves Smali, UI layouts, the resource table, Dex and even native libraries,
                then signs it automatically after the change and installs it back on your phone to show you. No decompilation tools, no commands to type — if you can chat, you can use it.
            </p>
            <p class="intro-lead" style="margin-bottom:10px;"><strong>Things one sentence can get done:</strong></p>
            <ul>
                <li><strong>App research</strong>: understand permissions and components, verify the signature source, dissect the code structure and implementation approach — read an app the way you read an open-source project</li>
                <li><strong>Experience optimization</strong>: clean up redundant code and unused resources, trim languages as needed, making the app lighter, faster and more power-efficient</li>
                <li><strong>Localization / copy changes</strong>: add, delete and edit multilingual entries in resources.arsc, batch-translate and fill in missing strings, so the app better understands your users</li>
                <li><strong>UI improvements / new features</strong>: add, delete and edit layout elements, and pack local images into drawables in one step — see the result right after the change</li>
                <li><strong>Dex governance and refactoring</strong>: add classes, batch-clean unused classes, rename packages and classes to a standard form — references and the manifest are fully synchronized</li>
                <li><strong>Customization and repair</strong>: adjust the app identity for test scenarios, make precise Smali / byte / SO-level patches, and fix long-standing issues</li>
            </ul>
            <p class="intro-lead" style="margin-top:14px;">
                <strong>Our hope:</strong> may these capabilities be used to <strong>understand how things work</strong>, <strong>improve the experience</strong> and <strong>make apps better</strong> —
                for learning and research, quality improvement and value creation; please respect developers' work and comply with the law and license terms.
            </p>
            <p class="intro-lead" style="margin-top:18px;margin-bottom:12px;">Not sure how to start? Just say something like this (replace <span class="path">/xxx/…</span> with your own path):</p>

            <div class="example-box">
                <span class="example-label">Example 1 · Batch resource-table processing + full build flow</span>
                <div class="example-text">"Trim the multilingual string configurations of <span class="path">/xxx/xxx/xxx.apk</span>, add Chinese and English translations and change the default language to Japanese, then build, sign, verify, and install it on the phone and run it."</div>
            </div>

            <div class="example-box">
                <span class="example-label">Example 2 · UI improvement + new resources + image packaging</span>
                <div class="example-text">"Help me optimize <span class="path">/xxx/xxx/xxx.apk</span>: add a "Test" button below the "Copy registration code" button, with both the text and the Toast shown on click (hello, np mcp) using resources.arsc resource references, pack <span class="path">/xxx/xxx.png</span> into a drawable for the background image, then compile, sign, install on the phone and open it."</div>
            </div>

            <div class="example-box">
                <span class="example-label">Example 3 · Dex governance (slimming)</span>
                <div class="example-text">"Study the structure and reference relationships of a legacy SDK in <span class="path">/xxx/xxx/xxx.apk</span>: batch-clean the classes that are no longer used and rewrite references cleanly, then rename the package to a standard form, build, sign and install it back on the phone to verify everything works."</div>
            </div>

            <p class="intro-lead" style="margin-top:18px;">
                And then? Configure this page's address in your MCP client (such as Claude) and say the first sentence —
                the AI will pick tools, run the flow and install back on the phone to verify by itself; you just do the acceptance check.
            </p>
        </div>

        <!-- ========== Part 1: Tutorial ========== -->
        <div class="card">
            <h2>Tutorial</h2>
            <p style="margin-bottom:16px;">Using <a href="https://rikka-ai.com/download" target="_blank">RikkaHub</a> as an example, this shows how to configure and use the NP Manager MCP service.<br>
            RikkaHub is a simple and powerful Android AI chat client that supports mainstream API providers such as OpenAI, Google, Anthropic and DeepSeek.</p>

                <div class="step">
                    <div class="step-num">1</div>
                    <div class="step-content">
                        <p><strong>Download and install RikkaHub</strong></p>
                        <p>Visit <a href="https://rikka-ai.com/download" target="_blank">rikka-ai.com/download</a> to download the APK and install it on your device; you can also use the convenient direct download link below (arm64-v8a, no need to visit the official site).</p>
                        <p><a href="http://normalplayer.top:8991/member/view/fileDownload/RikkaHub_3.1.1.apk" download style="display:inline-block;padding:8px 18px;border:1px solid #4a90d9;border-radius:6px;color:#4a90d9;text-decoration:none;font-weight:bold;">⬇ Convenient download: RikkaHub 3.1.1 (arm64-v8a)</a></p>
                    </div>
                </div>

            <div class="step">
                <div class="step-num">2</div>
                <div class="step-content">
                    <p><strong>Add an AI provider</strong></p>
                    <p>Open RikkaHub, tap the <span class="code">Settings</span> button at the bottom left, go to the <span class="code">Providers</span> page, add the AI service you use (such as DeepSeek, OpenAI, etc.), and set the model to use.</p>
                </div>
            </div>

            <div class="step">
                <div class="step-num">3</div>
                <div class="step-content">
                    <p><strong>Configure the MCP server</strong></p>
                    <p>In the RikkaHub settings, find <span class="code">MCP Servers</span> and add a new MCP:</p>
                    <ul>
                        <li>Name: <span class="code">NPMCP</span> (customizable)</li>
                        <li>Enabled: turn the switch on</li>
                        <li>Transport type: choose <span class="code">Streamable HTTP</span></li>
                    </ul>
                    <div class="img-wrap">                  
                       <img src="./images/s3.jpg" alt="Screenshot: configuring the MCP server"/>
                    </div>
                </div>
            </div>

            <div class="step">
                <div class="step-num">4</div>
                <div class="step-content">
                    <p><strong>Start the NP Manager MCP service</strong></p>
                    <p>Open NP Manager, go to <span class="code">Tools → APK MCP</span> through the left navigation bar, and tap the <span class="code">Start service</span> button.</p>
                    <div class="highlight">After the service starts, tap the LAN address to copy the service address, in a format like <code>http://192.168.x.x:8787/mcp</code></div>
                </div>
            </div>

            <div class="step">
                <div class="step-num">5</div>
                <div class="step-content">
                    <p><strong>Enter the service address</strong></p>
                    <p>Paste the address copied in the previous step into the <span class="code">Service address</span> field of the RikkaHub MCP configuration, then save.</p>
                    <div class="img-wrap">                  
                       <img src="./images/s5.jpg" alt="Screenshot: entering the service address"/>
                    </div>
                </div>
            </div>

            <div class="step">
                <div class="step-num">6</div>
                <div class="step-content">
                    <p><strong>Start a new conversation</strong></p>
                    <p>Go back to the RikkaHub main screen, tap <span class="code">New chat</span>, and choose the model you have configured at the bottom.</p>
                </div>
            </div>

            <div class="step">
                <div class="step-num">7</div>
                <div class="step-content">
                    <p><strong>Enable MCP tools and start using them</strong></p>
                    <p>In the chat screen, tap the <span class="code">+</span> next to the input box, choose <span class="code">MCP Servers</span>, and set <span class="code">NPMCP</span> to enabled.</p>
                    <div class="highlight">Now you can ask the AI assistant in the chat to call NP Manager's MCP tools! For example:<br>
                    <em>"List all the apps installed on my phone"</em><br>
                    <em>"Show me the files in the /sdcard/Download/ directory"</em><br>
                    <em>"Analyze the permissions and component information of this APK"</em></div>
                    <div class="step-images">                  
                       <img src="./images/s7-1.jpg" alt="Enable MCP, step 1"/>
                       <img src="./images/s7-2.jpg" alt="Enable MCP, step 2"/>
                       <img src="./images/s7-3.jpg" alt="Enable MCP, step 3"/>
                    </div>
                </div>
            </div>

            <div class="divider">· · ·</div>

            <h3>Tips</h3>
            <ul>
                <li>Make sure the phone and the AI client are on the same LAN, or set up port forwarding on the phone</li>
                <li>The MCP service supports multiple clients connecting at the same time, each with its own independent session</li>
                <li>If the service address changes, just update the address in RikkaHub</li>
                <li>You can set the port and the maximum number of retained sessions in the MCP dialog</li>
                <li>The service stays alive using a foreground notification and a CPU WakeLock, and does not request Wi-Fi control permission; if the LAN connection is unstable, manually disable Wi-Fi sleep and add NP Manager to the battery-optimization whitelist</li>
                <li>Long tasks such as compression, signing and APK comparison are still subject to the MCP client's tool timeout; the service log records the requestId, tool name and duration to help locate the cause of an interruption</li>
                <li>Occasional "Connection refused / Failed to connect" errors are mostly caused by a momentary drop of the service process or the phone sleeping and cutting the network: sessions and uncommitted edits are saved on disk, so after the service recovers just reopen the same APK and continue without losing work; brief connection refusals during a hot update or manual service restart are expected — after reconnecting, simply retry as-is</li>
            </ul>
        </div>

        <!-- ========== Part 2: Tool overview ========== -->
        <div class="card">
            <h2>Available tools</h2>
            <p style="margin-bottom:16px;">The NP Manager MCP service provides the following tools, which the AI assistant can call directly in a conversation:</p>

            <div class="tool-grid">
                <nav class="group-nav" id="group-nav"><a href="#grp-1" data-target="grp-1">Open app</a><a href="#grp-2" data-target="grp-2">Inspect &amp; analyze</a><a href="#grp-3" data-target="grp-3">Content editing</a><a href="#grp-4" data-target="grp-4">Dex operations</a><a href="#grp-5" data-target="grp-5">SO libraries</a><a href="#grp-6" data-target="grp-6">Build &amp; install</a><a href="#grp-7" data-target="grp-7">Session management</a><a href="#grp-8" data-target="grp-8">General files</a><a href="#grp-9" data-target="grp-9">Helpers</a></nav>
                <div class="tool-group" id="grp-1">
                <div class="tool-group-title">Step 1 · Open the app<small>Every APK job starts here</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_open</div>
                    <div class="tool-desc">Opens an APK and creates a workspace; prepares the class list first, then warms up search in the background. Shows queueing reasons; switching APKs keeps the old workspace and its unsaved edits. The XML decode-cache status is reported honestly in three states: not scanned, partially scanned, fully scanned — even when fully scanned it names entries that failed to decode and lists them; plain-text XML takes part in search as text, and coverage that was not reached is never claimed as 100%.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_list_available_apks</div>
                    <div class="tool-desc">Finds available APKs; build outputs with the same name are grouped, and cleanup candidates can be previewed, though every item still has to be checked before deleting.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_pull_apk</div>
                    <div class="tool-desc">Extracts an installed app from the phone into an APK file. The first step for studying an installed app; the response includes total time and per-file time, so you know what to expect with large packages.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_edit_open</div>
                    <div class="tool-desc">Starts an editing session; all later changes happen inside the session and do not affect the source APK. If stale sessions exist, it tells you how to clean them up.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_close</div>
                    <div class="tool-desc">Deletes a temporary workspace that is no longer needed; first stops resource and code-reference warm-up, and if still busy it keeps the directory and asks you to retry later. Historical workspaces are not affected.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_release_cache</div>
                    <div class="tool-desc">Releases the cache held by a workspace when memory is tight, without closing the workspace; to keep resource decode results you can choose a soft release, so later reads do not pay the parsing cost again.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-07</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-2">
                <div class="tool-group-title">Understand it first · Inspect &amp; analyze<small>Info, permissions, code, resources — a full check-up</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_get_apk_info</div>
                    <div class="tool-desc">Shows an APK's basic profile: package name, version, size, permissions, components. Use it to get a first overview of any APK. For .apks/.xapk/.apkm it reads the main APK inside the package.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_manifest</div>
                    <div class="tool-desc">Reads the app's "manual": permissions, launcher activity and all component declarations.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_list</div>
                    <div class="tool-desc">Lists classes, files and resources in the APK; when the workspace or session has expired it prompts you to reopen, and even the compact output keeps the full error; when reading the baseline it reminds you that session edits are not included. When resource names are obfuscated, look them up by resource-id prefix starting with 0x (such as 0x7f08); a zero-result query suggests alternatives. When listing files in the package you can pass fields to request only a few fields such as name/size, which makes paged responses more than half as small. New "text entries" view: filters entries by file content to those that can really be read as text and gives the detected encoding (UTF-8 first, then GBK/GB18030); binary XML under res, the resource table and dex do not get mixed in, so you do not have to try-read files one by one when picking editable files.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_search</div>
                    <div class="tool-desc">Searches code, resources and SO symbols in the APK; for large packages the first warm-up and indexing are staggered, and when memory is insufficient it reports the failed stage and retry advice. Smali regex supports ^/$ line-start/line-end anchors. Searching XML layouts from a cold state has a scan budget: on timeout it returns partial results and coverage, a 0-hit result states plainly "coverage incomplete", and re-running as prompted continues the scan until it converges; pass "unlimited budget" to get everything at once, and a cold large package is automatically turned into a background task (returning a task id, an estimated time range and live decode progress), so it never hangs until the client times out. Viewing a single layout file does not need to wait for warm-up — only that one entry is decoded on demand, returning in milliseconds.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_prewarm_status</div>
                    <div class="tool-desc">Separately shows the queue, progress and failure counts of SO string and symbol warm-up, to help troubleshoot slow first searches; checking progress does not start any task.</div>
                    <span class="tool-tag">Read-only</span>
                    <span class="tool-birth">2026-10-16</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_outline_class</div>
                    <div class="tool-desc">Shows which methods and fields a class has; the dex_class locator is required, and passing className by mistake gives a clear hint with the correct form.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_read_text</div>
                    <div class="tool-desc">Reads code, layouts and text in the APK; read before editing. Defaults to a compact mode (educational notes are collapsed into short markers; pass compact=false for the full explanation), and baseline reads warn that session edits are not included. For non-UTF-8 text files such as GBK, pass encoding to display them correctly (detection prefers UTF-8 and reports GBK/GB18030 only for non-UTF-8; if detection fails it still shows UTF-8 with a suspected-garbled warning); such files cannot be edited as text and must be written back byte-wise. The response gives both a text-domain and a byte-domain version number, to avoid passing the wrong tool.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_read_resource</div>
                    <div class="tool-desc">Reads a resource's current value and reference chain; supports single or batch reads, defaults to compact mode, flags baseline risk when an editing session exists, and points to the exact location when a parameter is wrong. Binary file resources such as icons directly return their file path inside the package (marked rawValueFallback), ready for extraction; pass variant as * to get the values of all language/density variants at once.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_read_resource_tree</div>
                    <div class="tool-desc">Browses resource types and language configurations, filtered by type and kept collapsed; after expanding, copy the exact configuration path, and repeated baseline-risk notes are condensed. In the expanded view each type lists at most 20 configuration nodes by default (multi-language / multi-density packages no longer fill the response), the type node shows the total and the remaining entry point for the excess, and passing configLimit adjusts it or 0 fetches everything. entryOffset for windowed reads is the number of skipped matching entries; out-of-range values give a clear error and an alternative path for fetching by id.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_read_bytes</div>
                    <div class="tool-desc">Reads the raw bytes of a file in the APK; use it to verify binary content.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_signature</div>
                    <div class="tool-desc">Shows who signed the app, which certificate was used, and whether it has been repackaged. For .apks/.xapk/.apkm it likewise reads the main APK inside the package.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_entry_type</div>
                    <div class="tool-desc">Identifies what format a file in the APK really is (zip/png/dex/arsc/json/prof, etc., judged by file header, not by extension).</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_diff</div>
                    <div class="tool-desc">Compares two APKs: lists differences in classes, methods and files one by one; use it to compare before and after changes. Note that results are grouped by added/deleted/modified, so switch categories as prompted to see modifications; for large packages you can pass dexEntries to compare only the changed dex files (the build response gives the list directly), and if a full comparison is too slow use background mode and fetch the result afterwards. diffType=so is a read-only comparison of native libraries: each side can be a standalone ELF or an exact entry inside an archive (entryA/entryB are case-sensitive and never auto-pick the first SO), giving three independent conclusions — file bytes, structure and functions — with per-domain coverage; functions are compared only within ranges where the symbol is confirmed and size maps completely to executable bytes, and zero-size / duplicate-name / unknown-range cases are always marked "to be verified", never pretended identical. Mixed comparison of an archive and a standalone file is also supported.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_so_diff_read</div>
                    <div class="tool-desc">Reads the comparisonId obtained from np_apk_diff diffType=so: page by domain/category/search term, and use itemId to view metadata, hex bytes or function assembly (bounded window); call close when finished to release it. Results are bound to the current MCP session and expire after 15 minutes without access or after 2 hours; paging uses the same snapshot and does not rerun the analysis. Across architectures, structure/dependencies/symbols/bytes remain readable, while the function domain is clearly marked "not comparable".</div>
                    <span class="tool-tag">Read-only</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_xref_resource</div>
                    <div class="tool-desc">Finds where a resource is defined and where it is used; for file-type resources it lists the actual file path for each language or screen configuration.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-3">
                <div class="tool-group-title">Hands-on changes · Content editing<small>Edit code, edit copy, swap images, add and delete files</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_edit_text</div>
                    <div class="tool-desc">Modifies code and layout text in an APK session, supporting targeting by text, line and element; read first, then edit, and when a parameter is wrong the whole batch is rejected to avoid deleting content by mistake.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_read_java</div>
                    <div class="tool-desc">Converts an APK class's Smali to Java for easier reading; if conversion fails it automatically falls back to a Smali pseudo-code view (.line debug noise is collapsed by default; pass includeLineInfo=true for the raw view).</div>
                    <span class="tool-tag">Read-only</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_edit_resource</div>
                    <div class="tool-desc">Edits the resource table: adding, deleting and changing strings, styles and multi-language configurations all happen here; many entries can be batched in one call, and on failure the whole batch is rolled back so nothing is half-changed; before a batch you can do a trial run to preview the per-entry add/delete/rename list. Cloning language configurations supports language codes of all countries, unsupported codes come with an explanation, specified entries can be excluded along the way, and when rewriting a cloned configuration a single entry is enough; batch deletion has a confirmation threshold, and when replacing a whole section, entries that were left out are listed prominently at the top level.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_common_edit</div>
                    <div class="tool-desc">Changes settings such as the app name, version number and icon in one sentence; after writing it automatically reads back to verify, so there is no false success.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_edit_package_name</div>
                    <div class="tool-desc">Changes the app's package name (its identity). Use it when you need several versions installed side by side for testing. Every leftover of the old package name in the Manifest (file, line number, attribute) is listed together, so you do not need to search the full text manually. To get a random package name unrelated to the original, just turn on the "random package name" switch (the generated name is equally valid, usable on Android 5 and above).</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_patch_bytes</div>
                    <div class="tool-desc">Inserts, deletes or replaces bytes of a file inside the APK, with an optional preview; after writing, the full content is verified and restored on failure, and a failed rollback is reported explicitly. The version number must come from the byte domain (read_bytes or the byteTargetVersion of read_text); passing the text domain gives a clear error with the correct value.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_write_entry_bytes</div>
                    <div class="tool-desc">Writes an entire file into the APK in a single call: just provide hex or base64 bytes, so non-UTF-8 text such as GBK and small binary files no longer need a temporary file; the write has transactional verification and rolls back on failure.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-10-23</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_add_files</div>
                    <div class="tool-desc">Adds new files to the APK; when replacing an existing file it echoes the old size, old version and old CRC32 of the overwritten content, for later auditing.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_add_drawable</div>
                    <div class="tool-desc">Turns an image into an image resource in the app in one step. Use it to add an icon or change a background.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-28</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_delete_files</div>
                    <div class="tool-desc">Deletes files from the APK; when the deleted file is one that an image resource newly registered in the session points to, the resource registration is cleared as well.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_extract_files</div>
                    <div class="tool-desc">Exports files from the APK to phone storage.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-4">
                <div class="tool-group-title">Dex code-level operations<small>Add, delete, change, query and rename classes</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_stats</div>
                    <div class="tool-desc">Shows the code scale of the app: how many classes, how many methods and how they are distributed; multiple classes.dex files are shown in natural numeric order, and repeated queries reuse the content-version cache.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_xref</div>
                    <div class="tool-desc">Finds "who uses this class or method"; check the impact scope before deleting or changing code; Unicode-obfuscated class names such as PUA characters are also supported.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_patch_instructions</div>
                    <div class="tool-desc">Modifies code by instruction position, supporting several changes at once; when conditions allow it builds quickly, otherwise it explains why and uses a full build.</div>
                    <span class="tool-tag destructive">Write</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_delete_classes</div>
                    <div class="tool-desc">Batch-deletes unneeded classes, and can delete a whole package at once. Before deleting it rehearses the impact, and can even trace hidden dangling references such as "old references from before a rename"; the build health check blocks once more.</div>
                    <span class="tool-tag">Write</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_add_class</div>
                    <div class="tool-desc">Adds a new class to the app; the result carries each new class's classTargetVersion, to be used directly when editing that class later. When no placement is specified it automatically chooses the cheapest one, so a large package does not recompile an entire dex just to add one class; the first add on a large package automatically goes to the background and notifies when done, so no need to watch it.</div>
                    <span class="tool-tag">Write</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_create</div>
                    <div class="tool-desc">Creates a new dex code file.</div>
                    <span class="tool-tag">Write</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_rename_class</div>
                    <div class="tool-desc">Renames a class; every place that uses it is synchronized automatically.</div>
                    <span class="tool-tag">Write</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_dex_rename_package</div>
                    <div class="tool-desc">Batch-renames an entire package; all references are synchronized automatically. For large packages, both the preview and the actual rename automatically become background tasks that can be cancelled at any time; the first time estimate is conservative and is calibrated automatically from the measured run after one run.</div>
                    <span class="tool-tag">Write</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-5">
                <div class="tool-group-title">Native (SO libraries)<small>Analysis and modification of native code</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_inspect</div>
                    <div class="tool-desc">Analyzes the overall structure of an SO native library: architecture, number of sections, which libraries it depends on.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_read_items</div>
                    <div class="tool-desc">Lists details of an SO library such as functions, symbols and dependencies.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_map_address</div>
                    <div class="tool-desc">Converts one or more SO addresses to and from file offsets.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_disassemble</div>
                    <div class="tool-desc">Translates machine code in an SO into assembly instructions, locating by address or symbol name; misaligned addresses or conflicting instruction modes are reported explicitly.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_xref</div>
                    <div class="tool-desc">Finds who in an SO references an exact byte address or symbol, covering both code and data; instruction modes of different architectures cannot be mixed.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_function_cfg</div>
                    <div class="tool-desc">Shows the execution flow of an SO function, identifying returns, branches and indirect calls; locate by a correctly aligned address or a function symbol.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_pseudocode</div>
                    <div class="tool-desc">Translates a native function into human-readable pseudo-code to help understand the logic; view-only, use the patch tools to make changes. Some complex constructs may render inaccurately; cross-check with the disassembly when in doubt.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-06</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_patch_instructions</div>
                    <div class="tool-desc">Modifies SO assembly instructions for ARM, Thumb, ARM64, x86 and x64, with an optional CPU extension; shares validation with the UI; start an editing session first.</div>
                    <span class="tool-tag">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_native_patch_string</div>
                    <div class="tool-desc">Modifies strings in an SO, keeping the original address and verifying the full byte range. Short values are padded with null characters, and a warning is given when a newline might be overwritten.</div>
                    <span class="tool-tag">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-6">
                <div class="tool-group-title">Build &amp; install<small>Health check, packaging, signing, installing, launching</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_edit_check</div>
                    <div class="tool-desc">Before packaging, checks resources, code and leftover references, gives a pass/fail result, and predicts the code patch path under the default options; the actual execution result is viewed after the build.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_session_diff</div>
                    <div class="tool-desc">Reconcile after editing: see at a glance which classes and methods this session changed relative to the original package and where, binary patches in .so files count too, with no need to package and compare first; if nothing was actually changed it says so plainly.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-09</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_verify_dex</div>
                    <div class="tool-desc">Checks the static risks of the APK's code and can combine this with system verification, handling class by class to lower peak memory; unfinished checks are explicitly marked and must not be taken as the whole package passing.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-28</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_verify_status</div>
                    <div class="tool-desc">Shows the progress and result of background tasks, and can also stop them midway; for index tasks you can view the queueing reason and processing stage, and on failure the specific reason and repair advice are kept.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_build</div>
                    <div class="tool-desc">Packages and signs the session's changes, showing the actual patch path or the reason for re-encoding; automatic cleanup can be skipped for a single run, and when cleaning, the freshly generated APK is protected. Pass outputPath to put the product directly into the target directory, saving a copy; the build includes all gates, so a successful output is the authoritative conclusion and there is no need to run an edit check again. Historical failures count only real write failures; wrong parameters or blocks by encoding/version guards are not counted.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_build_plan</div>
                    <div class="tool-desc">Before building, shows the changes, check results and suggestions; automatic-cleanup candidates can be previewed, and previewing does not delete files or change preferences.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_sign_apk</div>
                    <div class="tool-desc">Signs the APK — a signature is required to install it on a phone; use it when you want to change the signature after a build. For .apks/.xapk/.apkm the inner APKs are all re-signed before being packaged again.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_install</div>
                    <div class="tool-desc">Installs or reinstalls an APK; the system confirmation dialog needs manual handling; the result keeps the before/after install state and task association, and says so explicitly when it cannot be confirmed. Split packages .apks/.xapk/.apkm can be installed directly.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_launch</div>
                    <div class="tool-desc">Launches an installed app and verifies the foreground; if the launch output clearly indicates a system restriction, it attaches the evidence and troubleshooting advice.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_display_open</div>
                    <div class="tool-desc">Opens an app on a background virtual display while the main screen stays usable. Requires Root or Shizuku and Android 11 or higher. When Shizuku runs as root, a separate host is started and its uid is not changed.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-11-18</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_display_close</div>
                    <div class="tool-desc">Closes the virtual secondary display and returns moved apps to the main screen. If they cannot be returned, the secondary display is kept open to avoid losing a task in use.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-11-18</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_display_action</div>
                    <div class="tool-desc">Taps, swipes, presses keys or types on an open virtual secondary display. Failures never fall back to the main screen.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-11-18</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_screenshot</div>
                    <div class="tool-desc">Captures the phone's current screen to an image; you can specify waiting for an app to be in the foreground before capturing, and capturing the wrong app gives a clear warning. When the foreground is not the target app at the moment of capture, the image is saved as "path+.mismatch" by default, to avoid using another app's screenshot as evidence for the target (savedTo/capturedPackage in the response show the real file and the package actually captured; captureOnMismatch=true restores the old behavior).</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-30</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_status</div>
                    <div class="tool-desc">Shows in one step whether backends such as Root and Shizuku are available and which capabilities exist; call it first when the device situation is unclear.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-03</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_ui_dump</div>
                    <div class="tool-desc">Captures the current page's widget tree so the AI can understand what is on the screen; when a package name is specified only that app's widgets are returned, avoiding mixing in other apps' UI; unavailable without Root/Shizuku.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-30</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_ui_assert</div>
                    <div class="tool-desc">Asserts that a widget exists / does not exist on the screen and automatically reports pass or fail; when the target app is not in the foreground the result is always treated as "undecided", so text from another app cannot fake a pass; when a cold start takes too long it likewise says so instead of hanging; whether a Toast appeared can also be detected automatically (only the window is judged, text is not read), and the text content still needs a manual look at the screenshot.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_ui_click</div>
                    <div class="tool-desc">Clicks a widget on the screen, optionally taking a screenshot as evidence; if the app was sent to the background it is brought back automatically before clicking; when a package name is specified widgets are searched only in the target app, preventing mis-clicks on same-named buttons in other apps. To confirm automatically whether a Toast appeared, add the expectToast parameter.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_ui_input</div>
                    <div class="tool-desc">Types text into an input box; if the app is in the background it is brought back automatically before typing. After typing it reads the box back to confirm the text was really written, and if not it retries once automatically and reports honestly.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_logcat</div>
                    <div class="tool-desc">Reads the device log; supports queries by time range and the crash buffer and returns the log coverage time; with sinceMs it filters by time first and then truncates, so the first page hits historical logs near the target moment, and when one page is not enough it gives a continuation cursor that moves back in time; when the requested time window is earlier than the log buffer it says plainly "no logs in window" and never passes boundary information off as log content; when filtering by package name and the process id cannot be found, it automatically tries several ways to locate it or falls back to package-name matching instead of erroring; when cross-package observation is restricted, do not judge crashes from it — use the crash report tool for stability issues; the number of output lines is bounded by the requested limit with a size estimate attached, and over-limit crash stacks are trimmed per whole event while the exception header stays complete.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_crash_report</div>
                    <div class="tool-desc">Queries, within a limited budget and by package name, persisted Java/native crashes, ANRs and available tombstone summaries; on timeout it returns partial results instead of hanging; when the process exits after a click, use it first to locate the cause, then retry UI verification.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-02</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_device_smoke_test</div>
                    <div class="tool-desc">One-step smoke test: automatically launches the app, taps/types in order, asserts, takes screenshots and checks logs; assertions are judged on the latest UI after each step completes; the keyboard is dismissed automatically after typing, and when the foreground is taken over the app is brought back and the test continues; the whole run is protected by a server-side time budget, so however long the steps are, the request will not be dragged to a client timeout.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_runtime_report</div>
                    <div class="tool-desc">With the user's consent, aggregates installed-app information, the current UI, screenshots and log evidence; crash detection merges two sources — logs and the system DropBox records — (crashes that logs cannot catch, such as an immediate crash right after installation, are also detected; only records from the last 30 minutes are used to prevent false positives from history); a stage skipped because of exceeding the budget is not counted as a failure, and only a genuine failure is marked partial and named; for diagnostic aid only, not a formal acceptance test.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_hash_files</div>
                    <div class="tool-desc">Compares file fingerprints before and after the build, confirming that the changes really made it into the package.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-7">
                <div class="tool-group-title">Session management<small>View and clean up editing sessions</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_session_list</div>
                    <div class="tool-desc">Lists all editing sessions, with what each one changed clear at a glance; on a write conflict, look here to see who is holding the lock.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-28</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_session_delete</div>
                    <div class="tool-desc">Deletes editing sessions that are no longer used, for cleanup.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-28</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_apk_session_gc</div>
                    <div class="tool-desc">Previews first, then batch-cleans stale editing sessions; uncommitted changes are protected by default, so nothing is deleted by mistake.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-10-01</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-8">
                <div class="tool-group-title">General files &amp; system<small>Phone file operations, useful even without an APK</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_list_directory</div>
                    <div class="tool-desc">Lists what is in a folder on the phone, for finding files; places without permission are honestly reported and not disguised as empty folders; directories where only part is visible, such as /data, are also stated to have an incomplete listing.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_get_file_info</div>
                    <div class="tool-desc">Checks how big a file is and when it was modified, for confirming whether a file exists; over a privileged channel it gives an explicit readable/writable conclusion (marked when it cannot be determined).</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_search_text_in_files</div>
                    <div class="tool-desc">Searches text across multiple files, automatically skipping binary files; large directories are searched page by page, and when one page cannot finish it gives a continuation token to hand back and keep scanning.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_search_text</div>
                    <div class="tool-desc">Searches text in a single file, supporting regex and paging, with matched line numbers counted from 1; to page, hand over to the continue-reading tool as prompted.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_read_text</div>
                    <div class="tool-desc">Reads text by lines, supporting large files; a few safe system-information files can be viewed through restricted reads, and cannot be edited here.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_edit_text</div>
                    <div class="tool-desc">Replaces, inserts or deletes content of text files, protected against overwriting by a version lock; when parameters are misspelled or write content is missing the whole batch is rejected, and deleting text requires explicitly giving empty content.</div>
                    <span class="tool-tag">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_read_bytes</div>
                    <div class="tool-desc">Views a file's hex bytes by window; a few system-information files can also be read safely, and special files such as device nodes are rejected.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_patch_bytes</div>
                    <div class="tool-desc">Modifies file content by integer byte position, supporting insert, delete and replace; the file version is checked before modifying, and if any patch does not match nothing in the batch is changed.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_search_bytes</div>
                    <div class="tool-desc">Searches hex bytes in a file or an archive entry (after extraction), supporting several patterns at once, password-protected archives and cross-entry continued scanning; entry prefix filtering uses the top-level entryPrefix matched against the full entry path; a full-range search scans the whole range without truncation; if the archive itself yields no match it reminds you to extract first; a denied permission is clearly reported as PERMISSION_DENIED with recovery guidance, instead of a vague scan failure.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_hash_files</div>
                    <div class="tool-desc">Computes fingerprints of files or archive entries to verify content; a few safe system-information files are supported, and every item that fails explains why.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_compress</div>
                    <div class="tool-desc">Packs and compresses files into formats such as zip and 7z; zip and 7z support creating encrypted archives with a password. When packing a folder, the folder name is kept as a prefix, and the response attaches the list of real entry names, so there is no need to guess names.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_extract</div>
                    <div class="tool-desc">Extracts an archive and takes out the files inside.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_list_archive</div>
                    <div class="tool-desc">Shows which files are in an archive without extracting: filter by path prefix, wildcard and file/directory, with results returned in pages; for encrypted archives pass the password first.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-23</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_edit_zip</div>
                    <div class="tool-desc">Edits a zip package directly: add, delete and replace files without extracting and repacking first.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_exists</div>
                    <div class="tool-desc">Asks whether a file exists; places where permissions prevent seeing are honestly reported, and it never falsely claims nonexistence.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_delete</div>
                    <div class="tool-desc">Deletes a file or folder (confirmation required to guard against slips; preview mode needs no confirmation; system directories are always refused).</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_output_cleanup</div>
                    <div class="tool-desc">Cleans up duplicate old outputs in the MCP output directory: keeps the newest few of each group and deletes the extras; original files you placed manually and the source APK of a workspace in use are permanently protected. Preview first, then confirm — never deletes by mistake.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-10-06</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_move</div>
                    <div class="tool-desc">Moves or renames a file (the source file disappears — this is a move, not a copy; use a copy tool if you want to keep the original).</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_download_add</div>
                    <div class="tool-desc">Adds HTTP, HLS and DASH links to the download queue, in batches, and automatically carries the source page and request headers; HLS can be limited to a maximum quality, tasks download in the background, and completion can be checked with the list.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-11-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_download_list</div>
                    <div class="tool-desc">Shows the download queue and finished tasks: progress, byte progress, speed, status, category and merge status at a glance; read-only.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-11-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_download_control</div>
                    <div class="tool-desc">Controls a download task: pause, resume, retry, move to top, delete, or verify the file by SHA-256; deleting files requires explicit confirmation, so nothing is deleted by mistake.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-11-29</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_write_file</div>
                    <div class="tool-desc">Saves text as a file on the phone; when no encoding is specified it defaults to UTF-8 (files in legacy encodings still require the encoding to be stated); overwriting an existing file requires explicit confirmation, and system-protected directories cannot be written.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_file_append</div>
                    <div class="tool-desc">Appends content to the end of a file without touching the existing part; multi-line content can be passed in blocks using the contentChunks array, so line breaks are not escaped by the client; when no encoding is specified it defaults to UTF-8 (files in legacy encodings still require the encoding to be stated).</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_write_file_from</div>
                    <div class="tool-desc">Transfers a file from the computer to the phone. Use it for large files such as images and archives.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_execute_shell</div>
                    <div class="tool-desc">Executes a shell command and returns structured stdout, stderr and exit code; you can dryRun first to preview the risk classification, and high-risk operations still require explicit confirmation.</div>
                    <span class="tool-tag destructive">Write</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_list_installed_apps</div>
                    <div class="tool-desc">Lists which apps are installed on the phone, searchable and sortable by time or size; use it to find out what is installed or to look up a given app.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                    </div>
                </div>
                <div class="tool-group" id="grp-9">
                <div class="tool-group-title">Helper tools<small>Paged continuation, reading the manual</small><span class="chev" aria-hidden="true"></span></div>
                    <div class="tool-group-body">
                <div class="tool-item">
                    <div class="tool-name">np_apk_continue</div>
                    <div class="tool-desc">Continues to the next page of the last search, list or local-file paged result; the cursor in the previous page's nextActions must be copied exactly and cannot be rewritten by hand.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_help</div>
                    <div class="tool-desc">Lets the AI look up the full description and usage topics of tools on demand; when an error occurs you can look up the official handling advice by error code.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-27</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_get_time_info</div>
                    <div class="tool-desc">Checks the phone's current time, date and time zone, for scheduling timed device tasks; for the computer's time, check the host-side clock.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-09-30</span>
                </div>
                <div class="tool-item">
                    <div class="tool-name">np_get_session_stats</div>
                    <div class="tool-desc">Reports call counts, durations and the slowest calls, for review by stage; the workspace ledger can be queried across restarts, background task durations are listed separately, and the call time span and cumulative duration are shown separately. Local-file calls with no workspace ownership are disclosed separately; when querying by time window it no longer gives an easily misread coverage rate, and instead shows two absolute values side by side, "attributed calls in window" and "process-level calls in this pool" (the local pool has no per-call timestamps), and the explanation of how in-window local calls are counted is kept even in the compact mode.</div>
                    <span class="tool-tag">Read-only</span>
                        <span class="tool-birth">2026-10-08</span>
                </div>
                    </div>
                </div>
            </div>
        </div>
<?php } ?>
        <div class="footer">
            NP Manager &mdash; <?php echo np_t('MCP Service v1.1', 'MCP Service v1.1', 'Служба MCP v1.1'); ?><br>
            <span style="font-size:13px;color:#9ca3af;"><?php echo np_t('Last updated: 2026-10-07', 'Last updated: 2026-10-07', 'Последнее обновление: 2026-10-07'); ?></span>
        </div>

    </div>
    <script>
        // Tool count is computed automatically: follows the number of tool-name entries below, avoiding manual maintenance drifting out of sync
        (function () {
            var badge = document.getElementById("tool-count-badge");
            if (!badge) return;
            var count = document.querySelectorAll(".tool-name").length;
            badge.textContent = (<?php echo json_encode(np_t('%d tools available', '%d tools available', '%d инструментов доступно')); ?>).replace("%d", count);
        })();

        // Group accordion + anchor navigation: first group expanded by default, click a title to toggle, click navigation to jump to a group
        (function () {
            var groups = Array.prototype.slice.call(document.querySelectorAll(".tool-group"));
            if (!groups.length) return;
            function setGroupOpen(g, open) { g.classList.toggle("collapsed", !open); }
            groups.forEach(function (g, i) { setGroupOpen(g, i === 0); });
            document.querySelectorAll(".tool-group-title").forEach(function (t) {
                t.addEventListener("click", function () {
                    var g = t.parentElement;
                    var wasOpen = !g.classList.contains("collapsed");
                    groups.forEach(function (x) { setGroupOpen(x, false); });
                    if (!wasOpen) setGroupOpen(g, true);
                });
            });
            var nav = document.getElementById("group-nav");
            if (!nav) return;
            nav.querySelectorAll("a").forEach(function (a) {
                a.addEventListener("click", function (e) {
                    e.preventDefault();
                    var g = document.getElementById(a.getAttribute("data-target"));
                    if (!g) return;
                    groups.forEach(function (x) { setGroupOpen(x, false); });
                    setGroupOpen(g, true);
                    nav.querySelectorAll("a").forEach(function (x) { x.classList.remove("active"); });
                    a.classList.add("active");
                    g.scrollIntoView({ behavior: "smooth", block: "start" });
                });
            });
        })();
    </script>
</body>
</html>
