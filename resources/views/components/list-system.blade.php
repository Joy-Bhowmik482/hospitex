<style>
    .hospitex-type {
        --list-ink: #172b25;
        --list-muted: #687872;
        --list-line: #e3ebe7;
        --list-soft-line: #edf2ef;
        --list-surface: #fff;
        --list-canvas: #f7faf8;
        --list-accent: #197c6b;
        --list-accent-strong: #125d51;
        --list-mint: #eef7f3;
        --list-shadow: 0 12px 32px rgb(21 55 44 / 6%), 0 2px 6px rgb(21 55 44 / 3%);
    }

    .hospitex-type .app-main .listing-page {
        display: grid;
        gap: 1.25rem;
        width: min(100%, 1440px);
        margin-inline: auto;
    }

    .hospitex-type .app-main .listing-page-header {
        padding: 1.25rem 1.5rem 1.4rem;
        border: 1px solid var(--list-line);
        border-radius: 1.125rem;
        background:
            radial-gradient(ellipse at 92% 10%, rgb(212 238 228 / 55%), transparent 18rem),
            linear-gradient(110deg, var(--list-surface) 0%, #fbfdfc 100%);
        box-shadow: var(--list-shadow);
    }

    .hospitex-type .app-main .listing-breadcrumbs {
        margin-bottom: 1.15rem;
    }

    .hospitex-type .app-main .listing-breadcrumbs ol {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        margin: 0;
        padding: 0;
        color: #8a9993;
        font-size: 0.75rem;
        list-style: none;
    }

    .hospitex-type .app-main .listing-breadcrumbs a {
        color: #63756e;
        text-decoration: none;
    }

    .hospitex-type .app-main .listing-breadcrumbs a:hover {
        color: var(--list-accent);
    }

    .hospitex-type .app-main .listing-breadcrumbs [aria-current="page"] {
        color: var(--list-ink);
        font-weight: 600;
    }

    .hospitex-type .app-main .listing-page-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.5rem;
    }

    .hospitex-type .app-main .listing-page-copy {
        min-width: 0;
    }

    .hospitex-type .app-main .listing-page-eyebrow,
    .hospitex-type .app-main .listing-section-kicker {
        display: block;
        margin-bottom: 0.35rem;
        color: var(--list-accent);
        font-size: 0.6875rem;
        font-weight: 700;
        letter-spacing: 0.11em;
        line-height: 1.4;
        text-transform: uppercase;
    }

    .hospitex-type .app-main .listing-page-heading h1 {
        margin: 0;
        color: var(--list-ink);
        font-size: clamp(1.5rem, 2.4vw, 1.85rem);
        font-weight: 700;
        letter-spacing: -0.035em;
        line-height: 1.2;
    }

    .hospitex-type .app-main .listing-page-heading p {
        max-width: 42rem;
        margin: 0.45rem 0 0;
        color: var(--list-muted);
        font-size: 0.875rem;
        line-height: 1.55;
    }

    .hospitex-type .app-main .listing-page-actions {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 0.75rem;
    }

    .hospitex-type .app-main .listing-header-total {
        display: grid;
        min-width: 6rem;
        justify-items: center;
        padding: 0.5rem 0.8rem;
        border: 1px solid #dfece6;
        border-radius: 0.75rem;
        background: rgb(255 255 255 / 78%);
    }

    .hospitex-type .app-main .listing-header-total strong {
        color: var(--list-ink);
        font-size: 1.125rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .hospitex-type .app-main .listing-header-total span {
        color: var(--list-muted);
        font-size: 0.6875rem;
        line-height: 1.3;
    }

    .hospitex-type .app-main .listing-primary-action,
    .hospitex-type .app-main .listing-secondary-action {
        display: inline-flex;
        min-height: 2.65rem;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.65rem 1rem;
        border: 1px solid transparent;
        border-radius: 0.75rem;
        font-size: 0.8125rem;
        font-weight: 650;
        line-height: 1.2;
        text-decoration: none;
        transition: background-color 150ms ease, border-color 150ms ease, box-shadow 150ms ease, transform 150ms ease;
    }

    .hospitex-type .app-main .listing-primary-action {
        border-color: #176f60;
        background: linear-gradient(180deg, #218a76 0%, #197565 100%);
        color: #fff;
        box-shadow: 0 5px 12px rgb(25 124 107 / 18%), inset 0 1px rgb(255 255 255 / 18%);
    }

    .hospitex-type .app-main .listing-primary-action:hover {
        border-color: #125d51;
        background: #125d51;
        box-shadow: 0 7px 16px rgb(18 93 81 / 20%);
        transform: translateY(-1px);
    }

    .hospitex-type .app-main .listing-primary-action svg {
        width: 1rem;
        height: 1rem;
    }

    .hospitex-type .app-main .listing-secondary-action {
        border-color: var(--list-line);
        background: var(--list-surface);
        color: var(--list-ink);
    }

    .hospitex-type .app-main .listing-secondary-action:hover {
        border-color: #b8d5ca;
        background: var(--list-mint);
    }

    .hospitex-type .app-main .listing-metrics {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.9rem;
    }

    .hospitex-type .app-main .listing-metric-card {
        position: relative;
        display: grid;
        min-height: 7.3rem;
        grid-template-columns: auto 1fr;
        grid-template-rows: auto auto auto;
        align-content: center;
        column-gap: 0.9rem;
        padding: 1rem 1.15rem;
        overflow: hidden;
        border: 1px solid var(--list-line);
        border-radius: 0.95rem;
        background: var(--list-surface);
        box-shadow: 0 5px 18px rgb(21 55 44 / 4%);
    }

    .hospitex-type .app-main .listing-metric-card::after {
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 3px;
        background: #6b9f8c;
        content: "";
    }

    .hospitex-type .app-main .listing-metric-card--active::after {
        background: #2f9b72;
    }

    .hospitex-type .app-main .listing-metric-card--inactive::after {
        background: #a7b3ae;
    }

    .hospitex-type .app-main .listing-metric-icon {
        display: grid;
        width: 2.35rem;
        height: 2.35rem;
        grid-row: 1 / span 3;
        align-self: center;
        place-items: center;
        border: 1px solid #deece5;
        border-radius: 0.75rem;
        background: #f0f7f3;
        color: #267865;
    }

    .hospitex-type .app-main .listing-metric-icon svg {
        width: 1.1rem;
        height: 1.1rem;
    }

    .hospitex-type .app-main .listing-metric-label {
        color: var(--list-muted);
        font-size: 0.75rem;
        font-weight: 600;
    }

    .hospitex-type .app-main .listing-metric-card strong {
        color: var(--list-ink);
        font-size: 1.35rem;
        font-weight: 700;
        letter-spacing: -0.03em;
        line-height: 1.2;
    }

    .hospitex-type .app-main .listing-metric-note {
        color: #85938d;
        font-size: 0.6875rem;
    }

    .hospitex-type .app-main .listing-results-card {
        overflow: hidden;
        border: 1px solid var(--list-line);
        border-radius: 1rem;
        background: var(--list-surface);
        box-shadow: var(--list-shadow);
    }

    .hospitex-type .app-main .listing-results-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.2rem 1.35rem 1rem;
    }

    .hospitex-type .app-main .listing-results-header h2 {
        margin: 0;
        color: var(--list-ink);
        font-size: 1.125rem;
        font-weight: 650;
        letter-spacing: -0.015em;
        line-height: 1.3;
    }

    .hospitex-type .app-main .listing-results-header p {
        margin: 0.3rem 0 0;
        color: var(--list-muted);
        font-size: 0.8125rem;
    }

    .hospitex-type .app-main .listing-results-header .listing-section-kicker {
        margin-bottom: 0.3rem;
    }

    .hospitex-type .app-main .listing-results-count {
        flex: 0 0 auto;
        padding: 0.35rem 0.65rem;
        border: 1px solid var(--list-line);
        border-radius: 999px;
        background: var(--list-canvas);
        color: var(--list-muted);
        font-size: 0.75rem;
        font-weight: 600;
    }

    .hospitex-type .app-main .listing-toolbar {
        display: flex;
        align-items: flex-end;
        gap: 0.65rem;
        flex-wrap: wrap;
        margin: 0 1.35rem 0.9rem;
        padding: 0.85rem;
        border: 1px solid var(--list-soft-line);
        border-radius: 0.85rem;
        background: #f8fbf9;
    }

    .hospitex-type .app-main .listing-toolbar--embedded {
        flex: 0 1 38rem;
        margin: 0;
        padding: 0;
        border: 0;
        background: transparent;
    }

    .hospitex-type .app-main .listing-search-field {
        position: relative;
        display: flex;
        min-width: min(100%, 16rem);
        min-height: 2.55rem;
        flex: 1 1 16rem;
        align-items: center;
        gap: 0.55rem;
        padding: 0 0.75rem;
        border: 1px solid #dfe8e3;
        border-radius: 0.7rem;
        background: var(--list-surface);
        color: #809089;
        transition: border-color 150ms ease, box-shadow 150ms ease;
    }

    .hospitex-type .app-main .listing-search-field:focus-within {
        border-color: #6eb29d;
        box-shadow: 0 0 0 3px rgb(25 124 107 / 10%);
    }

    .hospitex-type .app-main .listing-search-field svg {
        width: 1.05rem;
        height: 1.05rem;
        flex: 0 0 auto;
    }

    .hospitex-type .app-main .listing-search-field input {
        width: 100%;
        min-width: 0;
        padding: 0;
        border: 0;
        outline: 0;
        background: transparent;
        color: var(--list-ink);
        font: inherit;
        box-shadow: none;
    }

    .hospitex-type .app-main .listing-search-field input::placeholder {
        color: #9aa8a2;
    }

    .hospitex-type .app-main .listing-filter-control {
        display: grid;
        min-width: 8.5rem;
        gap: 0.25rem;
        color: var(--list-muted);
        font-size: 0.6875rem;
        font-weight: 600;
    }

    .hospitex-type .app-main .listing-filter-control :is(input, select),
    .hospitex-type .app-main .listing-sort-direction select {
        min-height: 2.55rem;
        padding: 0.4rem 2rem 0.4rem 0.65rem;
        border: 1px solid #dfe8e3;
        border-radius: 0.7rem;
        background-color: var(--list-surface);
        color: var(--list-ink);
        font: inherit;
        font-size: 0.8rem;
    }

    .hospitex-type .app-main .listing-sort-direction {
        display: flex;
        align-items: flex-end;
    }

    .hospitex-type .app-main .listing-filter-submit {
        min-height: 2.55rem;
        padding: 0.5rem 0.9rem;
        border: 1px solid #197c6b;
        border-radius: 0.7rem;
        background: #197c6b;
        color: #fff;
        font: inherit;
        font-size: 0.8rem;
        font-weight: 650;
        cursor: pointer;
        transition: background-color 150ms ease, box-shadow 150ms ease;
    }

    .hospitex-type .app-main .listing-filter-submit:hover {
        background: #125d51;
        box-shadow: 0 3px 8px rgb(18 93 81 / 15%);
    }

    .hospitex-type .app-main .listing-clear-filters,
    .hospitex-type .app-main .listing-active-filters a {
        padding: 0.55rem 0.35rem;
        color: #287966;
        font-size: 0.78rem;
        font-weight: 600;
        text-decoration: none;
    }

    .hospitex-type .app-main .listing-clear-filters:hover,
    .hospitex-type .app-main .listing-active-filters a:hover {
        color: #125d51;
        text-decoration: underline;
    }

    .hospitex-type .app-main .listing-active-filters {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin: 0 1.35rem 0.9rem;
        color: var(--list-muted);
        font-size: 0.75rem;
    }

    .hospitex-type .app-main .listing-filter-chip {
        padding: 0.28rem 0.55rem;
        border: 1px solid #d8e9e1;
        border-radius: 999px;
        background: #f0f8f4;
        color: #296e5c;
        font-weight: 600;
    }

    .hospitex-type .app-main .listing-empty-state {
        display: grid;
        justify-items: center;
        padding: 3rem 1.5rem;
        border-top: 1px solid var(--list-soft-line);
        text-align: center;
    }

    .hospitex-type .app-main .listing-empty-icon {
        display: grid;
        width: 3.25rem;
        height: 3.25rem;
        margin-bottom: 0.9rem;
        place-items: center;
        border: 1px solid #dcebe4;
        border-radius: 1rem;
        background: #f1f8f4;
        color: #4a8f7a;
    }

    .hospitex-type .app-main .listing-empty-icon svg {
        width: 1.55rem;
        height: 1.55rem;
    }

    .hospitex-type .app-main .listing-empty-state h3 {
        margin: 0;
        color: var(--list-ink);
        font-size: 1rem;
        font-weight: 650;
    }

    .hospitex-type .app-main .listing-empty-state p {
        max-width: 30rem;
        margin: 0.35rem 0 1rem;
        color: var(--list-muted);
        font-size: 0.8125rem;
    }

    .hospitex-type .app-main .listing-table-viewport,
    .hospitex-type .app-main :is(div, section):has(> table:not([role="presentation"]):not(:has(input:not([type="hidden"])))) {
        overflow-x: auto;
        border: 0;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
        scrollbar-color: #b7c9c3 #f2f6f4;
        scrollbar-width: thin;
    }

    .hospitex-type .app-main :is(div, section):not(.listing-results-card):not(.listing-table-viewport):has(> div > table:not([role="presentation"]):not(:has(input:not([type="hidden"])))) {
        overflow: hidden;
        border: 1px solid var(--list-line);
        border-radius: 1rem;
        background: var(--list-surface);
        box-shadow: var(--list-shadow);
    }

    .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) {
        width: 100%;
        min-width: 42rem;
        border-collapse: separate;
        border-spacing: 0;
        background: var(--list-surface);
        color: var(--list-ink);
        text-align: left;
    }

    .hospitex-type .app-main table.listing-table {
        min-width: 48rem;
    }

    .hospitex-type .app-main table.listing-table--users {
        min-width: 66rem;
        table-layout: fixed;
    }

    .hospitex-type .app-main table.listing-table--users th:nth-child(1),
    .hospitex-type .app-main table.listing-table--users td:nth-child(1) {
        width: 24%;
    }

    .hospitex-type .app-main table.listing-table--users th:nth-child(2),
    .hospitex-type .app-main table.listing-table--users td:nth-child(2) {
        width: 22%;
    }

    .hospitex-type .app-main table.listing-table--users th:nth-child(3),
    .hospitex-type .app-main table.listing-table--users td:nth-child(3) {
        width: 17%;
    }

    .hospitex-type .app-main table.listing-table--users th:nth-child(4),
    .hospitex-type .app-main table.listing-table--users td:nth-child(4) {
        width: 12%;
    }

    .hospitex-type .app-main table.listing-table--users th:nth-child(5),
    .hospitex-type .app-main table.listing-table--users td:nth-child(5) {
        width: 12%;
    }

    .hospitex-type .app-main table.listing-table--users th:nth-child(6),
    .hospitex-type .app-main table.listing-table--users td:nth-child(6) {
        width: 13%;
    }

    .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) thead {
        background: #f3f7f5;
    }

    .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) thead th {
        position: sticky;
        top: 0;
        padding: 0.8rem 1rem;
        border-top: 1px solid #e8efeb;
        border-bottom: 1px solid #dfe8e3;
        background: #f3f7f5;
        color: #5a6d65;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.075em;
        line-height: 1.35;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) thead th:first-child {
        padding-left: 1.2rem;
    }

    .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) tbody tr {
        background: var(--list-surface);
        transition: background-color 150ms ease;
    }

    .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) tbody tr:nth-child(even) {
        background: #fbfcfb;
    }

    .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) tbody tr:hover {
        background: #f2f8f5;
    }

    .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) tbody td {
        padding: 0.78rem 1rem;
        border-bottom: 1px solid var(--list-soft-line);
        color: inherit;
        font-size: 0.8125rem;
        line-height: 1.45;
        vertical-align: middle;
    }

    .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) tbody td:first-child {
        padding-left: 1.2rem;
    }

    .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) tbody tr:hover td:first-child {
        box-shadow: inset 3px 0 #5eaa91;
    }

    .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) tbody tr:last-child td {
        border-bottom: 0;
    }

    .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) td[colspan] {
        padding: 2.25rem 1rem;
        color: var(--list-muted);
        text-align: center;
    }

    .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) td[colspan]::before {
        display: block;
        width: 2.5rem;
        height: 2.5rem;
        margin: 0 auto 0.7rem;
        border: 1px solid #dbe8e3;
        border-radius: 0.8rem;
        background-color: #f3f8f6;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%237b9289' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M4 5h16v14H4z'/%3E%3Cpath d='M8 9h8M8 13h5'/%3E%3C/svg%3E");
        background-position: center;
        background-repeat: no-repeat;
        background-size: 1.25rem;
        content: "";
    }

    .hospitex-type .app-main table td > span[class*="rounded-full"],
    .hospitex-type .app-main .listing-status-badge {
        display: inline-flex;
        min-height: 1.5rem;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        padding: 0.22rem 0.65rem;
        border: 1px solid rgb(100 116 139 / 12%);
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 650;
        line-height: 1.2;
        white-space: nowrap;
    }

    .hospitex-type .app-main .listing-status-badge > span {
        width: 0.38rem;
        height: 0.38rem;
        border-radius: 50%;
        background: currentColor;
        opacity: 0.75;
    }

    .hospitex-type .app-main .listing-status-badge--active {
        border-color: #d3eadc;
        background: #eff8f2;
        color: #28714b;
    }

    .hospitex-type .app-main .listing-status-badge--inactive {
        border-color: #e1e6e3;
        background: #f3f5f4;
        color: #67736e;
    }

    .hospitex-type .app-main .listing-person {
        display: flex;
        min-width: 11rem;
        align-items: center;
        gap: 0.7rem;
    }

    .hospitex-type .app-main .listing-avatar {
        display: grid;
        width: 2.45rem;
        height: 2.45rem;
        flex: 0 0 auto;
        place-items: center;
        border: 1px solid #d9eae2;
        border-radius: 50%;
        background: linear-gradient(145deg, #eaf5ef 0%, #d7ece2 100%);
        color: #246951;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .hospitex-type .app-main .listing-person-copy {
        display: grid;
        min-width: 0;
        gap: 0.18rem;
    }

    .hospitex-type .app-main .listing-person-copy strong {
        overflow: hidden;
        color: var(--list-ink);
        font-size: 0.82rem;
        font-weight: 650;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .hospitex-type .app-main .listing-person-copy small,
    .hospitex-type .app-main .listing-login-time small {
        color: #84928c;
        font-size: 0.7rem;
        font-weight: 400;
    }

    .hospitex-type .app-main .listing-email {
        color: #3d6c5d;
        text-decoration: none;
    }

    .hospitex-type .app-main .listing-email:hover {
        color: #125d51;
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .hospitex-type .app-main .listing-login-time {
        display: grid;
        gap: 0.16rem;
        white-space: nowrap;
    }

    .hospitex-type .app-main .listing-login-time strong {
        color: #33463e;
        font-size: 0.78rem;
        font-weight: 600;
    }

    .hospitex-type .app-main .listing-never-login {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        color: #85928c;
        font-size: 0.75rem;
        font-style: italic;
        white-space: nowrap;
    }

    .hospitex-type .app-main .listing-never-login > span {
        width: 0.4rem;
        height: 0.4rem;
        border-radius: 50%;
        background: #b4c0bb;
    }

    .hospitex-type .app-main .listing-role-chips {
        display: flex;
        align-items: center;
        gap: 0.3rem;
        flex-wrap: wrap;
    }

    .hospitex-type .app-main .listing-role-chip {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.55rem;
        border: 1px solid #e0e9e5;
        border-radius: 0.45rem;
        background: #f5f8f6;
        color: #52635b;
        font-size: 0.69rem;
        font-weight: 600;
        line-height: 1.2;
        white-space: nowrap;
    }

    .hospitex-type .app-main .listing-role-empty {
        color: #9aa59f;
        font-size: 0.72rem;
    }

    .hospitex-type .app-main .listing-action-heading,
    .hospitex-type .app-main .listing-action-cell {
        width: 13%;
        text-align: center;
        white-space: nowrap;
    }

    .hospitex-type .app-main table td:has(.app-record-action) {
        white-space: nowrap;
    }

    .hospitex-type .app-main .listing-table--users .user-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.25rem;
        flex-wrap: nowrap;
    }

    .hospitex-type .app-main .listing-table--users .user-actions > form {
        display: inline-flex;
        flex: 0 0 auto;
        margin: 0;
    }

    .hospitex-type .app-main .listing-table--users .user-actions > :is(a, form) {
        flex: 0 0 auto;
    }

    .hospitex-type .app-main table .app-record-action,
    .hospitex-type .app-main table .user-action {
        border: 1px solid #e1e9e5 !important;
        border-radius: 0.65rem !important;
        background-color: #f8faf9 !important;
        box-shadow: 0 1px 2px rgb(15 23 42 / 4%) !important;
    }

    .hospitex-type .app-main table .app-record-action--view {
        border-color: #d6e5f2 !important;
        background-color: #f0f6fc !important;
    }

    .hospitex-type .app-main table .app-record-action--edit {
        border-color: #eee0c4 !important;
        background-color: #fff8e9 !important;
    }

    .hospitex-type .app-main table .app-record-action--delete {
        border-color: #efd9d8 !important;
        background-color: #fff5f4 !important;
    }

    .hospitex-type .app-main table .app-record-action--view:hover,
    .hospitex-type .app-main table .app-record-action--view:focus-visible {
        background-color: #e5f0fa !important;
        box-shadow: 0 2px 7px rgb(37 99 235 / 10%) !important;
        transform: translateY(-1px) !important;
    }

    .hospitex-type .app-main table .app-record-action--edit:hover,
    .hospitex-type .app-main table .app-record-action--edit:focus-visible {
        background-color: #fff1d2 !important;
        box-shadow: 0 2px 7px rgb(180 83 9 / 10%) !important;
        transform: translateY(-1px) !important;
    }

    .hospitex-type .app-main table .app-record-action--delete:hover,
    .hospitex-type .app-main table .app-record-action--delete:focus-visible {
        background-color: #fee9e7 !important;
        box-shadow: 0 2px 7px rgb(185 28 28 / 10%) !important;
        transform: translateY(-1px) !important;
    }

    .hospitex-type .app-main .listing-pagination {
        gap: 1rem;
        padding: 0.9rem 1.25rem;
        border-top: 1px solid var(--list-soft-line);
        border-radius: 0;
        background: var(--list-surface);
    }

    .hospitex-type .app-main .listing-pagination-controls {
        gap: 0.9rem;
    }

    .hospitex-type .app-main .listing-pagination-info {
        color: var(--list-muted);
        font-size: 0.78rem;
    }

    .hospitex-type .app-main .listing-page-link {
        min-width: 2.3rem;
        min-height: 2.3rem;
        border-color: var(--list-line);
        border-radius: 0.65rem;
        background: var(--list-surface);
        color: var(--list-ink);
        font-size: 0.78rem;
    }

    .hospitex-type .app-main .listing-page-link.is-current {
        border-color: var(--list-accent);
        background: var(--list-accent);
        color: #fff;
        box-shadow: 0 2px 6px rgb(25 124 107 / 20%);
    }

    .hospitex-type .app-main .listing-per-page-select {
        min-height: 2.3rem;
        border-color: var(--list-line);
        border-radius: 0.65rem;
        background: var(--list-surface);
        color: var(--list-ink);
    }

    .hospitex-type .app-main .listing-page-link:focus-visible,
    .hospitex-type .app-main .listing-per-page-select:focus-visible,
    .hospitex-type .app-main .listing-primary-action:focus-visible,
    .hospitex-type .app-main .listing-filter-submit:focus-visible {
        outline: 2px solid #197c6b;
        outline-offset: 2px;
    }

    html[data-theme="dark"] .hospitex-type {
        --list-ink: #e1ebe6;
        --list-muted: #a5b4ad;
        --list-line: #33443d;
        --list-soft-line: #2c3b35;
        --list-surface: #18251f;
        --list-canvas: #202f29;
        --list-mint: #233a30;
        --list-shadow: 0 12px 32px rgb(0 0 0 / 18%), 0 2px 6px rgb(0 0 0 / 10%);
    }

    html[data-theme="dark"] .hospitex-type .app-main .listing-page-header {
        background:
            radial-gradient(ellipse at 92% 10%, rgb(40 89 71 / 28%), transparent 18rem),
            linear-gradient(110deg, var(--list-surface) 0%, #1c2a24 100%);
    }

    html[data-theme="dark"] .hospitex-type .app-main .listing-header-total,
    html[data-theme="dark"] .hospitex-type .app-main .listing-results-count,
    html[data-theme="dark"] .hospitex-type .app-main .listing-role-chip {
        border-color: var(--list-line);
        background: var(--list-canvas);
        color: var(--list-ink);
    }

    html[data-theme="dark"] .hospitex-type .app-main .listing-toolbar {
        border-color: var(--list-line);
        background: #1d2b25;
    }

    html[data-theme="dark"] .hospitex-type .app-main .listing-search-field,
    html[data-theme="dark"] .hospitex-type .app-main .listing-filter-control :is(input, select),
    html[data-theme="dark"] .hospitex-type .app-main .listing-sort-direction select {
        border-color: #40524a;
        background-color: var(--list-surface);
        color: var(--list-ink);
    }

    html[data-theme="dark"] .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) thead,
    html[data-theme="dark"] .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) thead th {
        border-color: #34453e;
        background: #24352e;
        color: #bac9c2;
    }

    html[data-theme="dark"] .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) tbody tr,
    html[data-theme="dark"] .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) tbody tr:nth-child(even) {
        background: var(--list-surface);
    }

    html[data-theme="dark"] .hospitex-type .app-main table:not([role="presentation"]):not(:has(input:not([type="hidden"]))) tbody tr:hover {
        background: #22372e;
    }

    html[data-theme="dark"] .hospitex-type .app-main .listing-person-copy strong,
    html[data-theme="dark"] .hospitex-type .app-main .listing-login-time strong {
        color: var(--list-ink);
    }

    html[data-theme="dark"] .hospitex-type .app-main .listing-avatar,
    html[data-theme="dark"] .hospitex-type .app-main .listing-metric-icon,
    html[data-theme="dark"] .hospitex-type .app-main .listing-empty-icon {
        border-color: #3b5749;
        background: #233a30;
        color: #9ed1b7;
    }

    html[data-theme="dark"] .hospitex-type .app-main .listing-status-badge--active {
        border-color: #315d46;
        background: #203d2d;
        color: #9bd6ae;
    }

    html[data-theme="dark"] .hospitex-type .app-main .listing-status-badge--inactive {
        border-color: #45524b;
        background: #2b3530;
        color: #b3beb8;
    }

    html[data-theme="dark"] .hospitex-type .app-main .listing-filter-chip {
        border-color: #3a604d;
        background: #243b30;
        color: #b1ddc2;
    }

    html[data-theme="dark"] .hospitex-type .app-main .listing-page-link,
    html[data-theme="dark"] .hospitex-type .app-main .listing-per-page-select {
        border-color: #3a4b43;
        background: #202f29;
        color: var(--list-ink);
    }

    html[data-theme="dark"] .hospitex-type .app-main .listing-page-link.is-current {
        border-color: var(--list-accent);
        background: var(--list-accent);
        color: #fff;
    }

    @media (max-width: 760px) {
        .hospitex-type .app-main .listing-page-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 1rem;
        }

        .hospitex-type .app-main .listing-page-actions {
            width: 100%;
            flex-wrap: wrap;
            justify-content: flex-start;
        }

        .hospitex-type .app-main .listing-toolbar {
            align-items: stretch;
        }

        .hospitex-type .app-main .listing-search-field {
            flex-basis: 100%;
        }
    }

    @media (max-width: 560px) {
        .hospitex-type .app-main .listing-page-header {
            padding: 1rem;
            border-radius: 0.9rem;
        }

        .hospitex-type .app-main .listing-breadcrumbs {
            margin-bottom: 0.85rem;
        }

        .hospitex-type .app-main .listing-metrics {
            gap: 0.5rem;
        }

        .hospitex-type .app-main .listing-metric-card {
            min-height: 6.25rem;
            grid-template-columns: 1fr;
            padding: 0.75rem;
            gap: 0.15rem;
        }

        .hospitex-type .app-main .listing-metric-icon {
            display: none;
        }

        .hospitex-type .app-main .listing-metric-label {
            font-size: 0.67rem;
        }

        .hospitex-type .app-main .listing-metric-card strong {
            font-size: 1.15rem;
        }

        .hospitex-type .app-main .listing-metric-note {
            font-size: 0.62rem;
        }

        .hospitex-type .app-main .listing-results-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 1rem;
        }

        .hospitex-type .app-main .listing-toolbar,
        .hospitex-type .app-main .listing-active-filters {
            margin-right: 1rem;
            margin-left: 1rem;
        }

        .hospitex-type .app-main .listing-filter-control {
            min-width: calc(50% - 0.4rem);
            flex: 1 1 calc(50% - 0.4rem);
        }

        .hospitex-type .app-main .listing-sort-direction {
            flex: 1 1 auto;
        }

        .hospitex-type .app-main .listing-filter-submit {
            flex: 1 0 auto;
        }

        .hospitex-type .app-main .listing-pagination {
            align-items: stretch;
            padding: 0.85rem 1rem;
        }

        .hospitex-type .app-main .listing-pagination-controls {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
