<style>
    :root {
        --brand-forest: #123b35;
        --brand-emerald: #197c6b;
        --brand-emerald-strong: #146858;
        --brand-mint: #eaf5f1;
        --surface: #ffffff;
        --canvas: #f5f8f7;
        --text-primary: #1c2d2a;
        --text-secondary: #687a75;
        --border: #e2eae6;
        --success: #16865d;
        --warning: #d99432;
        --danger: #d84d55;
        --info: #3479b8;
        --shadow-card: 0 12px 30px rgba(18, 59, 53, 0.06);
        color-scheme: light;
    }

    html[data-theme="dark"] {
        --brand-forest: #d7eee7;
        --brand-mint: #233b35;
        --surface: #192522;
        --canvas: #101816;
        --text-primary: #e5efeb;
        --text-secondary: #a5b5af;
        --border: #34443e;
        --success: #62cc92;
        --warning: #f0bd62;
        --danger: #ff7b82;
        --info: #75b9f1;
        --shadow-card: 0 12px 30px rgba(0, 0, 0, 0.24);
        color-scheme: dark;
    }

    html {
        min-height: 100%;
        scroll-behavior: smooth;
    }

    body {
        min-height: 100vh;
        margin: 0;
        background: var(--canvas);
        color: var(--text-primary);
        font-family: Inter, "Segoe UI", ui-sans-serif, system-ui, sans-serif;
        -webkit-font-smoothing: antialiased;
    }

    button,
    input,
    select,
    textarea {
        font: inherit;
    }

    a,
    button,
    summary,
    input,
    select,
    textarea {
        -webkit-tap-highlight-color: transparent;
    }

    :focus-visible {
        outline: 3px solid rgba(38, 143, 124, 0.4);
        outline-offset: 3px;
    }

    .brand-wordmark {
        display: inline-flex;
        align-items: center;
        gap: 0.72rem;
        color: var(--brand-forest);
        line-height: 1;
        text-decoration: none;
        white-space: nowrap;
    }

    .brand-mark {
        width: 52px;
        height: 42px;
        flex: 0 0 auto;
        overflow: visible;
    }

    .brand-wordmark-copy {
        display: grid;
        gap: 0.2rem;
    }

    .brand-wordmark-label {
        display: flex;
        color: var(--brand-forest);
        font-size: 1.1rem;
        font-weight: 850;
        letter-spacing: 0.12em;
        line-height: 1;
    }

    .brand-wordmark-accent {
        color: var(--brand-emerald);
    }

    .brand-wordmark-tagline {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        color: var(--text-secondary);
        font-size: 0.5rem;
        font-weight: 650;
        letter-spacing: 0.095em;
        line-height: 1.2;
        text-transform: uppercase;
    }

    .brand-wordmark-tagline::before,
    .brand-wordmark-tagline::after {
        width: 0.65rem;
        height: 1px;
        flex: 0 0 auto;
        background: #a7c7bf;
        content: "";
    }

    .brand-wordmark--compact .brand-wordmark-tagline {
        display: none;
    }

    .skip-link {
        position: fixed;
        top: 0.75rem;
        left: 0.75rem;
        z-index: 100;
        padding: 0.7rem 1rem;
        border-radius: 0.7rem;
        background: var(--brand-forest);
        color: white;
        font-weight: 650;
        text-decoration: none;
        transform: translateY(-160%);
    }

    .skip-link:focus {
        transform: translateY(0);
    }

    .app-header {
        position: sticky;
        top: 0;
        z-index: 40;
        border-bottom: 1px solid var(--border);
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(14px);
    }

    .app-nav {
        border-top: 1px solid var(--border);
        background: rgba(255, 255, 255, 0.82);
    }

    .app-nav-inner {
        display: flex;
        align-items: center;
        gap: 0.3rem;
        width: min(100% - 3rem, 1440px);
        min-height: 46px;
        margin: 0 auto;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #b7d9d0 transparent;
    }

    .app-nav-link {
        display: inline-flex;
        align-items: center;
        min-height: 34px;
        flex: 0 0 auto;
        padding: 0.4rem 0.78rem;
        border-radius: 999px;
        color: var(--text-secondary);
        font-size: 0.78rem;
        font-weight: 650;
        text-decoration: none;
        transition: background 160ms ease, color 160ms ease;
    }

    .app-nav-link:hover,
    .app-nav-link.is-active {
        background: var(--brand-mint);
        color: var(--brand-forest);
    }

    .app-nav-link:focus-visible {
        outline-offset: -2px;
    }

    .app-header-inner {
        display: grid;
        grid-template-columns: minmax(200px, 0.8fr) minmax(240px, 1.4fr) minmax(180px, 0.8fr);
        align-items: center;
        gap: 1.25rem;
        width: min(100% - 3rem, 1440px);
        min-height: 76px;
        margin: 0 auto;
    }

    .app-brand {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        min-width: 0;
    }

    .global-search {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        min-width: 0;
        padding: 0.35rem 0.45rem 0.35rem 0.9rem;
        border: 1px solid var(--border);
        border-radius: 999px;
        background: var(--canvas);
        transition: border-color 160ms ease, box-shadow 160ms ease;
    }

    .global-search:focus-within {
        border-color: var(--brand-emerald);
        box-shadow: 0 0 0 3px rgba(25, 124, 107, 0.12);
    }

    .global-search input {
        width: 100%;
        min-width: 0;
        padding: 0.45rem 0;
        border: 0;
        outline: 0;
        background: transparent;
        color: var(--text-primary);
        font-size: 0.875rem;
    }

    .global-search button,
    .app-button-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        min-height: 40px;
        padding: 0.55rem 1rem;
        border: 1px solid var(--brand-emerald);
        border-radius: 999px;
        background: var(--brand-emerald);
        color: white;
        font-size: 0.85rem;
        font-weight: 650;
        text-decoration: none;
        cursor: pointer;
        transition: background 160ms ease, transform 160ms ease;
    }

    .global-search button:hover,
    .app-button-primary:hover {
        background: var(--brand-emerald-strong);
        transform: translateY(-1px);
    }

    .users-create-action {
        min-height: 44px;
        gap: 0.5rem;
        padding: 0.7rem 1.15rem;
        white-space: nowrap;
    }

    .user-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem;
    }

    .user-action-form {
        display: inline-flex;
        margin: 0;
    }

    .user-action {
        display: inline-flex;
        min-height: 32px;
        align-items: center;
        justify-content: center;
        padding: 0.4rem 0.7rem;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: 0.73rem;
        font-weight: 650;
        line-height: 1;
        text-decoration: none;
        cursor: pointer;
        transition: transform 160ms ease, box-shadow 160ms ease, background 160ms ease, border-color 160ms ease;
    }

    .user-action:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(18, 59, 53, 0.1);
    }

    .user-action:focus-visible {
        outline-offset: 2px;
    }

    .user-action--view {
        border-color: #cfe7df;
        background: #eaf5f1;
        color: #146858;
    }

    .user-action--edit {
        border-color: #dce7e2;
        background: #f4f8f6;
        color: #315b50;
    }

    .user-action--delete {
        border-color: #f1d2d3;
        background: #fff3f2;
        color: #b34852;
    }

    .app-header-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.75rem;
    }

    .theme-toggle {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 auto;
        place-items: center;
        border: 1px solid var(--border);
        border-radius: 50%;
        background: var(--surface);
        color: var(--text-primary);
        cursor: pointer;
        transition: border-color 160ms ease, background 160ms ease, transform 160ms ease;
    }

    .theme-toggle:hover {
        transform: translateY(-1px);
        border-color: var(--brand-emerald);
        background: var(--brand-mint);
    }

    .theme-toggle svg {
        width: 19px;
        height: 19px;
    }

    .theme-toggle-sun {
        display: none;
    }

    html[data-theme="dark"] .theme-toggle-sun {
        display: block;
    }

    html[data-theme="dark"] .theme-toggle-moon {
        display: none;
    }

    .header-quick-link {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        min-height: 40px;
        padding: 0.5rem 0.85rem;
        border: 1px solid var(--border);
        border-radius: 999px;
        background: white;
        color: var(--brand-forest);
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
    }

    .header-quick-link > span:first-child {
        font-size: 1.15rem;
        line-height: 1;
    }

    .header-quick-link:hover {
        border-color: var(--brand-emerald);
        color: var(--brand-emerald);
    }

    .header-alert-link {
        position: relative;
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 auto;
        place-items: center;
        border: 1px solid var(--border);
        border-radius: 50%;
        background: white;
        color: var(--brand-forest);
        text-decoration: none;
        transition: border-color 160ms ease, background 160ms ease, transform 160ms ease;
    }

    .header-alert-link:hover {
        transform: translateY(-1px);
        border-color: #b7d9d0;
        background: var(--brand-mint);
    }

    .header-alert-link svg {
        width: 19px;
        height: 19px;
        stroke: currentColor;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-width: 1.7;
    }

    .header-alert-count {
        position: absolute;
        top: -4px;
        right: -5px;
        display: grid;
        min-width: 18px;
        height: 18px;
        place-items: center;
        padding: 0 4px;
        border: 2px solid white;
        border-radius: 999px;
        background: var(--danger);
        color: white;
        font-size: 0.61rem;
        font-weight: 750;
        line-height: 1;
    }

    .operational-attention-menu {
        position: relative;
    }

    .operational-attention-trigger {
        cursor: pointer;
        list-style: none;
    }

    .operational-attention-trigger::-webkit-details-marker {
        display: none;
    }

    .operational-attention-panel {
        position: absolute;
        z-index: 30;
        top: calc(100% + 0.65rem);
        right: 0;
        width: min(22rem, calc(100vw - 2rem));
        padding: 1rem;
        border: 1px solid var(--border);
        border-radius: 1rem;
        background: white;
        box-shadow: 0 18px 45px rgba(18, 59, 53, 0.16);
    }

    .operational-attention-panel h2 {
        margin: 0 0 0.65rem;
        color: var(--brand-forest);
        font-size: 0.95rem;
        font-weight: 700;
    }

    .operational-attention-panel ul {
        display: grid;
        gap: 0.35rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .operational-attention-panel li a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.65rem;
        border-radius: 0.7rem;
        color: var(--brand-forest);
        text-decoration: none;
    }

    .operational-attention-panel li a:hover,
    .operational-attention-panel li a:focus-visible {
        outline: none;
        background: var(--brand-mint);
    }

    .operational-attention-panel strong,
    .operational-attention-panel small {
        display: block;
    }

    .operational-attention-panel strong {
        font-size: 0.8rem;
    }

    .operational-attention-panel small,
    .operational-attention-empty {
        margin-top: 0.15rem;
        color: var(--text-secondary);
        font-size: 0.7rem;
    }

    .operational-attention-item-count {
        display: grid;
        min-width: 1.8rem;
        height: 1.8rem;
        place-items: center;
        border-radius: 999px;
        background: #edf5f2;
        color: var(--brand-forest);
        font-size: 0.75rem;
        font-weight: 700;
    }

    .operational-attention-empty {
        margin-bottom: 0;
    }

    .profile-menu {
        position: relative;
    }

    .profile-menu summary {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        min-height: 44px;
        padding: 0.35rem 0.65rem;
        border: 1px solid var(--border);
        border-radius: 999px;
        background: white;
        cursor: pointer;
        list-style: none;
    }

    .profile-menu summary::-webkit-details-marker {
        display: none;
    }

    .profile-avatar {
        display: inline-grid;
        width: 34px;
        height: 34px;
        flex: 0 0 auto;
        place-items: center;
        border-radius: 50%;
        background: var(--brand-mint);
        color: var(--brand-forest);
        font-size: 0.88rem;
        font-weight: 700;
        text-transform: uppercase;
    }

    .profile-label {
        display: grid;
        max-width: 145px;
        text-align: left;
    }

    .profile-label strong {
        overflow: hidden;
        color: var(--text-primary);
        font-size: 0.78rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .profile-label span {
        overflow: hidden;
        color: var(--text-secondary);
        font-size: 0.69rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .profile-menu-panel {
        position: absolute;
        top: calc(100% + 0.65rem);
        right: 0;
        z-index: 60;
        width: min(18rem, calc(100vw - 2rem));
        padding: 1rem;
        border: 1px solid var(--border);
        border-radius: 1rem;
        background: white;
        box-shadow: 0 18px 45px rgba(18, 59, 53, 0.14);
    }

    .profile-menu[open] .profile-menu-panel {
        animation: menu-in 140ms ease-out;
    }

    .app-main {
        width: min(100% - 3rem, 1440px);
        min-height: calc(100vh - 130px);
        margin: 0 auto;
        padding: 2rem 0 3rem;
    }

    .app-footer {
        padding: 1.25rem 1.5rem;
        border-top: 1px solid var(--border);
        color: var(--text-secondary);
        font-size: 0.75rem;
        text-align: center;
    }

    .app-main input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
    .app-main select,
    .app-main textarea {
        max-width: 100%;
        border-color: var(--border);
        border-radius: 0.7rem;
    }

    .app-main table {
        border-color: var(--border);
    }

    .app-main th {
        background: var(--brand-mint);
        color: var(--brand-forest);
        font-weight: 650;
    }

    .auth-page {
        display: grid;
        min-height: 100vh;
        place-items: center;
        padding: clamp(1rem, 4vw, 3rem);
        background:
            radial-gradient(ellipse at 12% 8%, rgba(85, 169, 149, 0.14), transparent 34rem),
            linear-gradient(145deg, #f5f8f7 0%, #eaf5f1 100%);
    }

    .auth-page > main {
        display: grid;
        min-width: 0;
        place-items: center;
    }

    .auth-shell {
        width: min(100%, 980px);
        display: grid;
        grid-template-columns: minmax(0, 0.95fr) minmax(340px, 1.05fr);
        overflow: hidden;
        border: 1px solid rgba(226, 234, 230, 0.9);
        border-radius: 1.5rem;
        background: white;
        box-shadow: 0 28px 80px rgba(18, 59, 53, 0.13);
    }

    .auth-aside {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 520px;
        overflow: hidden;
        padding: clamp(2rem, 5vw, 3.5rem);
        background: var(--brand-forest);
        color: white;
    }

    .auth-aside::after {
        position: absolute;
        right: -5rem;
        bottom: -7rem;
        width: 18rem;
        height: 18rem;
        border: 1px solid rgba(183, 229, 215, 0.14);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .auth-aside .brand-wordmark-label {
        color: #ffffff;
        font-size: 1.36rem;
    }

    .auth-aside .brand-wordmark-accent {
        color: #63e0c3;
    }

    .auth-aside .brand-wordmark-tagline {
        color: rgba(255, 255, 255, 0.74);
        font-size: 0.49rem;
    }

    .auth-aside .brand-wordmark-tagline::before,
    .auth-aside .brand-wordmark-tagline::after {
        background: rgba(183, 229, 215, 0.55);
    }

    .auth-aside-copy h1 {
        max-width: 18rem;
        margin: 0 0 1rem;
        font-size: clamp(1.8rem, 3vw, 2.5rem);
        line-height: 1.15;
    }

    .auth-aside-copy p,
    .auth-aside-footnote {
        color: rgba(255, 255, 255, 0.75);
        font-size: 0.92rem;
        line-height: 1.7;
    }

    .auth-illustration {
        position: relative;
        z-index: 1;
        width: min(100%, 260px);
        height: auto;
        align-self: center;
        margin: -1rem 0;
    }

    .auth-content {
        padding: clamp(1.5rem, 5vw, 3.5rem);
    }

    .auth-mobile-brand {
        display: none;
        margin-bottom: 1.25rem;
    }

    .auth-content h2 {
        margin: 0;
        color: var(--text-primary);
        font-size: 1.65rem;
        font-weight: 700;
    }

    .auth-subtitle {
        margin: 0.5rem 0 1.75rem;
        color: var(--text-secondary);
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .auth-form {
        display: grid;
        gap: 1rem;
    }

    .auth-field {
        display: grid;
        gap: 0.4rem;
    }

    .auth-field label {
        color: var(--text-primary);
        font-size: 0.82rem;
        font-weight: 650;
    }

    .auth-field input {
        width: 100%;
        min-height: 46px;
        padding: 0.7rem 0.85rem;
        border: 1px solid var(--border);
        border-radius: 0.7rem;
        background: white;
        color: var(--text-primary);
        font-size: 0.9rem;
    }

    .auth-field input:focus {
        border-color: var(--brand-emerald);
        outline: 3px solid rgba(25, 124, 107, 0.12);
    }

    .auth-help,
    .auth-error {
        font-size: 0.78rem;
        line-height: 1.5;
    }

    .auth-help {
        color: var(--text-secondary);
    }

    .auth-error {
        color: var(--danger);
    }

    .auth-submit {
        width: 100%;
        min-height: 48px;
        margin-top: 0.25rem;
        border: 0;
        border-radius: 0.75rem;
        background: var(--brand-emerald);
        color: white;
        font-size: 0.92rem;
        font-weight: 700;
        cursor: pointer;
        transition: background 160ms ease, transform 160ms ease;
    }

    .auth-submit:hover {
        background: var(--brand-emerald-strong);
        transform: translateY(-1px);
    }

    .auth-submit.is-loading {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
        cursor: wait;
    }

    .auth-submit.is-loading::after {
        width: 15px;
        height: 15px;
        border: 2px solid rgba(255, 255, 255, 0.45);
        border-top-color: white;
        border-radius: 50%;
        content: "";
        animation: hospitex-spin 700ms linear infinite;
    }

    .auth-link {
        color: var(--brand-emerald);
        font-weight: 650;
        text-decoration: none;
    }

    .auth-link:hover {
        text-decoration: underline;
    }

    .auth-footer {
        margin: 1.5rem 0 0;
        color: var(--text-secondary);
        font-size: 0.84rem;
        text-align: center;
    }

    .auth-password-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }

    .password-toggle {
        padding: 0;
        border: 0;
        background: transparent;
        color: var(--brand-emerald);
        font-size: 0.76rem;
        font-weight: 650;
        cursor: pointer;
    }

    .dashboard-intro {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.5rem;
        margin-bottom: 1.75rem;
    }

    .dashboard-intro h1 {
        margin: 0;
        color: var(--brand-forest);
        font-size: clamp(1.65rem, 3vw, 2.1rem);
        font-weight: 700;
        letter-spacing: -0.035em;
    }

    .dashboard-intro p {
        margin: 0.45rem 0 0;
        color: var(--text-secondary);
        font-size: 0.93rem;
    }

    .dashboard-date {
        color: var(--text-secondary);
        font-size: 0.82rem;
        white-space: nowrap;
    }

    .dashboard-section {
        margin-top: 2rem;
    }

    .dashboard-section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .dashboard-section-heading h2 {
        margin: 0;
        color: var(--brand-forest);
        font-size: 1.15rem;
        font-weight: 700;
    }

    .dashboard-section-heading p {
        margin: 0.25rem 0 0;
        color: var(--text-secondary);
        font-size: 0.82rem;
    }

    .dashboard-analytics-heading {
        align-items: center;
    }

    .dashboard-period-filter {
        display: flex;
        align-items: flex-end;
        gap: 0.55rem;
    }

    .dashboard-period-filter label {
        display: grid;
        gap: 0.3rem;
        color: var(--text-secondary);
        font-size: 0.72rem;
        font-weight: 600;
    }

    .dashboard-period-filter select {
        min-height: 44px;
        padding: 0.55rem 2rem 0.55rem 0.75rem;
        border: 1px solid var(--border);
        border-radius: 0.75rem;
        background: white;
        color: var(--brand-forest);
        font: inherit;
        font-size: 0.8rem;
    }

    .dashboard-period-filter .dashboard-button {
        min-height: 44px;
    }

    .dashboard-analytics-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }

    .dashboard-analytics-grid > * {
        min-width: 0;
    }

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
    }

    .dashboard-stat,
    .dashboard-panel {
        border: 1px solid var(--border);
        border-radius: 1rem;
        background: var(--surface);
        box-shadow: var(--shadow-card);
    }

    .dashboard-stat {
        min-height: 132px;
        padding: 1.1rem 1.2rem;
    }

    .dashboard-stat-label {
        color: var(--text-secondary);
        font-size: 0.78rem;
        font-weight: 600;
    }

    .dashboard-stat-value {
        display: block;
        margin-top: 0.65rem;
        color: var(--brand-forest);
        font-size: 1.85rem;
        font-variant-numeric: tabular-nums;
        font-weight: 700;
        line-height: 1.1;
    }

    .dashboard-stat-note {
        display: block;
        margin-top: 0.5rem;
        color: var(--text-secondary);
        font-size: 0.75rem;
    }

    .dashboard-modules {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
    }

    .dashboard-module {
        display: flex;
        min-height: 150px;
        flex-direction: column;
        padding: 1.2rem;
        border: 1px solid var(--border);
        border-radius: 1rem;
        background: white;
        color: inherit;
        text-decoration: none;
        box-shadow: var(--shadow-card);
        transition: border-color 160ms ease, box-shadow 160ms ease, transform 160ms ease;
    }

    .dashboard-module:hover {
        transform: translateY(-2px);
        border-color: #b7d9d0;
        box-shadow: 0 18px 38px rgba(18, 59, 53, 0.1);
    }

    .dashboard-module:focus-visible {
        outline: 3px solid rgba(38, 143, 124, 0.4);
        outline-offset: 3px;
    }

    .dashboard-module-icon {
        display: grid;
        width: 38px;
        height: 38px;
        place-items: center;
        border-radius: 0.8rem;
        background: var(--brand-mint);
        color: var(--brand-emerald);
        font-size: 1rem;
        font-weight: 750;
    }

    .dashboard-module-title {
        margin-top: 0.95rem;
        color: var(--brand-forest);
        font-size: 0.94rem;
        font-weight: 700;
    }

    .dashboard-module-description {
        margin-top: 0.3rem;
        color: var(--text-secondary);
        font-size: 0.78rem;
        line-height: 1.5;
    }

    .dashboard-quick-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
    }

    .dashboard-quick-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 0.6rem 0.9rem;
        border: 1px solid var(--border);
        border-radius: 0.75rem;
        background: white;
        color: var(--brand-forest);
        font-size: 0.82rem;
        font-weight: 650;
        text-decoration: none;
    }

    .dashboard-quick-action:hover {
        border-color: var(--brand-emerald);
        background: var(--brand-mint);
    }

    .dashboard-columns {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .dashboard-panel {
        padding: 1.15rem;
    }

    .dashboard-panel h3 {
        margin: 0 0 0.8rem;
        color: var(--brand-forest);
        font-size: 0.95rem;
        font-weight: 700;
    }

    .dashboard-list {
        display: grid;
    }

    .dashboard-list-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.75rem 0;
        border-top: 1px solid #eef2f0;
        color: var(--text-primary);
        font-size: 0.82rem;
        text-decoration: none;
    }

    .dashboard-list-item:first-child {
        border-top: 0;
    }

    .dashboard-list-item strong {
        display: block;
        font-weight: 650;
    }

    .dashboard-list-item span {
        display: block;
        margin-top: 0.18rem;
        color: var(--text-secondary);
        font-size: 0.78rem;
    }

    .dashboard-list-item:hover strong {
        color: var(--brand-emerald);
    }

    .dashboard-empty {
        padding: 1rem 0;
        color: var(--text-secondary);
        font-size: 0.82rem;
    }

    .search-results-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }

    .search-results-panel {
        padding: 1.1rem;
        border: 1px solid var(--border);
        border-radius: 1rem;
        background: white;
        box-shadow: var(--shadow-card);
    }

    .search-results-panel h2 {
        margin: 0 0 0.8rem;
        color: var(--brand-forest);
        font-size: 1rem;
    }

    .search-result {
        display: block;
        padding: 0.75rem 0;
        border-top: 1px solid #eef2f0;
        color: var(--brand-emerald);
        font-size: 0.84rem;
        font-weight: 650;
        text-decoration: none;
    }

    .search-result:first-of-type {
        border-top: 0;
    }

    .search-result span {
        display: block;
        margin-top: 0.2rem;
        color: var(--text-secondary);
        font-size: 0.76rem;
        font-weight: 400;
    }

    .search-empty {
        color: var(--text-secondary);
        font-size: 0.82rem;
    }

    .patient-profile {
        display: grid;
        gap: 1.25rem;
    }

    .patient-profile-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
    }

    .patient-profile-header h1 {
        margin: 0.55rem 0 0.2rem;
        color: var(--brand-forest);
        font-size: clamp(1.6rem, 3vw, 2.2rem);
        font-weight: 750;
        letter-spacing: -0.035em;
    }

    .patient-profile-header p,
    .patient-back-link {
        color: var(--text-secondary);
        font-size: 0.85rem;
    }

    .patient-back-link {
        text-decoration: none;
    }

    .patient-back-link:hover {
        color: var(--brand-emerald);
    }

    .patient-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.8rem;
    }

    .patient-summary article,
    .patient-card {
        border: 1px solid var(--border);
        border-radius: 1rem;
        background: var(--surface);
        box-shadow: var(--shadow-card);
    }

    .patient-summary article {
        display: grid;
        gap: 0.35rem;
        padding: 1rem 1.15rem;
    }

    .patient-summary article span,
    .patient-fields dt {
        color: var(--text-secondary);
        font-size: 0.75rem;
        font-weight: 600;
    }

    .patient-summary article strong {
        color: var(--brand-forest);
        font-size: 1.55rem;
    }

    .patient-profile-grid,
    .patient-history-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: start;
        gap: 1rem;
    }

    .patient-card {
        overflow: hidden;
    }

    .patient-card-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.2rem;
        border-bottom: 1px solid var(--border);
    }

    .patient-card-heading h2 {
        margin: 0;
        color: var(--brand-forest);
        font-size: 0.98rem;
        font-weight: 700;
    }

    .patient-card-heading > span {
        color: var(--text-secondary);
        font-size: 0.75rem;
    }

    .patient-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        margin: 0;
        padding: 1.2rem;
    }

    .patient-fields-single {
        grid-template-columns: 1fr;
    }

    .patient-fields dt {
        margin-bottom: 0.28rem;
    }

    .patient-fields dd {
        margin: 0;
        color: var(--text-primary);
        font-size: 0.86rem;
        overflow-wrap: anywhere;
    }

    .patient-fields dd a {
        color: var(--brand-emerald);
        text-decoration: none;
    }

    .patient-fields dd a:hover {
        text-decoration: underline;
    }

    .patient-field-wide {
        grid-column: 1 / -1;
    }

    .patient-history-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.9rem 1.2rem;
        border-bottom: 1px solid #eef2f0;
        color: var(--text-primary);
        text-decoration: none;
    }

    .patient-history-item:last-child {
        border-bottom: 0;
    }

    .patient-history-item:hover {
        background: #f7faf8;
    }

    .patient-history-item > span:first-child,
    .patient-history-item > span:first-child > span {
        display: block;
    }

    .patient-history-item strong {
        color: var(--brand-forest);
        font-size: 0.83rem;
    }

    .patient-history-item > span:first-child > span {
        margin-top: 0.2rem;
        color: var(--text-secondary);
        font-size: 0.75rem;
    }

    .patient-history-item > span:last-child {
        color: var(--brand-emerald);
    }

    .patient-history-empty {
        margin: 0;
        padding: 1.2rem;
        color: var(--text-secondary);
        font-size: 0.82rem;
    }

    @keyframes menu-in {
        from { opacity: 0; transform: translateY(-4px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes hospitex-spin {
        to { transform: rotate(360deg); }
    }

    @media (max-width: 1100px) {
        .dashboard-stats,
        .dashboard-modules {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .app-header-inner {
            grid-template-columns: auto minmax(200px, 1fr) auto;
            width: min(100% - 2rem, 1440px);
            gap: 0.75rem;
        }

        .app-header .brand-wordmark-tagline,
        .header-quick-link span:last-child {
            display: none;
        }

        .header-quick-link {
            width: 42px;
            height: 42px;
            justify-content: center;
            padding: 0.5rem;
        }
    }

    @media (max-width: 720px) {
        .app-header-inner {
            grid-template-columns: 1fr auto;
            gap: 0.65rem;
            padding: 0.6rem 0;
        }

        .brand-wordmark {
            gap: 0.42rem;
        }

        .brand-mark {
            width: 44px;
            height: 36px;
        }

        .brand-wordmark-label {
            font-size: 0.96rem;
            letter-spacing: 0.1em;
        }

        .global-search {
            grid-column: 1 / -1;
            grid-row: 2;
        }

        .global-search button {
            width: 40px;
            overflow: hidden;
            padding: 0.55rem;
            font-size: 0;
        }

        .global-search button::after {
            content: "Go";
            font-size: 0.78rem;
        }

        .app-main {
            width: min(100% - 2rem, 1440px);
            min-height: calc(100vh - 150px);
            padding-top: 1.35rem;
        }

        .dashboard-intro {
            align-items: flex-start;
            flex-direction: column;
            gap: 0.6rem;
        }

        .dashboard-columns,
        .search-results-grid,
        .patient-profile-grid,
        .patient-history-grid {
            grid-template-columns: 1fr;
        }

        .patient-profile-header {
            align-items: flex-start;
        }

        .patient-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .auth-shell {
            grid-template-columns: 1fr;
            max-width: 500px;
        }

        .auth-aside {
            display: none;
        }

        .auth-content {
            padding: 1.5rem;
        }

        .auth-mobile-brand {
            display: block;
        }
    }

    @media (max-width: 420px) {
        .dashboard-stats,
        .dashboard-modules {
            grid-template-columns: 1fr;
        }

        .app-header-actions {
            gap: 0.4rem;
        }

        .header-alert-link,
        .header-quick-link,
        .theme-toggle {
            width: 36px;
            height: 36px;
        }

        .header-alert-link {
            flex: 0 0 36px;
        }

        .theme-toggle {
            flex-basis: 36px;
        }

        .header-quick-link {
            min-height: 36px;
        }

        .profile-menu summary {
            width: 36px;
            height: 36px;
            justify-content: center;
            padding: 0;
        }

        .profile-menu summary > svg {
            display: none;
        }

        .profile-avatar {
            width: 30px;
            height: 30px;
        }

        .profile-label {
            display: none;
        }

        .dashboard-stat {
            min-height: 112px;
        }

        .patient-fields {
            grid-template-columns: 1fr;
        }

        .patient-field-wide {
            grid-column: auto;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            scroll-behavior: auto !important;
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }

    .dashboard-icon-sprite {
        position: absolute;
        width: 0;
        height: 0;
        overflow: hidden;
    }

    .dashboard {
        display: grid;
        gap: 1.25rem;
    }

    .dashboard > .dashboard-section {
        margin-top: 0;
    }

    .dashboard-hero {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 0.98fr) minmax(0, 1.02fr);
        grid-template-rows: 1fr auto;
        align-items: center;
        min-height: 350px;
        overflow: hidden;
        padding: clamp(1.25rem, 2.4vw, 2rem);
        border: 1px solid rgba(196, 246, 224, 0.25);
        border-radius: 1.6rem;
        background:
            radial-gradient(ellipse at 79% 28%, rgba(79, 205, 164, 0.26), transparent 22rem),
            radial-gradient(ellipse at 8% 96%, rgba(19, 127, 99, 0.42), transparent 25rem),
            linear-gradient(118deg, #0b3433 0%, #0d5149 53%, #11735e 100%);
        box-shadow: 0 24px 70px rgba(8, 51, 45, 0.2);
        animation: greeting-card-glow 7s ease-in-out infinite;
        transition: transform 220ms ease, border-color 220ms ease;
    }

    .dashboard-hero:hover {
        transform: translateY(-2px);
        border-color: rgba(196, 246, 224, 0.42);
    }

    .dashboard-hero::before,
    .dashboard-hero::after {
        position: absolute;
        z-index: 0;
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .dashboard-hero::before {
        top: -11rem;
        right: 8%;
        width: 31rem;
        height: 31rem;
        border: 1px solid rgba(210, 255, 235, 0.12);
        box-shadow: 0 0 0 2.7rem rgba(210, 255, 235, 0.025), 0 0 0 5.4rem rgba(210, 255, 235, 0.018);
        animation: hero-orbit-glow 9s ease-in-out infinite alternate;
    }

    .dashboard-hero::after {
        right: 34%;
        bottom: -19rem;
        width: 36rem;
        height: 36rem;
        background: radial-gradient(circle, rgba(89, 217, 171, 0.14), transparent 69%);
    }

    .dashboard-hero-copy,
    .dashboard-hero-visual {
        position: relative;
        z-index: 1;
    }

    .dashboard-hero-copy {
        max-width: 39rem;
        animation: hero-copy-in 650ms ease-out both;
    }

    .dashboard-eyebrow,
    .dashboard-section-kicker {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin: 0 0 0.65rem;
        color: var(--brand-emerald);
        font-size: 0.7rem;
        font-weight: 750;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .dashboard-hero .dashboard-eyebrow {
        width: fit-content;
        margin-bottom: 1rem;
        padding: 0.5rem 0.75rem;
        border: 1px solid rgba(214, 255, 237, 0.2);
        border-radius: 999px;
        background: rgba(224, 255, 242, 0.08);
        color: rgba(227, 255, 243, 0.88);
        font-size: 0.65rem;
        letter-spacing: 0.14em;
        backdrop-filter: blur(12px);
    }

    .dashboard-eyebrow > span {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #75edbd;
        box-shadow: 0 0 0 4px rgba(117, 237, 189, 0.14), 0 0 18px rgba(117, 237, 189, 0.8);
    }

    .dashboard-hero h1 {
        max-width: 650px;
        margin: 0;
        color: #f7fffb;
        font-size: clamp(2rem, 3.2vw, 2.9rem);
        font-weight: 750;
        letter-spacing: -0.06em;
        line-height: 1.04;
    }

    .dashboard-hero h1 span {
        color: #8deac2;
    }

    .dashboard-hero-description {
        max-width: 34rem;
        margin: 0.75rem 0 1rem;
        color: rgba(235, 255, 247, 0.76);
        font-size: 1rem;
        line-height: 1.7;
    }

    .dashboard-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.7rem;
    }

    .dashboard-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        min-height: 44px;
        padding: 0.65rem 1rem;
        border: 1px solid transparent;
        border-radius: 0.8rem;
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        transition: transform 160ms ease, box-shadow 160ms ease, background 160ms ease;
    }

    .dashboard-button:hover {
        transform: translateY(-2px);
    }

    .dashboard-button--primary {
        background: #e8fff4;
        color: #0c5848;
        box-shadow: 0 10px 24px rgba(3, 37, 32, 0.2);
    }

    .dashboard-button--primary:hover {
        background: white;
        box-shadow: 0 14px 30px rgba(3, 37, 32, 0.28);
    }

    .dashboard-button--secondary {
        border-color: rgba(229, 255, 244, 0.28);
        background: rgba(225, 255, 242, 0.08);
        color: #f2fff9;
        backdrop-filter: blur(12px);
    }

    .dashboard-button--secondary:hover {
        border-color: rgba(229, 255, 244, 0.56);
        background: rgba(225, 255, 242, 0.15);
    }

    .dashboard-button svg,
    .dashboard-stat-icon svg,
    .dashboard-module-icon svg,
    .dashboard-module-arrow svg,
    .dashboard-quick-action-icon svg,
    .dashboard-quick-action-arrow,
    .dashboard-panel-icon svg,
    .dashboard-row-avatar svg {
        width: 1.15rem;
        height: 1.15rem;
        fill: none;
        stroke: currentColor;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-width: 1.8;
    }

    .dashboard-button svg {
        width: 1rem;
        height: 1rem;
    }

    .dashboard-hero-visual {
        display: grid;
        grid-template-rows: minmax(0, 1fr) auto;
        justify-items: center;
        align-content: center;
        align-self: stretch;
        min-width: 0;
        min-height: 235px;
        animation: hero-copy-in 800ms 80ms ease-out both;
    }

    .dashboard-date {
        position: absolute;
        top: 0.8rem;
        right: 1rem;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.65rem 0.85rem;
        border: 1px solid rgba(235, 255, 246, 0.24);
        border-radius: 1rem;
        background: rgba(235, 255, 246, 0.12);
        color: rgba(237, 255, 247, 0.7);
        text-align: left;
        box-shadow: 0 12px 30px rgba(2, 36, 31, 0.14);
        backdrop-filter: blur(16px);
        animation: hero-card-float 6s ease-in-out infinite;
    }

    .dashboard-date-icon {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 auto;
        place-items: center;
        border: 1px solid rgba(220, 255, 239, 0.17);
        border-radius: 0.75rem;
        background: rgba(220, 255, 239, 0.1);
        color: #adf1d2;
    }

    .dashboard-date-icon svg {
        width: 19px;
        height: 19px;
        stroke: currentColor;
        stroke-width: 1.7;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .dashboard-date-label {
        display: block;
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.03em;
    }

    .dashboard-date strong {
        display: block;
        margin-top: 0.2rem;
        color: #f4fff9;
        font-size: 0.83rem;
        font-weight: 700;
    }

    .dashboard-hero-art-wrap {
        display: grid;
        width: 100%;
        align-self: center;
        justify-items: center;
        animation: hero-art-float 7s ease-in-out infinite;
    }

    .dashboard-hero-art {
        display: block;
        width: min(100%, 500px);
        max-height: 245px;
        overflow: visible;
    }

    .dashboard-hero-caption {
        justify-self: end;
        display: flex;
        align-items: center;
        gap: 0.65rem;
        margin: -0.65rem 0.4rem 0 0;
        padding: 0.6rem 0.85rem;
        border: 1px solid rgba(235, 255, 246, 0.23);
        border-radius: 1rem;
        background: rgba(235, 255, 246, 0.11);
        box-shadow: 0 12px 30px rgba(2, 36, 31, 0.13);
        backdrop-filter: blur(14px);
        animation: hero-card-float 6s 800ms ease-in-out infinite;
    }

    .dashboard-hero-caption-icon {
        display: grid;
        width: 34px;
        height: 34px;
        place-items: center;
        border-radius: 0.65rem;
        background: rgba(167, 242, 208, 0.16);
        color: #a9f3d0;
    }

    .dashboard-hero-caption-icon svg {
        width: 19px;
        height: 19px;
        fill: none;
        stroke: currentColor;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-width: 1.8;
    }

    .dashboard-hero-caption strong,
    .dashboard-hero-caption small {
        display: block;
    }

    .dashboard-hero-caption strong {
        color: #f4fff9;
        font-size: 0.73rem;
    }

    .dashboard-hero-caption small {
        margin-top: 0.1rem;
        color: rgba(235, 255, 247, 0.7);
        font-size: 0.66rem;
    }

    .dashboard-hero-metrics {
        position: relative;
        z-index: 1;
        grid-column: 1 / -1;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.7rem;
        width: min(100%, 46rem);
        margin-top: 0.2rem;
        animation: hero-copy-in 900ms 160ms ease-out both;
    }

    .dashboard-hero-metric {
        display: flex;
        min-width: 0;
        min-height: 48px;
        align-items: center;
        gap: 0.7rem;
        padding: 0.45rem 0.7rem;
        border: 1px solid rgba(235, 255, 246, 0.17);
        border-radius: 1rem;
        background: rgba(235, 255, 246, 0.075);
        color: #f5fff9;
        text-decoration: none;
        backdrop-filter: blur(12px);
        transition: transform 180ms ease, background 180ms ease, border-color 180ms ease;
    }

    .dashboard-hero-metric:hover,
    .dashboard-hero-metric:focus-visible {
        transform: translateY(-2px);
        border-color: rgba(190, 255, 225, 0.4);
        background: rgba(235, 255, 246, 0.14);
        outline: none;
    }

    .dashboard-hero-metric strong {
        color: #9af0c8;
        font-size: 1.25rem;
        font-variant-numeric: tabular-nums;
        letter-spacing: -0.04em;
        line-height: 1;
    }

    .dashboard-hero-metric span {
        color: rgba(235, 255, 247, 0.76);
        font-size: 0.7rem;
        font-weight: 600;
        line-height: 1.3;
    }

    @keyframes hero-art-float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-7px); }
    }

    @keyframes hero-card-float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-4px); }
    }

    @keyframes greeting-card-glow {
        0%, 100% { box-shadow: 0 24px 70px rgba(8, 51, 45, 0.2); }
        50% { box-shadow: 0 28px 76px rgba(8, 51, 45, 0.28); }
    }

    @keyframes hero-orbit-glow {
        from { opacity: 0.58; transform: scale(0.98); }
        to { opacity: 1; transform: scale(1.02); }
    }

    @keyframes hero-copy-in {
        from { opacity: 0; transform: translateY(9px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .dashboard-section {
        margin-top: 0;
    }

    .dashboard-section-heading {
        margin-bottom: 1rem;
    }

    .dashboard-section-kicker {
        margin-bottom: 0.35rem;
        font-size: 0.63rem;
        letter-spacing: 0.1em;
    }

    .dashboard-section-heading h2 {
        font-size: 1.28rem;
        letter-spacing: -0.025em;
    }

    .dashboard-section-heading p {
        margin-top: 0.25rem;
        font-size: 0.82rem;
    }

    .dashboard-stats {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.9rem;
    }

    .dashboard-stat,
    .dashboard-module,
    .dashboard-quick-action {
        --tone: #197c6b;
        --tone-tint: #eaf5f1;
    }

    .dashboard-stat--blue,
    .dashboard-module--blue,
    .dashboard-quick-action--blue { --tone: #4b85bd; --tone-tint: #edf5fc; }
    .dashboard-stat--orange,
    .dashboard-module--orange,
    .dashboard-quick-action--orange { --tone: #c97b36; --tone-tint: #fff3e8; }
    .dashboard-stat--violet,
    .dashboard-module--violet,
    .dashboard-quick-action--violet { --tone: #786bb7; --tone-tint: #f2effb; }
    .dashboard-stat--teal,
    .dashboard-module--teal,
    .dashboard-quick-action--teal { --tone: #197c6b; --tone-tint: #eaf5f1; }
    .dashboard-stat--green,
    .dashboard-module--green,
    .dashboard-quick-action--green { --tone: #388b63; --tone-tint: #edf7f0; }
    .dashboard-stat--cyan,
    .dashboard-module--cyan,
    .dashboard-quick-action--cyan { --tone: #3a8b9b; --tone-tint: #eaf6f8; }
    .dashboard-stat--rose,
    .dashboard-module--rose,
    .dashboard-quick-action--rose { --tone: #c45f68; --tone-tint: #fdf0f0; }
    .dashboard-stat--amber,
    .dashboard-module--amber,
    .dashboard-quick-action--amber { --tone: #aa7a22; --tone-tint: #fbf5e8; }
    .dashboard-stat--coral,
    .dashboard-module--coral,
    .dashboard-quick-action--coral { --tone: #c76650; --tone-tint: #fff0ec; }

    .dashboard-stat {
        position: relative;
        display: flex;
        align-items: center;
        gap: 0.85rem;
        min-height: 96px;
        overflow: hidden;
        padding: 0.9rem 1rem;
        transition: transform 160ms ease, box-shadow 160ms ease;
    }

    .dashboard-stat-link {
        display: flex;
        color: inherit;
        text-decoration: none;
        cursor: pointer;
    }

    .dashboard-stat-link:focus-visible {
        outline: 3px solid var(--tone);
        outline-offset: 3px;
    }

    .dashboard-stat::after {
        position: absolute;
        right: -1.5rem;
        bottom: -2.7rem;
        width: 7rem;
        height: 7rem;
        border-radius: 50%;
        background: var(--tone-tint);
        content: "";
        opacity: 0.75;
    }

    .dashboard-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 36px rgba(18, 59, 53, 0.1);
    }

    .dashboard-stat-content {
        position: relative;
        z-index: 1;
        display: grid;
        flex: 1;
        min-width: 0;
        align-content: center;
    }

    .dashboard-stat-label {
        color: var(--text-secondary);
        font-size: 0.75rem;
        font-weight: 650;
        line-height: 1.2;
    }

    .dashboard-stat-icon,
    .dashboard-module-icon,
    .dashboard-quick-action-icon {
        display: grid;
        flex: 0 0 auto;
        place-items: center;
        background: var(--tone-tint);
        color: var(--tone);
    }

    .dashboard-stat-icon {
        position: relative;
        z-index: 1;
        width: 40px;
        height: 40px;
        border-radius: 0.75rem;
        background: var(--tone);
        color: #fff;
    }

    .dashboard-stat-icon svg {
        width: 20px;
        height: 20px;
    }

    .dashboard-stat-value {
        position: relative;
        z-index: 1;
        margin-top: 0.2rem;
        color: var(--brand-forest);
        font-size: 1.75rem;
        letter-spacing: -0.04em;
        line-height: 1;
    }

    .dashboard-stat-note {
        position: relative;
        z-index: 1;
        display: -webkit-box;
        overflow: hidden;
        margin-top: 0.25rem;
        font-size: 0.67rem;
        line-height: 1.25;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }

    .dashboard-modules {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 0.75rem;
    }

    .dashboard-module {
        position: relative;
        display: grid;
        grid-template-columns: 38px minmax(0, 1fr) 30px;
        grid-template-rows: auto auto;
        align-items: center;
        column-gap: 0.7rem;
        row-gap: 0.15rem;
        min-height: 96px;
        overflow: hidden;
        padding: 0.8rem;
        transition: border-color 160ms ease, box-shadow 160ms ease, transform 160ms ease;
    }

    .dashboard-module::before {
        position: absolute;
        top: -2.3rem;
        right: -2.4rem;
        width: 6rem;
        height: 6rem;
        border-radius: 50%;
        background: var(--tone-tint);
        content: "";
        opacity: 0.18;
        transition: transform 180ms ease;
    }

    .dashboard-module:hover::before {
        transform: scale(1.25);
    }

    .dashboard-module-icon {
        position: relative;
        z-index: 1;
        grid-column: 1;
        grid-row: 1 / span 2;
        width: 38px;
        height: 38px;
        border-radius: 0.9rem;
    }

    .dashboard-module-title {
        position: relative;
        z-index: 1;
        grid-column: 2;
        grid-row: 1;
        align-self: end;
        margin: 0;
        padding: 0;
        font-size: 0.84rem;
        line-height: 1.2;
    }

    .dashboard-module-description {
        position: relative;
        z-index: 1;
        grid-column: 2;
        grid-row: 2;
        align-self: start;
        margin: 0;
        overflow: hidden;
        font-size: 0.68rem;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }

    .dashboard-module-arrow {
        position: relative;
        z-index: 1;
        display: grid;
        grid-column: 3;
        grid-row: 1 / span 2;
        width: 30px;
        height: 30px;
        place-items: center;
        border-radius: 50%;
        background: var(--tone-tint);
        color: var(--tone);
        opacity: 0.65;
        transition: opacity 160ms ease, transform 160ms ease;
    }

    .dashboard-module-arrow svg {
        width: 15px;
        height: 15px;
    }

    .dashboard-module:hover .dashboard-module-arrow,
    .dashboard-module:focus-visible .dashboard-module-arrow {
        opacity: 1;
        transform: translate(0, 0);
    }

    .dashboard-quick-actions {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 0.35rem;
        padding: 0.65rem;
        border: 1px solid var(--border);
        border-radius: 1rem;
        background: var(--surface);
        box-shadow: var(--shadow-card);
    }

    .dashboard-quick-action {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        min-width: 0;
        min-height: 94px;
        padding: 0.7rem 0.45rem;
        border: 1px solid transparent;
        border-radius: 0.85rem;
        background: transparent;
        color: var(--brand-forest);
        font-size: 0.78rem;
        text-align: center;
        transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease;
    }

    .dashboard-quick-action:hover {
        transform: translateY(-2px);
        border-color: var(--border);
        background: var(--tone-tint);
        box-shadow: none;
    }

    .dashboard-quick-action-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
    }

    .dashboard-quick-action-icon svg {
        width: 19px;
        height: 19px;
    }

    .dashboard-columns {
        align-items: stretch;
        gap: 0.9rem;
    }

    .dashboard-panel {
        overflow: hidden;
        padding: 0.2rem 1.1rem 0.4rem;
        border-radius: 1.1rem;
    }

    .dashboard-panel-heading {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        min-height: 60px;
        border-bottom: 1px solid #eef2f0;
    }

    .dashboard-panel-heading h3 {
        flex: 1;
        margin: 0;
        font-size: 0.84rem;
    }

    .dashboard-panel-icon {
        display: grid;
        width: 34px;
        height: 34px;
        flex: 0 0 auto;
        place-items: center;
        border-radius: 0.7rem;
    }

    .dashboard-panel-icon--orange { background: #fff3e8; color: #c97b36; }
    .dashboard-panel-icon--cyan { background: #eaf6f8; color: #3a8b9b; }
    .dashboard-panel-icon--amber { background: #fbf5e8; color: #aa7a22; }
    .dashboard-panel-icon--violet { background: #f2effb; color: #786bb7; }

    .dashboard-panel-count {
        display: inline-flex;
        min-width: 26px;
        min-height: 26px;
        align-items: center;
        justify-content: center;
        padding: 0 0.4rem;
        border-radius: 999px;
        background: #f2f6f4;
        color: var(--text-secondary);
        font-size: 0.7rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .dashboard-list-item {
        align-items: center;
        padding: 0.78rem 0;
        border-top-color: #f0f3f1;
        font-size: 0.78rem;
    }

    .dashboard-list-item:hover {
        background: #fbfdfc;
    }

    .dashboard-row-main,
    .dashboard-row-copy {
        display: flex;
        min-width: 0;
    }

    .dashboard-row-main {
        align-items: center;
        gap: 0.65rem;
    }

    .dashboard-row-avatar {
        display: grid;
        width: 36px;
        height: 36px;
        flex: 0 0 auto;
        place-items: center;
        border-radius: 0.75rem;
        font-size: 0.78rem;
        font-weight: 750;
    }

    .dashboard-row-avatar svg {
        width: 18px;
        height: 18px;
    }

    .dashboard-row-avatar--blue { background: #edf5fc; color: #4b85bd; }
    .dashboard-row-avatar--cyan { background: #eaf6f8; color: #3a8b9b; }
    .dashboard-row-avatar--amber { background: #fbf5e8; color: #aa7a22; }
    .dashboard-row-avatar--violet { background: #f2effb; color: #786bb7; }

    .dashboard-row-copy {
        flex-direction: column;
        gap: 0.16rem;
    }

    .dashboard-row-copy strong {
        overflow: hidden;
        color: var(--text-primary);
        font-size: 0.76rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .dashboard-row-copy > span {
        overflow: hidden;
        margin-top: 0;
        color: var(--text-secondary);
        font-size: 0.69rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .dashboard-row-tail {
        display: grid;
        justify-items: end;
        gap: 0.3rem;
        flex: 0 0 auto;
    }

    .dashboard-row-tail time,
    .dashboard-activity-time {
        color: var(--text-secondary);
        font-size: 0.67rem;
        white-space: nowrap;
    }

    .dashboard-status {
        display: inline-flex;
        align-items: center;
        min-height: 21px;
        padding: 0.15rem 0.48rem;
        border-radius: 999px;
        background: #f0f3f2;
        color: #667570;
        font-size: 0.63rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .dashboard-status--confirmed,
    .dashboard-status--completed,
    .dashboard-status--paid,
    .dashboard-status--verified,
    .dashboard-status--active {
        background: #eaf5ef;
        color: #26734f;
    }

    .dashboard-status--pending,
    .dashboard-status--partial,
    .dashboard-status--unpaid,
    .dashboard-status--in-progress,
    .dashboard-status--in_progress,
    .dashboard-status--entered {
        background: #fff4e6;
        color: #9c6421;
    }

    .dashboard-status--cancelled,
    .dashboard-status--no-show,
    .dashboard-status--rejected {
        background: #f1f3f2;
        color: #687a75;
    }

    .dashboard-empty {
        display: flex;
        min-height: 80px;
        align-items: center;
        margin: 0;
        padding: 0.8rem 0;
        font-size: 0.77rem;
    }

    .dashboard-list-item--activity {
        cursor: default;
    }

    .dashboard-list-item--activity:hover {
        background: transparent;
    }

    .dashboard-activity-time {
        flex: 0 0 auto;
    }

    @media (max-width: 1200px) {
        .dashboard-modules,
        .dashboard-quick-actions {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .dashboard-analytics-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 980px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-modules,
        .dashboard-quick-actions {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .app-header-inner {
            width: min(100% - 2rem, 1440px);
        }

        .app-nav-inner {
            width: min(100% - 2rem, 1440px);
        }
    }

    @media (max-width: 720px) {
        .dashboard-analytics-heading {
            align-items: stretch;
            flex-direction: column;
        }

        .dashboard-period-filter {
            flex-wrap: wrap;
        }

        .dashboard-analytics-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .app-nav-inner {
            width: calc(100% - 1.5rem);
            min-height: 42px;
            gap: 0.15rem;
        }

        .app-nav-link {
            min-height: 32px;
            padding: 0.35rem 0.68rem;
            font-size: 0.72rem;
        }

        .dashboard {
            gap: 1rem;
        }

        .dashboard-hero {
            grid-template-columns: 1fr;
            grid-template-rows: auto auto auto;
            gap: 0.65rem;
            min-height: 0;
            padding: 1.25rem;
        }

        .dashboard-hero-visual {
            display: none;
        }

        .dashboard-date {
            position: relative;
            top: auto;
            right: auto;
            justify-self: end;
            padding: 0.4rem 0.55rem;
            animation: none;
        }

        .dashboard-date-icon {
            width: 32px;
            height: 32px;
        }

        .dashboard-date-label {
            font-size: 0.58rem;
        }

        .dashboard-date strong {
            font-size: 0.73rem;
        }

        .dashboard-hero .dashboard-eyebrow {
            margin-bottom: 0.65rem;
            padding: 0.4rem 0.65rem;
        }

        .dashboard-hero h1 {
            font-size: clamp(1.7rem, 5vw, 2.35rem);
        }

        .dashboard-hero-description {
            margin: 0.55rem 0 0.8rem;
            font-size: 0.88rem;
            line-height: 1.5;
        }

        .dashboard-button {
            min-height: 40px;
            padding: 0.55rem 0.75rem;
            font-size: 0.76rem;
        }

        .dashboard-hero-metrics {
            width: 100%;
            gap: 0.4rem;
            margin-top: 0;
        }

        .dashboard-modules,
        .dashboard-quick-actions {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-module {
            grid-template-columns: 34px minmax(0, 1fr) 24px;
            column-gap: 0.5rem;
            min-height: 84px;
            padding: 0.6rem;
        }

        .dashboard-module-icon {
            width: 34px;
            height: 34px;
        }

        .dashboard-module-title {
            font-size: 0.78rem;
            line-height: 1.2;
        }

        .dashboard-module-description {
            display: none;
        }

        .dashboard-module-arrow {
            width: 24px;
            height: 24px;
        }

        .dashboard-quick-actions {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .dashboard-quick-action {
            min-height: 84px;
            padding: 0.5rem 0.25rem;
            font-size: 0.68rem;
        }

        .dashboard-quick-action-icon {
            width: 34px;
            height: 34px;
        }

        .dashboard-columns {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 460px) {
        .dashboard-hero {
            gap: 0.55rem;
            padding: 1rem;
            border-radius: 1.2rem;
        }

        .dashboard-hero h1 {
            font-size: 1.9rem;
        }

        .dashboard-hero-description {
            font-size: 0.82rem;
        }

        .dashboard-hero-metrics {
            gap: 0.3rem;
        }

        .dashboard-hero-metric {
            min-height: 52px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.2rem;
            padding: 0.35rem 0.2rem;
            border-radius: 0.8rem;
            text-align: center;
        }

        .dashboard-hero-metric strong {
            font-size: 1rem;
        }

        .dashboard-hero-metric span {
            font-size: 0.56rem;
            line-height: 1.15;
        }

        .dashboard-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.65rem;
        }

        .dashboard-modules {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-stat {
            gap: 0.55rem;
            min-height: 96px;
            padding: 0.7rem;
        }

        .dashboard-stat-label {
            max-width: none;
            font-size: 0.67rem;
        }

        .dashboard-stat-icon {
            width: 32px;
            height: 32px;
            border-radius: 0.6rem;
        }

        .dashboard-stat-icon svg {
            width: 16px;
            height: 16px;
        }

        .dashboard-stat-value {
            font-size: 1.35rem;
        }

        .dashboard-stat-note {
            max-width: none;
            font-size: 0.59rem;
            line-height: 1.2;
        }

        .dashboard-module {
            grid-template-columns: 32px minmax(0, 1fr) 20px;
            min-height: 80px;
            padding: 0.5rem;
        }

        .dashboard-module-icon {
            width: 32px;
            height: 32px;
        }

        .dashboard-module-arrow {
            width: 20px;
            height: 20px;
        }

        .dashboard-quick-action {
            gap: 0.35rem;
            padding: 0.4rem 0.2rem;
            font-size: 0.65rem;
        }

        .dashboard-quick-action-icon {
            width: 32px;
            height: 32px;
        }

        .dashboard-panel {
            padding-right: 0.8rem;
            padding-left: 0.8rem;
        }

        .dashboard-panel-heading {
            gap: 0.45rem;
        }

        .dashboard-panel-heading h3 {
            font-size: 0.78rem;
        }

        .dashboard-row-tail time {
            max-width: 5.2rem;
            font-size: 0.62rem;
            text-align: right;
            white-space: normal;
        }
    }

    .dashboard-list-item .dashboard-row-main,
    .dashboard-list-item .dashboard-row-copy {
        display: flex;
        margin-top: 0;
    }

    .dashboard-list-item .dashboard-row-avatar {
        display: grid;
        margin-top: 0;
    }

    .dashboard-list-item .dashboard-row-tail {
        display: grid;
        margin-top: 0;
    }

    .dashboard-list-item .dashboard-status {
        display: inline-flex;
        margin-top: 0;
    }

    .app-main h1.text-4xl,
    .app-main h1.text-3xl,
    .app-main h2.text-4xl,
    .app-main h2.text-3xl {
        color: var(--brand-forest) !important;
        letter-spacing: -0.035em;
    }

    .app-main [class~="text-blue-600"],
    .app-main [class~="text-blue-700"],
    .app-main [class~="text-blue-800"] {
        color: var(--brand-emerald) !important;
    }

    .app-main [class~="bg-blue-50"],
    .app-main [class~="bg-blue-100"] {
        background-color: var(--brand-mint) !important;
    }

    .app-main [class~="bg-gradient-to-r"][class~="from-blue-50"][class~="to-blue-100"] {
        background: var(--brand-mint) !important;
    }

    .app-main [class~="bg-gradient-to-br"][class~="from-blue-400"][class~="to-blue-600"] {
        background: linear-gradient(135deg, #62ad9d, var(--brand-emerald)) !important;
    }

    .app-main .bg-white[class*="rounded-"][class*="border"] {
        border-color: var(--border) !important;
        box-shadow: var(--shadow-card);
    }

    .app-main [class~="bg-gradient-to-r"][class~="from-blue-500"][class~="to-blue-600"],
    .app-main [class~="bg-blue-600"] {
        border-color: var(--brand-emerald);
        background: linear-gradient(115deg, var(--brand-emerald), var(--brand-emerald-strong)) !important;
        color: white !important;
    }

    .app-main a[class~="bg-indigo-600"],
    .app-main button[class~="bg-indigo-600"],
    .app-main a[class~="bg-purple-600"],
    .app-main button[class~="bg-purple-600"] {
        border-color: var(--brand-emerald);
        background: linear-gradient(115deg, var(--brand-emerald), var(--brand-emerald-strong)) !important;
        color: white !important;
    }

    .app-main a[class~="bg-blue-600"]:hover,
    .app-main button[class~="bg-blue-600"]:hover,
    .app-main a[class~="bg-indigo-600"]:hover,
    .app-main button[class~="bg-indigo-600"]:hover,
    .app-main a[class~="bg-purple-600"]:hover,
    .app-main button[class~="bg-purple-600"]:hover {
        border-color: var(--brand-emerald-strong);
        background: var(--brand-emerald-strong) !important;
        box-shadow: 0 7px 16px rgba(18, 59, 53, 0.16);
        color: white !important;
        transform: translateY(-1px);
    }

    .app-main input:focus,
    .app-main select:focus,
    .app-main textarea:focus {
        border-color: var(--brand-emerald) !important;
        outline: 3px solid rgba(25, 124, 107, 0.12);
        outline-offset: 0;
    }

    .report-chart-card {
        border-color: var(--border) !important;
        box-shadow: var(--shadow-card) !important;
    }

    .report-chart-card h3 {
        color: var(--brand-forest);
    }

    .chart-unavailable {
        position: absolute;
        inset: auto 0 0;
        padding: 0.7rem 1rem;
        border: 1px solid #f3d9a6;
        border-radius: 0.75rem;
        background: #fff8e9;
        color: #805d1b;
        font-size: 0.78rem;
        text-align: center;
    }

    .app-list-view > .max-w-7xl {
        max-width: 100%;
    }

    .app-list-view .max-w-7xl > .mb-8.flex.items-center.justify-between,
    .app-list-view .inventory-page-heading {
        align-items: flex-end;
        gap: 1.25rem;
        padding-bottom: 1.1rem;
        border-bottom: 1px solid var(--border);
    }

    .app-list-view .max-w-7xl > .mb-8.flex.items-center.justify-between h1,
    .app-list-view .max-w-7xl > .mb-8.flex.items-center.justify-between h2,
    .app-list-view .inventory-page-heading h1,
    .app-list-view .inventory-page-heading h2,
    .app-list-view h1.text-2xl,
    .app-list-view h2.text-3xl {
        color: var(--brand-forest) !important;
        font-weight: 750;
        letter-spacing: -0.035em;
    }

    .app-list-view .max-w-7xl > .mb-8.flex.items-center.justify-between p,
    .app-list-view .inventory-page-heading p {
        color: var(--text-secondary);
        line-height: 1.55;
    }

    .app-list-view .bg-white[class*="rounded-"][class*="shadow"] {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 1rem !important;
        box-shadow: var(--shadow-card);
    }

    .app-list-view .overflow-x-auto {
        overscroll-behavior-x: contain;
        scrollbar-color: #b7d9d0 transparent;
        scrollbar-width: thin;
    }

    .app-list-view table {
        border-color: var(--border);
        border-collapse: separate;
        border-spacing: 0;
        color: var(--text-primary);
        font-size: 0.84rem;
    }

    .app-list-view thead th {
        border-color: #dcebe5;
        background: linear-gradient(115deg, #eaf6f1, #f5faf7) !important;
        color: var(--brand-forest) !important;
        font-size: 0.68rem;
        font-weight: 750;
        letter-spacing: 0.065em;
        white-space: nowrap;
    }

    .app-list-view tbody tr {
        transition: background-color 140ms ease;
    }

    .app-list-view tbody tr:hover {
        background-color: #f5faf7;
    }

    .app-list-view tbody td {
        border-color: #edf2ef;
        vertical-align: middle;
    }

    .app-list-view a:focus-visible,
    .app-list-view button:focus-visible,
    .app-list-view select:focus-visible,
    .app-list-view input:focus-visible {
        outline: 3px solid rgba(25, 124, 107, 0.28);
        outline-offset: 2px;
    }

    @media (min-width: 1024px) and (min-height: 700px) {
        .dashboard {
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 0.42rem;
        }

        .dashboard > .dashboard-section {
            grid-column: 1 / -1;
            margin-top: 0;
        }

        .dashboard > .dashboard-hero {
            grid-column: 1 / -1;
            grid-template-columns: minmax(0, 1.1fr) minmax(0, 0.9fr);
            grid-template-rows: 1fr;
            gap: 0.5rem;
            min-height: 148px;
            padding: 1rem 1.15rem;
            border-radius: 1.2rem;
        }

        .dashboard-hero-copy {
            max-width: none;
        }

        .dashboard-hero .dashboard-eyebrow {
            margin-bottom: 0.4rem;
            padding: 0.32rem 0.6rem;
            font-size: 0.58rem;
        }

        .dashboard-hero h1 {
            font-size: clamp(1.7rem, 2.3vw, 2.25rem);
        }

        .dashboard-hero-description {
            margin: 0.35rem 0 0.5rem;
            font-size: 0.8rem;
            line-height: 1.4;
        }

        .dashboard-hero-actions {
            gap: 0.45rem;
        }

        .dashboard-hero .dashboard-button {
            min-height: 34px;
            padding: 0.4rem 0.7rem;
            font-size: 0.7rem;
        }

        .dashboard-hero-visual {
            grid-template-rows: minmax(0, 1fr);
            min-height: 112px;
        }

        .dashboard-hero-art-wrap {
            max-width: 280px;
        }

        .dashboard-hero-art {
            max-height: 128px;
        }

        .dashboard-hero-caption,
        .dashboard-hero-metrics {
            display: none;
        }

        .dashboard-date {
            top: 0.55rem;
            right: 0.7rem;
            gap: 0.45rem;
            padding: 0.35rem 0.5rem;
            border-radius: 0.8rem;
        }

        .dashboard-date-icon {
            width: 30px;
            height: 30px;
        }

        .dashboard > .dashboard-section[aria-labelledby="quick-actions-title"] {
            grid-column: 1 / -1;
        }

        .dashboard > .dashboard-section[aria-labelledby="modules-title"] {
            grid-column: 1 / -1;
        }

        .dashboard > .dashboard-section[aria-labelledby="modules-title"] .dashboard-section-heading p,
        .dashboard > .dashboard-section[aria-labelledby="overview-title"] .dashboard-section-heading p {
            display: none;
        }

        .dashboard-section-heading {
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .dashboard > .dashboard-section[aria-labelledby="quick-actions-title"] .dashboard-section-kicker,
        .dashboard > .dashboard-section[aria-labelledby="modules-title"] .dashboard-section-kicker,
        .dashboard > .dashboard-section[aria-labelledby="overview-title"] .dashboard-section-kicker {
            display: none;
        }

        .dashboard-section-kicker {
            margin-bottom: 0.25rem;
            font-size: 0.57rem;
        }

        .dashboard-section-heading h2 {
            font-size: 0.95rem;
        }

        .dashboard-section-heading p {
            margin-top: 0.1rem;
            font-size: 0.68rem;
        }

        .dashboard-quick-actions {
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 0.35rem;
            padding: 0.45rem;
            border-radius: 0.8rem;
        }

        .dashboard-quick-action {
            flex-direction: row;
            justify-content: flex-start;
            gap: 0.5rem;
            min-height: 60px;
            padding: 0.5rem 0.6rem;
            border-radius: 0.65rem;
            font-size: 0.78rem;
            line-height: 1.2;
            text-align: left;
        }

        .dashboard-quick-action-icon {
            width: 34px;
            height: 34px;
        }

        .dashboard-quick-action-icon svg {
            width: 19px;
            height: 19px;
        }

        .dashboard-modules {
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 0.45rem;
        }

        .dashboard-module {
            grid-template-columns: 28px minmax(0, 1fr) 18px;
            grid-template-rows: 1fr;
            column-gap: 0.35rem;
            row-gap: 0;
            min-height: 48px;
            padding: 0.4rem;
            border-radius: 0.75rem;
        }

        .dashboard-module::before {
            display: none;
        }

        .dashboard-module-icon {
            grid-row: 1;
            width: 30px;
            height: 30px;
            border-radius: 0.6rem;
        }

        .dashboard-module-title {
            grid-row: 1;
            align-self: center;
            font-size: 0.78rem;
            line-height: 1.1;
        }

        .dashboard-module-description {
            display: none;
        }

        .dashboard-module-arrow {
            grid-row: 1;
            width: 20px;
            height: 20px;
        }

        .dashboard-module-arrow svg {
            width: 14px;
            height: 14px;
        }

        .dashboard-stats {
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 0.5rem;
        }

        .dashboard-stat {
            gap: 0.45rem;
            min-height: 50px;
            padding: 0.35rem 0.6rem;
            border-radius: 0.75rem;
        }

        .dashboard-stat-icon {
            width: 34px;
            height: 34px;
            border-radius: 0.6rem;
        }

        .dashboard-stat-icon svg {
            width: 17px;
            height: 17px;
        }

        .dashboard-stat-content {
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
            column-gap: 0.45rem;
        }

        .dashboard-stat-label {
            grid-column: 1;
            grid-row: 1;
            font-size: 0.72rem;
            line-height: 1.1;
        }

        .dashboard-stat-value {
            grid-column: 2;
            grid-row: 1;
            margin: 0;
            font-size: 1.15rem;
        }

        .dashboard-stat-note {
            display: none;
        }
    }

    @media (min-width: 1024px) and (min-height: 768px) {
        .dashboard {
            gap: 0.6rem;
        }

        .dashboard-section-heading {
            margin-bottom: 0.6rem;
        }

        .dashboard-quick-actions {
            gap: 0.45rem;
            padding: 0.55rem;
        }

        .dashboard-quick-action {
            min-height: 68px;
            padding: 0.55rem 0.65rem;
            font-size: 0.8rem;
        }

        .dashboard-quick-action-icon {
            width: 36px;
            height: 36px;
        }

        .dashboard-modules {
            gap: 0.5rem;
        }

        .dashboard-module {
            grid-template-columns: 32px minmax(0, 1fr) 20px;
            min-height: 54px;
            padding: 0.45rem;
        }

        .dashboard-module-icon {
            width: 32px;
            height: 32px;
        }

        .dashboard-module-title {
            font-size: 0.8rem;
        }

        .dashboard-module-arrow {
            width: 22px;
            height: 22px;
        }

        .dashboard-stats {
            gap: 0.55rem;
        }

        .dashboard-stat {
            gap: 0.55rem;
            min-height: 54px;
            padding: 0.4rem 0.65rem;
        }

        .dashboard-stat-icon {
            width: 36px;
            height: 36px;
        }

        .dashboard-stat-label {
            font-size: 0.75rem;
        }

        .dashboard-stat-value {
            font-size: 1.2rem;
        }
    }

    @media (min-width: 1024px) and (min-height: 820px) {
        .dashboard-modules {
            gap: 0.6rem;
        }

        .dashboard-module {
            min-height: 60px;
            padding: 0.55rem 0.6rem;
            border-radius: 0.85rem;
        }

        .dashboard-stats {
            gap: 0.6rem;
        }

        .dashboard-stat {
            min-height: 60px;
            padding: 0.5rem 0.75rem;
            border-radius: 0.85rem;
        }
    }



    .app-list-view .pagination {
        gap: 0.25rem;
    }

    .inventory-page-actions {
        flex-wrap: wrap;
    }

    #attention {
        scroll-margin-top: 9rem;
    }

    @media (max-width: 720px) {
        .app-main .mb-8.flex.items-center.justify-between {
            align-items: flex-start;
            flex-direction: column;
            gap: 1rem;
        }

        .app-list-view .max-w-7xl > .mb-8.flex.items-center.justify-between,
        .app-list-view .inventory-page-heading {
            align-items: stretch;
            padding-bottom: 0.85rem;
        }

        .app-list-view .max-w-7xl > .mb-8.flex.items-center.justify-between > div:last-child,
        .app-list-view .inventory-page-actions {
            width: 100%;
            flex-wrap: wrap;
        }

        .app-list-view .overflow-x-auto table {
            min-width: 680px;
        }

        .inventory-page-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 1rem;
        }

        .inventory-page-actions {
            width: 100%;
        }
    }

    html[data-theme="dark"] body {
        background: var(--canvas);
        color: var(--text-primary);
    }

    html[data-theme="dark"] .app-header {
        background: rgba(16, 24, 22, 0.96);
    }

    html[data-theme="dark"] .app-nav {
        background: rgba(21, 32, 29, 0.92);
    }

    html[data-theme="dark"] .app-header .global-search,
    html[data-theme="dark"] .header-quick-link,
    html[data-theme="dark"] .header-alert-link,
    html[data-theme="dark"] .profile-menu summary,
    html[data-theme="dark"] .profile-menu-panel,
    html[data-theme="dark"] .operational-attention-panel,
    html[data-theme="dark"] .auth-shell,
    html[data-theme="dark"] .auth-field input,
    html[data-theme="dark"] .dashboard-module,
    html[data-theme="dark"] .dashboard-quick-action,
    html[data-theme="dark"] .dashboard-period-filter select,
    html[data-theme="dark"] .dashboard-panel {
        background-color: var(--surface);
        color: var(--text-primary);
    }

    html[data-theme="dark"] .header-alert-count {
        border-color: var(--surface);
        background: #b73542;
    }

    html[data-theme="dark"] .user-action--view {
        border-color: #31574b;
        background: #213a33;
        color: #9be0ca;
    }

    html[data-theme="dark"] .user-action--edit {
        border-color: #3d4b46;
        background: #222f2b;
        color: #d1ddd8;
    }

    html[data-theme="dark"] .user-action--delete {
        border-color: #654147;
        background: #3f282b;
        color: #f3a5ab;
    }

    html[data-theme="dark"] .operational-attention-item-count {
        background: #294239;
        color: #d7eee7;
    }

    html[data-theme="dark"] .auth-page {
        background:
            radial-gradient(ellipse at 12% 8%, rgba(52, 127, 108, 0.18), transparent 34rem),
            linear-gradient(145deg, #101816 0%, #172722 100%);
    }

    html[data-theme="dark"] .auth-shell {
        border-color: var(--border);
    }

    html[data-theme="dark"] .auth-aside,
    html[data-theme="dark"] .skip-link {
        background: #123b35;
    }

    html[data-theme="dark"] .app-main input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
    html[data-theme="dark"] .app-main select,
    html[data-theme="dark"] .app-main textarea {
        background-color: var(--surface);
        color: var(--text-primary);
    }

    html[data-theme="dark"] .dashboard-list-item {
        border-top-color: var(--border);
    }

    html[data-theme="dark"] .dashboard-status--confirmed,
    html[data-theme="dark"] .dashboard-status--completed,
    html[data-theme="dark"] .dashboard-status--paid,
    html[data-theme="dark"] .dashboard-status--verified,
    html[data-theme="dark"] .dashboard-status--active {
        background: #1f3a30;
        color: #9bd8b2;
    }

    html[data-theme="dark"] .dashboard-status--pending,
    html[data-theme="dark"] .dashboard-status--partial,
    html[data-theme="dark"] .dashboard-status--unpaid,
    html[data-theme="dark"] .dashboard-status--in-progress,
    html[data-theme="dark"] .dashboard-status--in_progress,
    html[data-theme="dark"] .dashboard-status--entered {
        background: #3a3020;
        color: #f0c77b;
    }

    html[data-theme="dark"] .dashboard-status--cancelled,
    html[data-theme="dark"] .dashboard-status--no-show,
    html[data-theme="dark"] .dashboard-status--rejected {
        background: #2b3532;
        color: #c2ceca;
    }

    html[data-theme="dark"] .app-list-view tr:hover,
    html[data-theme="dark"] [class~="hover:bg-gray-50"]:hover,
    html[data-theme="dark"] [class~="hover:bg-slate-50"]:hover,
    html[data-theme="dark"] [class~="hover:bg-zinc-50"]:hover,
    html[data-theme="dark"] [class~="hover:bg-neutral-50"]:hover,
    html[data-theme="dark"] [class~="hover:bg-stone-50"]:hover {
        background-color: #22332e !important;
    }

    html[data-theme="dark"] [class~="bg-white"] {
        background-color: var(--surface) !important;
    }

    html[data-theme="dark"] [class~="bg-gray-50"],
    html[data-theme="dark"] [class~="bg-slate-50"],
    html[data-theme="dark"] [class~="bg-zinc-50"],
    html[data-theme="dark"] [class~="bg-neutral-50"],
    html[data-theme="dark"] [class~="bg-stone-50"] {
        background-color: #1d2b28 !important;
    }

    html[data-theme="dark"] [class~="bg-gray-100"],
    html[data-theme="dark"] [class~="bg-slate-100"],
    html[data-theme="dark"] [class~="bg-zinc-100"],
    html[data-theme="dark"] [class~="bg-neutral-100"],
    html[data-theme="dark"] [class~="bg-stone-100"] {
        background-color: #243530 !important;
    }

    html[data-theme="dark"] [class~="bg-gray-200"],
    html[data-theme="dark"] [class~="bg-slate-200"],
    html[data-theme="dark"] [class~="bg-zinc-200"],
    html[data-theme="dark"] [class~="bg-neutral-200"],
    html[data-theme="dark"] [class~="bg-stone-200"] {
        background-color: #30423c !important;
    }

    html[data-theme="dark"] [class~="text-gray-900"],
    html[data-theme="dark"] [class~="text-gray-800"],
    html[data-theme="dark"] [class~="text-slate-900"],
    html[data-theme="dark"] [class~="text-slate-800"],
    html[data-theme="dark"] [class~="text-zinc-900"],
    html[data-theme="dark"] [class~="text-zinc-800"],
    html[data-theme="dark"] [class~="text-neutral-900"],
    html[data-theme="dark"] [class~="text-neutral-800"],
    html[data-theme="dark"] [class~="text-stone-900"],
    html[data-theme="dark"] [class~="text-stone-800"] {
        color: var(--text-primary) !important;
    }

    html[data-theme="dark"] [class~="text-gray-700"],
    html[data-theme="dark"] [class~="text-gray-600"],
    html[data-theme="dark"] [class~="text-gray-500"],
    html[data-theme="dark"] [class~="text-gray-400"],
    html[data-theme="dark"] [class~="text-slate-700"],
    html[data-theme="dark"] [class~="text-slate-600"],
    html[data-theme="dark"] [class~="text-slate-500"],
    html[data-theme="dark"] [class~="text-slate-400"],
    html[data-theme="dark"] [class~="text-zinc-700"],
    html[data-theme="dark"] [class~="text-zinc-600"],
    html[data-theme="dark"] [class~="text-zinc-500"],
    html[data-theme="dark"] [class~="text-neutral-700"],
    html[data-theme="dark"] [class~="text-neutral-600"],
    html[data-theme="dark"] [class~="text-neutral-500"],
    html[data-theme="dark"] [class~="text-stone-700"],
    html[data-theme="dark"] [class~="text-stone-600"],
    html[data-theme="dark"] [class~="text-stone-500"] {
        color: var(--text-secondary) !important;
    }

    html[data-theme="dark"] [class~="border-gray-100"],
    html[data-theme="dark"] [class~="border-gray-200"],
    html[data-theme="dark"] [class~="border-gray-300"],
    html[data-theme="dark"] [class~="border-slate-100"],
    html[data-theme="dark"] [class~="border-slate-200"],
    html[data-theme="dark"] [class~="border-slate-300"],
    html[data-theme="dark"] [class~="border-zinc-100"],
    html[data-theme="dark"] [class~="border-zinc-200"],
    html[data-theme="dark"] [class~="border-zinc-300"],
    html[data-theme="dark"] [class~="border-neutral-100"],
    html[data-theme="dark"] [class~="border-neutral-200"],
    html[data-theme="dark"] [class~="border-neutral-300"],
    html[data-theme="dark"] [class~="border-stone-100"],
    html[data-theme="dark"] [class~="border-stone-200"],
    html[data-theme="dark"] [class~="border-stone-300"],
    html[data-theme="dark"] [class~="divide-gray-200"] > :not([hidden]) ~ :not([hidden]),
    html[data-theme="dark"] [class~="divide-slate-200"] > :not([hidden]) ~ :not([hidden]) {
        border-color: var(--border) !important;
    }

    html[data-theme="dark"] [class~="bg-green-50"],
    html[data-theme="dark"] [class~="bg-emerald-50"],
    html[data-theme="dark"] [class~="bg-teal-50"],
    html[data-theme="dark"] [class~="bg-lime-50"] {
        background-color: #19352c !important;
    }

    html[data-theme="dark"] [class~="bg-green-100"],
    html[data-theme="dark"] [class~="bg-emerald-100"],
    html[data-theme="dark"] [class~="bg-teal-100"],
    html[data-theme="dark"] [class~="bg-lime-100"] {
        background-color: #244536 !important;
    }

    html[data-theme="dark"] [class~="text-green-700"],
    html[data-theme="dark"] [class~="text-green-800"],
    html[data-theme="dark"] [class~="text-emerald-700"],
    html[data-theme="dark"] [class~="text-emerald-800"],
    html[data-theme="dark"] [class~="text-teal-700"],
    html[data-theme="dark"] [class~="text-teal-800"],
    html[data-theme="dark"] [class~="text-lime-700"],
    html[data-theme="dark"] [class~="text-lime-800"] {
        color: #93d6ab !important;
    }

    html[data-theme="dark"] [class~="border-green-200"],
    html[data-theme="dark"] [class~="border-green-300"],
    html[data-theme="dark"] [class~="border-emerald-200"],
    html[data-theme="dark"] [class~="border-emerald-300"],
    html[data-theme="dark"] [class~="border-teal-200"],
    html[data-theme="dark"] [class~="border-lime-200"] {
        border-color: #355a45 !important;
    }

    html[data-theme="dark"] [class~="bg-red-50"],
    html[data-theme="dark"] [class~="bg-rose-50"],
    html[data-theme="dark"] [class~="bg-pink-50"] {
        background-color: #382629 !important;
    }

    html[data-theme="dark"] [class~="bg-red-100"],
    html[data-theme="dark"] [class~="bg-rose-100"],
    html[data-theme="dark"] [class~="bg-pink-100"] {
        background-color: #482d31 !important;
    }

    html[data-theme="dark"] [class~="text-red-700"],
    html[data-theme="dark"] [class~="text-red-800"],
    html[data-theme="dark"] [class~="text-rose-700"],
    html[data-theme="dark"] [class~="text-rose-800"],
    html[data-theme="dark"] [class~="text-pink-700"],
    html[data-theme="dark"] [class~="text-pink-800"] {
        color: #f2a4aa !important;
    }

    html[data-theme="dark"] [class~="border-red-200"],
    html[data-theme="dark"] [class~="border-red-300"],
    html[data-theme="dark"] [class~="border-rose-200"],
    html[data-theme="dark"] [class~="border-pink-200"] {
        border-color: #633d42 !important;
    }

    html[data-theme="dark"] [class~="bg-amber-50"],
    html[data-theme="dark"] [class~="bg-yellow-50"],
    html[data-theme="dark"] [class~="bg-orange-50"] {
        background-color: #392f1e !important;
    }

    html[data-theme="dark"] [class~="bg-amber-100"],
    html[data-theme="dark"] [class~="bg-yellow-100"],
    html[data-theme="dark"] [class~="bg-orange-100"] {
        background-color: #4a3b24 !important;
    }

    html[data-theme="dark"] [class~="text-amber-700"],
    html[data-theme="dark"] [class~="text-amber-800"],
    html[data-theme="dark"] [class~="text-yellow-700"],
    html[data-theme="dark"] [class~="text-yellow-800"],
    html[data-theme="dark"] [class~="text-orange-700"],
    html[data-theme="dark"] [class~="text-orange-800"] {
        color: #f0c77b !important;
    }

    html[data-theme="dark"] [class~="border-amber-200"],
    html[data-theme="dark"] [class~="border-yellow-200"],
    html[data-theme="dark"] [class~="border-orange-200"] {
        border-color: #66532f !important;
    }

    html[data-theme="dark"] [class~="bg-blue-50"],
    html[data-theme="dark"] [class~="bg-indigo-50"],
    html[data-theme="dark"] [class~="bg-cyan-50"],
    html[data-theme="dark"] [class~="bg-sky-50"] {
        background-color: #1c3040 !important;
    }

    html[data-theme="dark"] [class~="bg-blue-100"],
    html[data-theme="dark"] [class~="bg-indigo-100"],
    html[data-theme="dark"] [class~="bg-cyan-100"],
    html[data-theme="dark"] [class~="bg-sky-100"] {
        background-color: #263d50 !important;
    }

    html[data-theme="dark"] [class~="text-blue-700"],
    html[data-theme="dark"] [class~="text-blue-800"],
    html[data-theme="dark"] [class~="text-indigo-700"],
    html[data-theme="dark"] [class~="text-indigo-800"],
    html[data-theme="dark"] [class~="text-cyan-700"],
    html[data-theme="dark"] [class~="text-cyan-800"],
    html[data-theme="dark"] [class~="text-sky-700"],
    html[data-theme="dark"] [class~="text-sky-800"] {
        color: #9cc9ef !important;
    }

    html[data-theme="dark"] [class~="border-blue-200"],
    html[data-theme="dark"] [class~="border-indigo-200"],
    html[data-theme="dark"] [class~="border-cyan-200"],
    html[data-theme="dark"] [class~="border-sky-200"] {
        border-color: #3b5870 !important;
    }

    html[data-theme="dark"] [class~="bg-purple-50"],
    html[data-theme="dark"] [class~="bg-violet-50"] {
        background-color: #30283e !important;
    }

    html[data-theme="dark"] [class~="bg-purple-100"],
    html[data-theme="dark"] [class~="bg-violet-100"] {
        background-color: #3c3150 !important;
    }

    html[data-theme="dark"] [class~="text-purple-700"],
    html[data-theme="dark"] [class~="text-purple-800"],
    html[data-theme="dark"] [class~="text-violet-700"],
    html[data-theme="dark"] [class~="text-violet-800"] {
        color: #c4b1f1 !important;
    }

    html[data-theme="dark"] [class~="border-purple-200"],
    html[data-theme="dark"] [class~="border-violet-200"] {
        border-color: #55456f !important;
    }

    html[data-theme="dark"] .brand-wordmark-accent,
    html[data-theme="dark"] .header-quick-link:hover,
    html[data-theme="dark"] .dashboard-module-icon,
    html[data-theme="dark"] .auth-link,
    html[data-theme="dark"] .password-toggle,
    html[data-theme="dark"] .patient-back-link:hover,
    html[data-theme="dark"] .patient-fields dd a,
    html[data-theme="dark"] .patient-history-item > span:last-child,
    html[data-theme="dark"] .dashboard-list-item:hover strong,
    html[data-theme="dark"] .dashboard-section-kicker {
        color: #75d7bb;
    }

    html[data-theme="dark"] .dashboard-stat,
    html[data-theme="dark"] .dashboard-module,
    html[data-theme="dark"] .dashboard-quick-action {
        --tone-tint: color-mix(in srgb, var(--tone, #197c6b) 18%, var(--surface));
    }

    html[data-theme="dark"] .dashboard-panel-icon--orange {
        background: #3b3023;
        color: #f0bd74;
    }

    html[data-theme="dark"] .dashboard-panel-icon--cyan {
        background: #203742;
        color: #83cfe0;
    }

    html[data-theme="dark"] .dashboard-panel-icon--amber {
        background: #3d3524;
        color: #e5c16c;
    }

    html[data-theme="dark"] .dashboard-panel-icon--violet {
        background: #332d45;
        color: #b7a5e8;
    }

    html[data-theme="dark"] .chart-unavailable {
        border-color: #66532f;
        background: #392f1e;
        color: #f0c77b;
    }

    html[data-theme="dark"] .app-main [class~="text-blue-600"],
    html[data-theme="dark"] .app-main [class~="text-blue-700"],
    html[data-theme="dark"] .app-main [class~="text-blue-800"] {
        color: #75d7bb !important;
    }

    .app-main :is(button, input[type="submit"], input[type="button"]):not(.dashboard-button),
    .app-main a[role="button"] {
        border-radius: 999px;
        font-family: inherit;
        font-weight: 650;
        transition: transform 160ms ease, box-shadow 160ms ease, background-color 160ms ease, border-color 160ms ease, color 160ms ease;
    }

    .app-main :is(button, input[type="submit"], input[type="button"]):not(.dashboard-button):hover,
    .app-main a[role="button"]:hover {
        transform: translateY(-1px);
    }

    .app-main :is(button, input[type="submit"]):disabled {
        cursor: not-allowed;
        opacity: 0.58;
        transform: none;
    }

    .app-main :is(button[type="submit"], input[type="submit"]):not([class*="bg-"]):not(.user-action) {
        border: 1px solid var(--brand-emerald);
        border-radius: 999px;
        background: var(--brand-emerald);
        color: #fff;
        box-shadow: 0 7px 16px rgba(18, 59, 53, 0.12);
    }

    .app-main :is(button[type="submit"], input[type="submit"]):not([class*="bg-"]):not(.user-action):hover {
        border-color: var(--brand-emerald-strong);
        background: var(--brand-emerald-strong);
        box-shadow: 0 9px 20px rgba(18, 59, 53, 0.16);
    }

    .app-main :is(a, button, input[type="submit"], input[type="button"]):is(
        [class~="bg-gradient-to-r"][class~="from-blue-500"][class~="to-blue-600"],
        [class~="bg-blue-500"],
        [class~="bg-blue-600"],
        [class~="bg-blue-700"],
        [class~="bg-indigo-600"],
        [class~="bg-indigo-700"],
        [class~="bg-purple-600"],
        [class~="bg-purple-700"],
        [class~="bg-emerald-600"],
        [class~="bg-emerald-700"],
        [class~="bg-green-600"],
        [class~="bg-green-700"]
    ) {
        border: 1px solid var(--brand-emerald) !important;
        border-radius: 999px !important;
        background: linear-gradient(115deg, var(--brand-emerald), var(--brand-emerald-strong)) !important;
        color: #fff !important;
        box-shadow: 0 7px 16px rgba(18, 59, 53, 0.12);
        text-decoration: none;
    }

    .app-main :is(a, button, input[type="submit"], input[type="button"]):is(
        [class~="bg-gradient-to-r"][class~="from-blue-500"][class~="to-blue-600"],
        [class~="bg-blue-500"],
        [class~="bg-blue-600"],
        [class~="bg-blue-700"],
        [class~="bg-indigo-600"],
        [class~="bg-indigo-700"],
        [class~="bg-purple-600"],
        [class~="bg-purple-700"],
        [class~="bg-emerald-600"],
        [class~="bg-emerald-700"],
        [class~="bg-green-600"],
        [class~="bg-green-700"]
    ):is(:hover, :focus-visible) {
        transform: translateY(-1px);
        border-color: var(--brand-emerald-strong) !important;
        background: var(--brand-emerald-strong) !important;
        box-shadow: 0 9px 20px rgba(18, 59, 53, 0.16);
    }

    .app-main :is(a, button, input[type="submit"], input[type="button"]):is(
        [class~="bg-blue-50"],
        [class~="bg-blue-100"],
        [class~="bg-blue-200"],
        [class~="bg-green-50"],
        [class~="bg-green-100"],
        [class~="bg-green-200"],
        [class~="bg-emerald-50"],
        [class~="bg-emerald-100"],
        [class~="bg-emerald-200"]
    ) {
        border: 1px solid #d5e8e2 !important;
        border-radius: 999px !important;
        background: var(--brand-mint) !important;
        color: var(--brand-emerald) !important;
        box-shadow: none;
        text-decoration: none;
    }

    .app-main :is(a, button, input[type="submit"], input[type="button"]):is(
        [class~="bg-blue-50"],
        [class~="bg-blue-100"],
        [class~="bg-blue-200"],
        [class~="bg-green-50"],
        [class~="bg-green-100"],
        [class~="bg-green-200"],
        [class~="bg-emerald-50"],
        [class~="bg-emerald-100"],
        [class~="bg-emerald-200"]
    ):is(:hover, :focus-visible) {
        border-color: var(--brand-emerald) !important;
        background: #d7ebe4 !important;
        color: var(--brand-forest) !important;
    }

    html[data-theme="dark"] .app-main :is(a, button, input[type="submit"], input[type="button"]):is(
        [class~="bg-blue-50"],
        [class~="bg-blue-100"],
        [class~="bg-blue-200"],
        [class~="bg-green-50"],
        [class~="bg-green-100"],
        [class~="bg-green-200"],
        [class~="bg-emerald-50"],
        [class~="bg-emerald-100"],
        [class~="bg-emerald-200"]
    ) {
        border-color: #3d6558 !important;
        background: #233b35 !important;
        color: #b5e3d3 !important;
    }

    html[data-theme="dark"] .app-main :is(a, button, input[type="submit"], input[type="button"]):is(
        [class~="bg-blue-50"],
        [class~="bg-blue-100"],
        [class~="bg-blue-200"],
        [class~="bg-green-50"],
        [class~="bg-green-100"],
        [class~="bg-green-200"],
        [class~="bg-emerald-50"],
        [class~="bg-emerald-100"],
        [class~="bg-emerald-200"]
    ):is(:hover, :focus-visible) {
        border-color: #639a83 !important;
        background: #2b493e !important;
        color: #d7eee7 !important;
    }

    .app-main :is(a, button, input[type="submit"], input[type="button"]):is(
        [class~="bg-slate-50"],
        [class~="bg-slate-100"],
        [class~="bg-slate-200"],
        [class~="bg-slate-300"],
        [class~="bg-slate-400"],
        [class~="bg-slate-500"],
        [class~="bg-slate-600"],
        [class~="bg-slate-700"],
        [class~="bg-slate-800"],
        [class~="bg-slate-900"],
        [class~="bg-gray-50"],
        [class~="bg-gray-100"],
        [class~="bg-gray-500"],
        [class~="bg-gray-600"],
        [class~="bg-white"]
    ) {
        border: 1px solid var(--border) !important;
        border-radius: 999px !important;
        background: var(--surface) !important;
        color: var(--brand-forest) !important;
        box-shadow: none;
        text-decoration: none;
    }

    .app-main :is(a, button, input[type="submit"], input[type="button"]):is(
        [class~="bg-slate-50"],
        [class~="bg-slate-100"],
        [class~="bg-slate-200"],
        [class~="bg-slate-300"],
        [class~="bg-slate-400"],
        [class~="bg-slate-500"],
        [class~="bg-slate-600"],
        [class~="bg-slate-700"],
        [class~="bg-slate-800"],
        [class~="bg-slate-900"],
        [class~="bg-gray-50"],
        [class~="bg-gray-100"],
        [class~="bg-gray-500"],
        [class~="bg-gray-600"],
        [class~="bg-white"]
    ):is(:hover, :focus-visible) {
        border-color: var(--brand-emerald) !important;
        background: var(--brand-mint) !important;
        color: var(--brand-forest) !important;
    }

    .app-main :is(a, button, input[type="submit"], input[type="button"]):is(
        [class~="bg-amber-50"],
        [class~="bg-amber-100"],
        [class~="bg-amber-200"],
        [class~="bg-amber-500"],
        [class~="bg-amber-600"],
        [class~="bg-yellow-50"],
        [class~="bg-yellow-100"],
        [class~="bg-yellow-500"],
        [class~="bg-yellow-600"],
        [class~="bg-yellow-700"],
        [class~="bg-orange-600"],
        [class~="bg-orange-700"]
    ) {
        border: 1px solid #eadbb9 !important;
        border-radius: 999px !important;
        background: #fbf5e8 !important;
        color: #76571e !important;
        box-shadow: none;
        text-decoration: none;
    }

    .app-main :is(a, button, input[type="submit"], input[type="button"]):is(
        [class~="bg-amber-50"],
        [class~="bg-amber-100"],
        [class~="bg-amber-200"],
        [class~="bg-amber-500"],
        [class~="bg-amber-600"],
        [class~="bg-yellow-50"],
        [class~="bg-yellow-100"],
        [class~="bg-yellow-500"],
        [class~="bg-yellow-600"],
        [class~="bg-yellow-700"],
        [class~="bg-orange-600"],
        [class~="bg-orange-700"]
    ):is(:hover, :focus-visible) {
        border-color: #ddc58f !important;
        background: #f3e8cd !important;
        color: #674915 !important;
    }

    .app-main :is(a, button, input[type="submit"], input[type="button"]):is(
        [class~="bg-red-500"],
        [class~="bg-red-600"],
        [class~="bg-red-700"],
        [class~="bg-rose-500"],
        [class~="bg-rose-600"],
        [class~="bg-rose-700"]
    ) {
        border: 1px solid #a8424c !important;
        border-radius: 999px !important;
        background: #b94e58 !important;
        color: #fff !important;
        box-shadow: 0 6px 14px rgba(146, 54, 64, 0.14);
        text-decoration: none;
    }

    .app-main :is(a, button, input[type="submit"], input[type="button"]):is(
        [class~="bg-red-500"],
        [class~="bg-red-600"],
        [class~="bg-red-700"],
        [class~="bg-rose-500"],
        [class~="bg-rose-600"],
        [class~="bg-rose-700"]
    ):is(:hover, :focus-visible) {
        border-color: #913944 !important;
        background: #a8424c !important;
        box-shadow: 0 8px 18px rgba(146, 54, 64, 0.2);
    }

    .app-main :is(a, button, input[type="submit"], input[type="button"]):is(
        [class~="bg-red-50"],
        [class~="bg-red-100"],
        [class~="bg-red-200"]
    ) {
        border: 1px solid #f1d2d3 !important;
        border-radius: 999px !important;
        background: #fff3f2 !important;
        color: #b34852 !important;
        box-shadow: none;
        text-decoration: none;
    }

    .app-main :is(a, button, input[type="submit"], input[type="button"]):is(
        [class~="bg-red-50"],
        [class~="bg-red-100"],
        [class~="bg-red-200"]
    ):is(:hover, :focus-visible) {
        border-color: #e8b9bc !important;
        background: #fce8e7 !important;
    }

    html[data-theme="dark"] .app-main :is(a, button, input[type="submit"], input[type="button"]):is(
        [class~="bg-amber-50"],
        [class~="bg-amber-100"],
        [class~="bg-amber-200"],
        [class~="bg-amber-500"],
        [class~="bg-amber-600"],
        [class~="bg-yellow-50"],
        [class~="bg-yellow-100"],
        [class~="bg-yellow-500"],
        [class~="bg-yellow-600"],
        [class~="bg-yellow-700"],
        [class~="bg-orange-600"],
        [class~="bg-orange-700"]
    ) {
        border-color: #66532f !important;
        background: #3a3020 !important;
        color: #f0c77b !important;
    }

    html[data-theme="dark"] .app-main :is(a, button, input[type="submit"], input[type="button"]):is(
        [class~="bg-red-50"],
        [class~="bg-red-100"],
        [class~="bg-red-200"]
    ) {
        border-color: #633d42 !important;
        background: #382629 !important;
        color: #f2a4aa !important;
    }

    @media print {
        .app-header,
        .app-footer,
        .inventory-page-actions,
        .inventory-toolbar,
        #inventory-filter-status {
            display: none !important;
        }

        .app-main {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .app-main .bg-white[class*="rounded-"][class*="border"] {
            box-shadow: none;
        }
    }
</style>
