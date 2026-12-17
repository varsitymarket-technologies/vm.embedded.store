<style>
    :root {
        --bg-main: #212121;
        --sidebar-bg: #171717;
        --surface: #2f2f2f;
        --surface-hover: #383838;
        --border-color: rgba(255, 255, 255, 0.08);
        --border-strong: rgba(255, 255, 255, 0.14);
        --text-main: #ececec;
        --text-muted: #9b9b9b;
        --primary-accent: #10a37f;
        --primary-accent-hover: #0e906f;
        --danger: #ef4444;
    }

    * {
        box-sizing: border-box;
    }

    .modal-overlay {
        position: fixed;
        inset: 0;
        background: #212121;
        display: flex;
        z-index: 9999;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease, visibility 0.3s ease;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        color: var(--text-main);
    }

    .modal-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    /* Ambient Parallax Canvas */
    #ambientCanvas {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 0;
    }

    .setup-container {
        position: relative;
        z-index: 1;
        width: 100%;
        height: 100%;
        display: flex;
        overflow: hidden;
        background: transparent;
    }

    /* Left Sidebar (ChatGPT-style) */
    .setup-sidebar {
        width: 260px;
        flex-shrink: 0;
        background: var(--sidebar-bg);
        border-right: 1px solid var(--border-color);
        padding: 1.25rem 0.75rem;
        display: flex;
        flex-direction: column;
    }

    .sidebar-header {
        padding: 0.5rem 0.75rem 1.25rem;
        margin-bottom: 0.5rem;
        border-bottom: 1px solid var(--border-color);
    }

    .sidebar-header h2 {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-main);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .sidebar-header p {
        font-size: 0.78rem;
        color: var(--text-muted);
        margin: 0.35rem 0 0;
    }

    .nav-steps {
        list-style: none;
        padding: 0;
        margin: 0.75rem 0 0;
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .nav-step {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.65rem 0.75rem;
        border-radius: 8px;
        color: var(--text-muted);
        font-size: 0.875rem;
        transition: background 0.18s ease, color 0.18s ease;
        cursor: default;
    }

    .nav-step.active {
        background: var(--surface);
        color: var(--text-main);
        font-weight: 500;
    }

    .nav-step.completed {
        color: var(--text-main);
    }

    .step-num {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        border: 1.5px solid var(--border-strong);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 600;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }

    .nav-step.active .step-num {
        border-color: var(--text-main);
        color: var(--text-main);
    }

    .nav-step.completed .step-num {
        background: var(--primary-accent);
        border-color: var(--primary-accent);
        color: #fff;
    }

    .sidebar-footer {
        margin-top: auto;
        padding: 0.75rem;
        border-top: 1px solid var(--border-color);
        font-size: 0.75rem;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .ambient-toggle {
        background: transparent;
        border: 1px solid var(--border-color);
        color: var(--text-muted);
        padding: 0.25rem 0.55rem;
        border-radius: 6px;
        font-size: 0.7rem;
        cursor: pointer;
    }

    .ambient-toggle:hover {
        color: var(--text-main);
        border-color: var(--border-strong);
    }

    /* Main Content Area */
    .setup-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-width: 0;
        height: 100%;
    }

    .setup-content > form {
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .form-header {
        padding: 1rem 2rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: rgba(33, 33, 33, 0.85);
    }

    .form-header h3 {
        font-size: 1rem;
        font-weight: 600;
        margin: 0;
        color: var(--text-main);
    }

    .step-progress-pill {
        font-size: 0.75rem;
        color: var(--text-muted);
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
        background: var(--surface);
        border: 1px solid var(--border-color);
    }

    .form-body {
        flex: 1;
        padding: 2.25rem 2rem;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .chat-column {
        width: 100%;
        max-width: 680px;
    }

    /* AI Companion Row */
    .companion-row {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        margin-bottom: 1.5rem;
    }

    .companion-orb {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
    }

    .companion-whisper {
        font-size: 0.82rem;
        color: var(--text-muted);
        background: var(--surface);
        border: 1px solid var(--border-color);
        padding: 0.45rem 0.85rem;
        border-radius: 12px;
        transition: border-color 0.2s ease, color 0.2s ease;
    }

    .companion-whisper.oops {
        border-color: var(--danger);
        color: #fca5a5;
    }

    .companion-whisper.approved {
        border-color: var(--primary-accent);
        color: #a7f3d0;
    }

    /* Step Content */
    .form-step-content {
        display: none;
        animation: stepSlideIn 0.28s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .form-step-content.active {
        display: block;
    }

    @keyframes stepSlideIn {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-step-content p {
        color: var(--text-muted);
        font-size: 0.95rem;
        line-height: 1.55;
        margin-top: 0;
    }

    .form-step-content h4 {
        color: var(--text-main);
    }

    /* Inputs */
    .input-group {
        margin-bottom: 1.25rem;
    }

    label {
        display: block;
        font-size: 0.82rem;
        font-weight: 500;
        color: var(--text-muted);
        margin-bottom: 0.45rem;
    }

    input[type="text"],
    input[type="email"],
    select,
    textarea {
        width: 100%;
        padding: 0.85rem 1rem;
        border: 1px solid var(--border-strong);
        border-radius: 12px;
        font-size: 0.95rem;
        background: var(--surface);
        color: var(--text-main);
        transition: border-color 0.18s ease, background 0.18s ease;
        font-family: inherit;
    }

    input:focus,
    select:focus,
    textarea:focus {
        outline: none;
        border-color: rgba(255, 255, 255, 0.4);
        background: var(--surface-hover);
    }

    textarea {
        min-height: 108px;
        resize: vertical;
    }

    /* Domain Selector */
    .domain-choice {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.85rem;
        margin-bottom: 1.5rem;
    }

    .choice-card {
        border: 1px solid var(--border-strong);
        border-radius: 12px;
        padding: 1.15rem 1rem;
        cursor: pointer;
        transition: all 0.18s ease;
        text-align: left;
        background: var(--surface);
    }

    .choice-card:hover {
        background: var(--surface-hover);
        border-color: rgba(255, 255, 255, 0.25);
    }

    .choice-card.selected {
        border-color: var(--primary-accent);
        background: rgba(16, 163, 127, 0.08);
    }

    .choice-card i {
        font-size: 1.1rem;
        margin-bottom: 0.6rem;
        color: var(--text-muted);
        display: block;
    }

    .choice-card.selected i {
        color: var(--primary-accent);
    }

    .choice-card span {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-main);
    }

    .choice-card small {
        display: block;
        margin-top: 0.2rem;
        font-size: 0.78rem;
        color: var(--text-muted);
    }

    /* Checkbox cards */
    .check-card {
        margin-top: 1rem;
        border: 1px solid var(--border-strong);
        border-radius: 12px;
        padding: 1rem 1.15rem;
        background: var(--surface);
        transition: border-color 0.18s ease;
    }

    .check-card:hover {
        border-color: rgba(255, 255, 255, 0.25);
    }

    .check-card label {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        cursor: pointer;
        margin: 0;
        color: var(--text-main);
    }

    .check-card input[type="checkbox"] {
        width: 18px;
        height: 18px;
        margin-top: 2px;
        accent-color: var(--primary-accent);
        flex-shrink: 0;
        cursor: pointer;
    }

    /* Footer */
    .form-footer {
        padding: 1rem 2rem 1.25rem;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: center;
        background: rgba(33, 33, 33, 0.9);
    }

    .footer-inner {
        width: 100%;
        max-width: 680px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    button {
        padding: 0.65rem 1.25rem;
        border-radius: 999px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.18s ease;
        border: none;
        font-size: 0.875rem;
    }

    .btn-next {
        background: var(--text-main);
        color: #111;
    }

    .btn-next:hover {
        background: #fff;
        transform: translateY(-1px);
    }

    .btn-prev {
        background: var(--surface);
        color: var(--text-main);
        border: 1px solid var(--border-strong);
    }

    .btn-prev:hover {
        background: var(--surface-hover);
    }

    .btn-prev.hidden {
        visibility: hidden;
    }

    /* Right Live Blueprint Panel */
    .blueprint-panel {
        width: 280px;
        flex-shrink: 0;
        background: var(--sidebar-bg);
        border-left: 1px solid var(--border-color);
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .blueprint-title {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--text-muted);
        margin: 0;
    }

    .blueprint-card {
        background: var(--surface);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 0.9rem;
        display: flex;
        flex-direction: column;
        gap: 0.7rem;
    }

    .bp-row {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
    }

    .bp-label {
        font-size: 0.7rem;
        color: var(--text-muted);
    }

    .bp-val {
        font-size: 0.84rem;
        color: var(--text-main);
        word-break: break-word;
    }

    .bp-val.empty {
        color: #6b7280;
        font-style: italic;
    }

    /* Error banner */
    .setup-error-banner {
        display: none;
        position: fixed;
        top: 1.25rem;
        left: 50%;
        transform: translateX(-50%);
        background: var(--danger);
        color: #fff;
        padding: 0.7rem 1.35rem;
        border-radius: 10px;
        font-size: 0.875rem;
        font-weight: 500;
        z-index: 10000;
        max-width: 90vw;
        text-align: center;
        animation: stepSlideIn 0.25s ease;
    }

    .setup-error-banner.visible {
        display: block;
    }

    .field-error {
        border-color: var(--danger) !important;
    }

    /* Companion Eye / Ring Motion */
    @keyframes ringSpin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .orb-ring {
        transform-origin: 24px 24px;
        animation: ringSpin 14s linear infinite;
    }

    @media (prefers-reduced-motion: reduce) {
        .orb-ring,
        .form-step-content {
            animation: none !important;
        }
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .blueprint-panel {
            display: none;
        }
    }

    @media (max-width: 768px) {
        .setup-container {
            flex-direction: column;
        }

        .setup-sidebar {
            width: 100%;
            padding: 0.75rem;
            border-right: none;
            border-bottom: 1px solid var(--border-color);
        }

        .sidebar-header,
        .sidebar-footer {
            display: none;
        }

        .nav-steps {
            flex-direction: row;
            overflow-x: auto;
            margin-top: 0;
        }

        .nav-step {
            white-space: nowrap;
            padding: 0.45rem 0.75rem;
        }

        .form-header,
        .form-body,
        .form-footer {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .domain-choice {
            grid-template-columns: 1fr;
        }
    }
</style>

<div id="setupErrorBanner" class="setup-error-banner"></div>
<div class="modal-overlay active" id="modalOverlay">
    <canvas id="ambientCanvas" aria-hidden="true"></canvas>

    <div class="setup-container">
        <!-- Sidebar -->
        <aside class="setup-sidebar">
            <div class="sidebar-header">
                <h2>Store Setup</h2>
                <p>Launch your store in minutes</p>
            </div>
            <ul class="nav-steps">
                <li class="nav-step active" data-step-nav="0">
                    <div class="step-num">1</div>
                    <span>Store identity</span>
                </li>
                <li class="nav-step" data-step-nav="1">
                    <div class="step-num">2</div>
                    <span>Domain setup</span>
                </li>
                <li class="nav-step" data-step-nav="2">
                    <div class="step-num">3</div>
                    <span>Business profile</span>
                </li>
                <li class="nav-step" data-step-nav="3">
                    <div class="step-num">4</div>
                    <span>Launch</span>
                </li>
            </ul>
            <div class="sidebar-footer">
                <span>Ambient FX</span>
                <button type="button" class="ambient-toggle" id="ambientToggle">Pause</button>
            </div>
        </aside>

        <!-- Content Area -->
        <main class="setup-content">
            <form method="POST" action="" id="setupForm" onsubmit="return handleFinalSubmit(event)">
                <div class="form-header">
                    <h3 id="stepTitle">Store Identity</h3>
                    <span class="step-progress-pill" id="stepCounter">Step 1 of 4</span>
                </div>

                <div class="form-body">
                    <div class="chat-column">
                        <!-- Interactive Companion Orb -->
                        <div class="companion-row">
                            <svg class="companion-orb" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                                <circle class="orb-ring" cx="24" cy="24" r="21" stroke="rgba(255,255,255,0.2)" stroke-width="1.2" stroke-dasharray="10 6 4 6"/>
                                <circle cx="24" cy="24" r="15" fill="#2f2f2f" stroke="rgba(255,255,255,0.16)" stroke-width="1.2"/>
                                <g id="companionEyes">
                                    <circle id="eyeLeft" cx="19" cy="23" r="2.1" fill="#ececec"/>
                                    <circle id="eyeRight" cx="29" cy="23" r="2.1" fill="#ececec"/>
                                </g>
                            </svg>
                            <div class="companion-whisper" id="companionWhisper">
                                Tell me your store’s name and I’ll start building your blueprint.
                            </div>
                        </div>

                        <!-- Step 1: Identity -->
                        <div class="form-step-content active" id="step0">
                            <p style="margin-bottom: 1.5rem;">Give your store a name and the contact details customers will see.</p>
                            <div class="input-group">
                                <label>Website Name</label>
                                <input name="wb_name" type="text" placeholder="e.g. My Awesome Boutique" required>
                            </div>
                            <div class="input-group">
                                <label>Store Email (Optional)</label>
                                <input name="wb_email" type="email" placeholder="e.g. info@myawesomeboutique.com">
                            </div>
                            <div class="input-group">
                                <label>Store Contact (Optional)</label>
                                <input name="wb_contact" type="text" placeholder="e.g. 081 234 5678">
                            </div>
                        </div>

                        <!-- Step 2: Domain -->
                        <div class="form-step-content" id="step1">
                            <p style="margin-bottom: 1.5rem;">Choose how customers will reach your storefront.</p>

                            <input type="hidden" name="domain_type" id="domainType" value="subdomain">
                            <div class="domain-choice">
                                <?php if (isset($_SERVER['PARENT_DOMAIN'])): ?>
                                    <div class="choice-card selected" id="choiceSubdomain" onclick="setDomainType('subdomain')">
                                        <i class="fas fa-magic"></i>
                                        <span>Free subdomain</span>
                                        <small>*.<?php echo $_SERVER['PARENT_DOMAIN']; ?></small>
                                    </div>
                                <?php endif; ?>
                                <div class="choice-card <?php echo !isset($_SERVER['PARENT_DOMAIN']) ? 'selected' : ''; ?>"
                                    id="choiceCustom" onclick="setDomainType('custom')">
                                    <i class="fas fa-globe"></i>
                                    <span>Own domain</span>
                                    <small>e.g. yourstore.com</small>
                                </div>
                            </div>

                            <div class="input-group" id="subdomainWrap" <?php echo !isset($_SERVER['PARENT_DOMAIN']) ? 'style="display:none"' : ''; ?>>
                                <label>Choose your subdomain</label>
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <input name="subdomain_prefix" type="text" placeholder="mystore" style="text-align: right;">
                                    <span style="font-weight: 500; color: var(--text-muted); white-space: nowrap;"><?php echo $_SERVER['PARENT_DOMAIN'] ?? ''; ?></span>
                                </div>
                            </div>

                            <div class="input-group" id="customDomainWrap" <?php echo isset($_SERVER['PARENT_DOMAIN']) ? 'style="display:none"' : ''; ?>>
                                <label>Enter your custom domain</label>
                                <input name="wb_domain" type="text" placeholder="example.com">
                            </div>
                        </div>

                        <!-- Step 3: Business -->
                        <div class="form-step-content" id="step2">
                            <p style="margin-bottom: 1.5rem;">Help tailor your storefront layout with a few business details.</p>
                            <div class="input-group">
                                <label>Industry</label>
                                <select name="wb_industry">
                                    <option value="retail">Retail</option>
                                    <option value="services">Services</option>
                                    <option value="fnb">Food & Beverage</option>
                                    <option value="tech">Technology</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="input-group">
                                <label>Store Description</label>
                                <textarea name="wb_desc" rows="3" placeholder="Briefly describe what you sell..."></textarea>
                            </div>
                            <div class="input-group">
                                <label>City / Location</label>
                                <input name="bcity" type="text" placeholder="e.g. Cape Town">
                            </div>
                        </div>

                        <!-- Step 4: Launch -->
                        <div class="form-step-content" id="step3">
                            <div style="text-align: center; margin-bottom: 1.5rem;">
                                <div style="font-size: 2.5rem; color: var(--primary-accent); margin-bottom: 0.75rem;">
                                    <i class="fas fa-rocket"></i>
                                </div>
                                <h4 style="font-size: 1.25rem; font-weight: 600; margin: 0 0 0.4rem;">Almost There!</h4>
                                <p style="margin: 0;">Your store is ready to be deployed. Click finish to launch your online presence.</p>
                            </div>

                            <!-- Demo Data Toggle -->
                            <div class="check-card">
                                <label>
                                    <input type="checkbox" name="load_demo_data" value="1">
                                    <div>
                                        <span style="font-weight: 600; font-size: 0.9rem; display: block;">Load sample data</span>
                                        <p style="font-size: 0.8rem; margin: 4px 0 0; line-height: 1.45;">
                                            Populate your store with demo categories, products, and orders so you can explore all features right away. You can remove them later.
                                        </p>
                                    </div>
                                </label>
                            </div>

                            <div class="check-card">
                                <label>
                                    <input type="checkbox" name="promotion_data" value="1">
                                    <div>
                                        <span style="font-weight: 600; font-size: 0.9rem; display: block;">Enhance user experience</span>
                                        <p style="font-size: 0.8rem; margin: 4px 0 0; line-height: 1.45;">
                                            We may also send you occasional tips and updates to help you get the most out of your store. You can opt out at any time.
                                        </p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-footer">
                    <div class="footer-inner">
                        <button type="button" class="btn-prev hidden" id="prevBtn" onclick="navigateStep(-1)">Back</button>
                        <button type="button" class="btn-next" id="nextBtn" onclick="navigateStep(1)">Next Step</button>
                    </div>
                </div>
            </form>
        </main>

        <!-- Right Live Blueprint Panel -->
        <aside class="blueprint-panel">
            <p class="blueprint-title">Store Blueprint</p>
            <div class="blueprint-card">
                <div class="bp-row">
                    <span class="bp-label">Store Name</span>
                    <span class="bp-val empty" id="bpName">Not set yet</span>
                </div>
                <div class="bp-row">
                    <span class="bp-label">Domain</span>
                    <span class="bp-val empty" id="bpDomain">Pending selection</span>
                </div>
                <div class="bp-row">
                    <span class="bp-label">Industry</span>
                    <span class="bp-val" id="bpIndustry">Retail</span>
                </div>
                <div class="bp-row">
                    <span class="bp-label">Location</span>
                    <span class="bp-val empty" id="bpCity">Optional</span>
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
    let currentStep = 0;
    const totalSteps = 4;
    const stepTitles = ["Store Identity", "Domain Setup", "Business Profile", "Launch Your Store"];
    const stepWhispers = [
        "Tell me your store’s name and I’ll start building your blueprint.",
        "Pick a free subdomain or connect your own custom domain.",
        "A quick profile helps shape your storefront experience.",
        "Everything looks ready. Hit Launch Store whenever you’re set!"
    ];
    const parentDomain = <?php echo json_encode($_SERVER['PARENT_DOMAIN'] ?? ''); ?>;

    function setCompanionWhisper(text, state = '') {
        const el = document.getElementById('companionWhisper');
        if (!el) return;
        el.textContent = text;
        el.className = 'companion-whisper' + (state ? ' ' + state : '');
    }

    function navigateStep(dir) {
        if (dir === 1 && !validateCurrentStep()) return;

        // If on the last step and clicking Next, submit the form
        if (currentStep === totalSteps - 1 && dir === 1) {
            document.getElementById('setupForm').submit();
            return;
        }

        const nextStep = currentStep + dir;
        if (nextStep < 0 || nextStep >= totalSteps) return;

        // Hide current
        document.getElementById(`step${currentStep}`).classList.remove('active');
        document.querySelector(`[data-step-nav="${currentStep}"]`).classList.remove('active');
        if (dir === 1) document.querySelector(`[data-step-nav="${currentStep}"]`).classList.add('completed');

        // Show next
        currentStep = nextStep;
        document.getElementById(`step${currentStep}`).classList.add('active');
        document.querySelector(`[data-step-nav="${currentStep}"]`).classList.add('active');

        // Update UI
        document.getElementById('stepTitle').innerText = stepTitles[currentStep];
        document.getElementById('stepCounter').innerText = `Step ${currentStep + 1} of ${totalSteps}`;
        document.getElementById('prevBtn').classList.toggle('hidden', currentStep === 0);
        setCompanionWhisper(stepWhispers[currentStep], dir === 1 ? 'approved' : '');

        const nextBtn = document.getElementById('nextBtn');
        if (currentStep === totalSteps - 1) {
            nextBtn.innerText = 'Launch Store';
            nextBtn.style.background = '#10a37f';
            nextBtn.style.color = '#ffffff';
        } else {
            nextBtn.innerText = 'Next Step';
            nextBtn.style.background = '';
            nextBtn.style.color = '';
        }

        if (window.triggerCanvasPulse) window.triggerCanvasPulse();
    }

    function validateCurrentStep() {
        const activeForm = document.getElementById(`step${currentStep}`);
        const inputs = activeForm.querySelectorAll('input[required], select[required]');
        let valid = true;
        inputs.forEach(input => {
            if (!input.value) {
                input.classList.add('field-error');
                valid = false;
            } else {
                input.classList.remove('field-error');
            }
        });

        if (!valid) {
            setCompanionWhisper('Please fill in the highlighted required field first.', 'oops');
        }

        if (currentStep === 1) {
            valid = validateDomainStep() && valid;
        }
        return valid;
    }

    function normalizeDomain(value) {
        return String(value || '')
            .trim()
            .toLowerCase()
            .replace(/^https?:\/\//, '')
            .replace(/\/.*$/, '')
            .replace(/\.$/, '');
    }

    function isValidDomain(domain) {
        domain = normalizeDomain(domain);
        if (!domain || !domain.includes('.')) return false;
        if (domain.length > 253) return false;
        const labels = domain.split('.');
        return labels.every(label =>
            label.length > 0 &&
            label.length <= 63 &&
            /^(?!-)[a-z0-9-]+(?<!-)$/i.test(label)
        );
    }

    function isValidSubdomainPrefix(prefix) {
        return /^(?!-)[a-z0-9]+(?:[a-z0-9-]*[a-z0-9])?$/i.test(String(prefix || '').trim());
    }

    function showSetupError(message) {
        const banner = document.getElementById('setupErrorBanner');
        banner.textContent = message;
        banner.classList.add('visible');
        setCompanionWhisper(message, 'oops');
        setTimeout(() => banner.classList.remove('visible'), 8000);
    }

    function validateDomainStep() {
        const domainType = document.getElementById('domainType').value;
        const subdomainInput = document.querySelector('input[name="subdomain_prefix"]');
        const customInput = document.querySelector('input[name="wb_domain"]');

        subdomainInput?.classList.remove('field-error');
        customInput?.classList.remove('field-error');

        if (domainType === 'subdomain' && parentDomain) {
            const prefix = String(subdomainInput?.value || '').trim().toLowerCase();
            if (!isValidSubdomainPrefix(prefix)) {
                subdomainInput?.classList.add('field-error');
                showSetupError('Please enter a valid subdomain prefix using letters, numbers, and hyphens only.');
                return false;
            }

            const fullDomain = `${prefix}.${parentDomain}`.toLowerCase();
            if (!isValidDomain(fullDomain)) {
                subdomainInput?.classList.add('field-error');
                showSetupError('Please choose a valid subdomain.');
                return false;
            }
        }

        if (domainType === 'custom') {
            const domain = normalizeDomain(customInput?.value || '');
            if (!isValidDomain(domain)) {
                customInput?.classList.add('field-error');
                showSetupError('Please enter a valid domain like example.com.');
                return false;
            }
        }

        return true;
    }

    function setDomainType(type) {
        document.getElementById('domainType').value = type;
        document.getElementById('choiceSubdomain')?.classList.toggle('selected', type === 'subdomain');
        document.getElementById('choiceCustom').classList.toggle('selected', type === 'custom');

        document.getElementById('subdomainWrap').style.display = type === 'subdomain' ? 'block' : 'none';
        document.getElementById('customDomainWrap').style.display = type === 'custom' ? 'block' : 'none';
        updateBlueprint();
    }

    function handleFinalSubmit(e) {
        if (currentStep === totalSteps - 1 && !validateDomainStep()) {
            e.preventDefault();
            return false;
        }
        // If we are on the last step, allow submission
        if (currentStep === totalSteps - 1) {
            return true;
        }
        // Otherwise, move to next step
        e.preventDefault();
        navigateStep(1);
        return false;
    }

    // Show domain-taken error from server redirect
    (function () {
        const err = sessionStorage.getItem('setup_error');
        if (err) {
            sessionStorage.removeItem('setup_error');
            const banner = document.getElementById('setupErrorBanner');
            banner.textContent = err;
            banner.classList.add('visible');
            // Jump straight to the Domain Setup step so the user can correct it
            setTimeout(function () {
                while (currentStep < 1) navigateStep(1);
            }, 100);
            // Auto-dismiss after 8 seconds
            setTimeout(function () {
                banner.classList.remove('visible');
            }, 8000);
        }
    })();

    const setupForm = document.getElementById('setupForm');
    setupForm?.addEventListener('submit', function (e) {
        if (currentStep === totalSteps - 1 && !validateDomainStep()) {
            e.preventDefault();
        }
    });

    // Live Store Blueprint sync (UI-only enhancement)
    function updateBlueprint() {
        const name = document.querySelector('input[name="wb_name"]')?.value.trim();
        const domainType = document.getElementById('domainType')?.value;
        const sub = document.querySelector('input[name="subdomain_prefix"]')?.value.trim();
        const custom = document.querySelector('input[name="wb_domain"]')?.value.trim();
        const industryEl = document.querySelector('select[name="wb_industry"]');
        const city = document.querySelector('input[name="bcity"]')?.value.trim();

        const bpName = document.getElementById('bpName');
        const bpDomain = document.getElementById('bpDomain');
        const bpIndustry = document.getElementById('bpIndustry');
        const bpCity = document.getElementById('bpCity');

        if (bpName) {
            bpName.textContent = name || 'Not set yet';
            bpName.classList.toggle('empty', !name);
        }
        if (bpDomain) {
            const dom = domainType === 'subdomain'
                ? (sub && parentDomain ? `${sub}.${parentDomain}` : '')
                : (custom || '');
            bpDomain.textContent = dom || 'Pending selection';
            bpDomain.classList.toggle('empty', !dom);
        }
        if (bpIndustry && industryEl) {
            bpIndustry.textContent = industryEl.options[industryEl.selectedIndex]?.text || 'Retail';
        }
        if (bpCity) {
            bpCity.textContent = city || 'Optional';
            bpCity.classList.toggle('empty', !city);
        }
    }

    setupForm?.addEventListener('input', updateBlueprint);
    setupForm?.addEventListener('change', updateBlueprint);

    // Cursor-tracking AI companion eyes
    (function () {
        const eyeL = document.getElementById('eyeLeft');
        const eyeR = document.getElementById('eyeRight');
        if (!eyeL || !eyeR) return;
        document.addEventListener('mousemove', (e) => {
            const dx = (e.clientX / window.innerWidth - 0.5) * 3.5;
            const dy = (e.clientY / window.innerHeight - 0.5) * 3;
            eyeL.setAttribute('cx', 19 + dx);
            eyeL.setAttribute('cy', 23 + dy);
            eyeR.setAttribute('cx', 29 + dx);
            eyeR.setAttribute('cy', 23 + dy);
        });
    })();

    // Subtle ambient canvas layer
    (function () {
        const canvas = document.getElementById('ambientCanvas');
        const toggle = document.getElementById('ambientToggle');
        if (!canvas || !canvas.getContext) return;
        const ctx = canvas.getContext('2d');
        let paused = false;
        let pulse = 0;

        function resize() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        resize();
        window.addEventListener('resize', resize);

        const nodes = Array.from({ length: 24 }, () => ({
            x: Math.random() * window.innerWidth,
            y: Math.random() * window.innerHeight,
            vx: (Math.random() - 0.5) * 0.25,
            vy: (Math.random() - 0.5) * 0.25
        }));

        window.triggerCanvasPulse = () => { pulse = 1; };

        toggle?.addEventListener('click', () => {
            paused = !paused;
            toggle.textContent = paused ? 'Resume' : 'Pause';
            if (!paused) draw();
        });

        function draw() {
            if (paused) return;
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            if (pulse > 0.01) {
                ctx.beginPath();
                ctx.arc(canvas.width / 2, canvas.height / 2, (1 - pulse) * 320 + 60, 0, Math.PI * 2);
                ctx.strokeStyle = `rgba(16, 163, 127, ${pulse * 0.16})`;
                ctx.lineWidth = 1.5;
                ctx.stroke();
                pulse *= 0.94;
            }

            nodes.forEach((n) => {
                n.x = (n.x + n.vx + canvas.width) % canvas.width;
                n.y = (n.y + n.vy + canvas.height) % canvas.height;
                ctx.fillStyle = 'rgba(255,255,255,0.08)';
                ctx.fillRect(n.x, n.y, 2, 2);
            });

            requestAnimationFrame(draw);
        }
        draw();
    })();
</script>
