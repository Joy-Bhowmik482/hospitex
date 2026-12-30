<style>
    .app-icon-only {
        position: relative;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 0 !important;
        width: 2.5rem !important;
        height: 2.5rem !important;
        min-width: 2.5rem;
        min-height: 2.5rem;
        padding: 0 !important;
        line-height: 1;
        text-align: center;
    }

    .app-action-icon {
        display: block;
        width: 1.125rem;
        height: 1.125rem;
        flex: 0 0 auto;
        transition: transform 140ms ease;
    }

    .app-icon-only:hover .app-action-icon,
    .app-icon-only:focus-visible .app-action-icon {
        transform: scale(1.08);
    }

    .app-record-action {
        flex: 0 0 auto !important;
        width: 2.25rem !important;
        height: 2.25rem !important;
        min-width: 2.25rem !important;
        min-height: 2.25rem !important;
        margin-inline: 0.125rem;
        border: 0 !important;
        border-radius: 0.5rem !important;
        background: transparent !important;
        box-shadow: none !important;
        transform: none !important;
        transition: color 160ms ease, background-color 160ms ease, transform 160ms ease;
    }

    .app-record-action--view {
        color: #2563eb !important;
    }

    .app-record-action--view:hover,
    .app-record-action--view:focus-visible {
        color: #1d4ed8 !important;
        background: #eff6ff !important;
    }

    .app-record-action--edit {
        color: #b45309 !important;
    }

    .app-record-action--edit:hover,
    .app-record-action--edit:focus-visible {
        color: #92400e !important;
        background: #fffbeb !important;
    }

    .app-record-action--delete {
        color: #dc2626 !important;
    }

    .app-record-action--delete:hover,
    .app-record-action--delete:focus-visible {
        color: #b91c1c !important;
        background: #fef2f2 !important;
    }

    .app-record-action:focus-visible {
        outline: 2px solid currentColor;
        outline-offset: 2px;
    }

    .app-record-action-form {
        display: inline-flex !important;
        flex: 0 0 auto !important;
        align-items: center;
        margin: 0;
    }

    .app-action-tooltip {
        position: fixed;
        z-index: 10000;
        padding: 0.35rem 0.55rem;
        border-radius: 0.375rem;
        background: #17212f;
        color: #fff;
        box-shadow: 0 4px 12px rgb(15 23 42 / 18%);
        font: 500 0.75rem/1.1 Inter, ui-sans-serif, system-ui, sans-serif;
        pointer-events: none;
        opacity: 0;
        transform: translate(-50%, -0.25rem);
        transition: opacity 150ms ease, transform 150ms ease;
        white-space: nowrap;
    }

    .app-action-tooltip.is-visible {
        opacity: 1;
        transform: translate(-50%, 0);
    }

    .app-action-tooltip[data-placement="above"]::after,
    .app-action-tooltip[data-placement="below"]::after {
        position: absolute;
        left: 50%;
        width: 0;
        height: 0;
        border: 4px solid transparent;
        content: "";
        transform: translateX(-50%);
    }

    .app-action-tooltip[data-placement="above"]::after {
        top: 100%;
        border-top-color: #17212f;
    }

    .app-action-tooltip[data-placement="below"]::after {
        bottom: 100%;
        border-bottom-color: #17212f;
    }

    .app-delete-dialog {
        width: min(28rem, calc(100vw - 2rem));
        padding: 0;
        border: 1px solid #e2e8f0;
        border-radius: 0.875rem;
        color: #1e293b;
        box-shadow: 0 20px 50px rgb(15 23 42 / 24%);
    }

    .app-delete-dialog::backdrop {
        background: rgb(15 23 42 / 45%);
        backdrop-filter: blur(2px);
    }

    .app-delete-dialog-content {
        padding: 1.5rem;
    }

    .app-delete-dialog-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }

    .app-delete-dialog-actions button {
        min-height: 2.5rem;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font: inherit;
        font-weight: 600;
    }

    .app-delete-dialog-cancel {
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #334155;
    }

    .app-delete-dialog-confirm {
        border: 1px solid #b91c1c;
        background: #b91c1c;
        color: #fff;
    }

    @media (max-width: 640px) {
        .app-record-action {
            width: 2.75rem !important;
            height: 2.75rem !important;
            min-width: 2.75rem !important;
            min-height: 2.75rem !important;
        }
    }

    @media print {
        .app-icon-only.no-print {
            display: none !important;
        }
    }
</style>

<dialog class="app-delete-dialog" data-action-confirm-ui aria-labelledby="app-delete-title" aria-describedby="app-delete-description">
    <div class="app-delete-dialog-content">
        <h2 id="app-delete-title" class="text-lg font-semibold">Delete this record?</h2>
        <p id="app-delete-description" class="mt-2 text-sm text-slate-600">Are you sure you want to delete this record? This action cannot be undone.</p>
        <div class="app-delete-dialog-actions">
            <button type="button" class="app-delete-dialog-cancel" data-delete-cancel>Cancel</button>
            <button type="button" class="app-delete-dialog-confirm" data-delete-confirm>Delete</button>
        </div>
    </div>
</dialog>

<script>
    (function () {
        const actionSelector = 'button, a[href], summary';
        const recordActions = ['view', 'edit', 'delete'];
        const actionIcons = {
            add: '<path d="M12 5v14M5 12h14"/>',
            view: '<path d="M2 12s3.7-7 10-7 10 7 10 7-3.7 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
            hide: '<path d="m3 3 18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.8 10.8 0 0 1 12 5c6.3 0 10 7 10 7a14 14 0 0 1-3.1 3.8M6.2 6.2C3.6 7.8 2 12 2 12s3.7 7 10 7a10.7 10.7 0 0 0 4.1-.8"/>',
            edit: '<path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"/>',
            delete: '<path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/>',
            save: '<path d="M5 3h12l4 4v14H3V3h2Z"/><path d="M7 3v6h10V3M7 21v-8h10v8"/>',
            close: '<path d="m6 6 12 12M18 6 6 18"/>',
            search: '<circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/>',
            filter: '<path d="M4 5h16l-6.5 7.5V19l-3 1v-7.5L4 5Z"/>',
            clear: '<circle cx="12" cy="12" r="9"/><path d="m9 9 6 6m0-6-6 6"/>',
            print: '<path d="M7 8V3h10v5M6 17H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M7 14h10v7H7zM18 11h.01"/>',
            download: '<path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"/>',
            upload: '<path d="M12 16V4m-5 5 5-5 5 5M4 17v4h16v-4"/>',
            calendar: '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>',
            patient: '<circle cx="12" cy="8" r="3.5"/><path d="M4 21a8 8 0 0 1 16 0"/>',
            bed: '<path d="M3 20v-9M3 16h18v4M21 13v7"/><circle cx="7" cy="12" r="2"/><path d="M10 13h8a3 3 0 0 1 3 3"/>',
            laboratory: '<path d="M9 3h6M10 3v6l-5.5 9.2A1.8 1.8 0 0 0 6 21h12a1.8 1.8 0 0 0 1.5-2.8L14 9V3M7.5 15h9"/>',
            billing: '<path d="M5 3h14v18l-3-2-4 2-4-2-3 2zM8 8h8M8 12h8M8 16h4"/>',
            inventory: '<path d="m3 7 9-4 9 4-9 4zM3 7v10l9 4 9-4V7M12 11v10"/>',
            report: '<path d="M4 20V11M10 20V4M16 20v-7M22 20V8M2 20h21"/>',
            settings: '<circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.5.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.5-.9l-1.7.7-1.4-2.4 1.4-1.1a7 7 0 0 1 0-1.8l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.5-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.5.9l1.7-.7 1.4 2.4-1.4 1.1a7 7 0 0 1 0 1.8z"/>',
            menu: '<path d="M4 6h16M4 12h16M4 18h16"/>',
            notifications: '<path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/>',
            messages: '<path d="M7 8h10M7 12h4m1 8-5-5H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2h-3l-5 5Z"/>',
            logout: '<path d="M10 17l5-5-5-5M15 12H3M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>',
            login: '<path d="m14 7-5 5 5 5M9 12h12M12 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h6"/>',
            toggle: '<path d="M8 5H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h3M16 5h3a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-3M8 12h8m-3-3 3 3-3 3"/>',
            previous: '<path d="m15 18-6-6 6-6"/>',
            next: '<path d="m9 18 6-6-6-6"/>',
            star: '<path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z"/>',
            clock: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            refresh: '<path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.5 9A7 7 0 0 1 18 6l2 2M4 16l2 2a7 7 0 0 0 12.5-3"/>',
            info: '<circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/>',
            link: '<path d="M10 13a5 5 0 0 0 7.1 0l2-2A5 5 0 0 0 12 4l-1.1 1.1M14 11a5 5 0 0 0-7.1 0l-2 2A5 5 0 0 0 12 20l1.1-1.1"/>'
        };

        function normalizedText(value) {
            return (value || '').replace(/\s+/g, ' ').trim();
        }

        function inferLabel(element) {
            const hints = [
                element.id,
                typeof element.className === 'string' ? element.className : '',
                element.getAttribute('onclick'),
                element.getAttribute('href'),
                element.closest('form') ? element.closest('form').getAttribute('action') : '',
                element.closest('[data-dropdown]') ? element.closest('[data-dropdown]').className : ''
            ].join(' ').toLowerCase();

            if (/favorite|star/.test(hints)) return 'Toggle favorite';
            if (/parentElement\.remove/.test(hints)) return 'Close';
            if (/notification|attention|alert/.test(hints)) return 'Open notifications';
            if (/message|chat/.test(hints)) return 'Open messages';
            if (/password/.test(hints)) return 'Show password';
            if (/sidebar|menu-toggle/.test(hints)) return 'Toggle navigation';
            if (/toast|dismiss|close/.test(hints)) return 'Close';
            if (/logout|sign-out/.test(hints)) return 'Sign out';
            if (/login|sign-in/.test(hints)) return 'Sign in';
            if (/search/.test(hints)) return 'Search';
            if (/filter/.test(hints)) return 'Apply filters';
            if (/delete|remove/.test(hints)) return 'Delete';
            if (/edit/.test(hints)) return 'Edit';

            return element.tagName === 'A' ? 'Open link' : 'Action';
        }

        function labelFor(element, requestedLabel) {
            const supplied = normalizedText(requestedLabel)
                || normalizedText(element.getAttribute('aria-label'))
                || normalizedText(element.getAttribute('title'))
                || normalizedText(element.dataset.tooltip);

            if (supplied) {
                return supplied;
            }

            const text = normalizedText(element.innerText || element.textContent)
                .replace(/^[^\p{L}\p{N}]+/u, '')
                .trim();

            return text && !/^\d+$/.test(text) && !/^(?:x|×|✓|✔|✕|\+|-)$/i.test(text)
                ? text
                : inferLabel(element);
        }

        function recordActionFor(element, label) {
            const requested = (element.dataset.actionType || '').toLowerCase();
            if (recordActions.includes(requested)) {
                return requested;
            }

            const hints = [
                label,
                element.innerText || element.textContent || '',
                element.getAttribute('aria-label') || '',
                element.getAttribute('title') || '',
                element.getAttribute('href') || '',
                element.getAttribute('class') || '',
                element.closest('form') ? element.closest('form').getAttribute('action') || '' : ''
            ].join(' ').toLowerCase();

            if (/\b(delete|remove)\b/.test(hints)) return 'delete';
            if (/\b(edit|modify)\b/.test(hints)) return 'edit';
            if (/\b(view|show|details)\b/.test(hints)) return 'view';

            return null;
        }

        function iconFor(element, label) {
            const text = label.toLowerCase();
            const hints = [
                text,
                element.getAttribute('href') || '',
                element.getAttribute('onclick') || '',
                typeof element.className === 'string' ? element.className : ''
            ].join(' ').toLowerCase();

            if (/notification|attention|alert/.test(hints)) return 'notifications';
            if (/message|chat/.test(hints)) return 'messages';
            if (/sign out|log ?out/.test(text)) return 'logout';
            if (/sign in|log ?in/.test(text)) return 'login';
            if (/hide password/.test(text)) return 'hide';
            if (/password|show password/.test(text)) return 'view';
            if (/favorite|star/.test(hints)) return 'star';
            if (/account menu|profile menu|profile/.test(text)) return 'patient';
            if (/administration|settings|preferences/.test(text)) return 'settings';
            if (/delete|remove|discard|trash/.test(text)) return 'delete';
            if (/edit|modify/.test(text)) return 'edit';
            if (/clear|reset/.test(text)) return 'clear';
            if (/refresh|reload/.test(text)) return 'refresh';
            if (/filter|apply filters/.test(text)) return 'filter';
            if (/search|find/.test(text)) return 'search';
            if (/print/.test(text)) return 'print';
            if (/export|download/.test(text)) return 'download';
            if (/upload|import/.test(text)) return 'upload';
            if (/save|update|submit|verify|approve|confirm|complete/.test(text)) return 'save';
            if (/cancel|close|dismiss|reject/.test(text)) return 'close';
            if (/back|previous|prev/.test(text)) return 'previous';
            if (/next/.test(text)) return 'next';
            if (/toggle|switch/.test(text)) return 'toggle';
            if (/view|show|see all|details|read/.test(text)) return 'view';
            if (/open account menu/.test(text)) return 'patient';
            if (/overview|dashboard/.test(text)) return 'report';
            if (/patient|doctor|staff|user|account/.test(text)) return 'patient';
            if (/appointment|schedule|today|week|month|calendar/.test(text)) return 'calendar';
            if (/care|bed|ward|room|admission/.test(text)) return 'bed';
            if (/laboratory|lab|test result/.test(text)) return 'laboratory';
            if (/billing|invoice|payment|pay/.test(text)) return 'billing';
            if (/inventory|stock|item/.test(text)) return 'inventory';
            if (/asset/.test(text)) return 'inventory';
            if (/department|role|permission|security/.test(text)) return 'settings';
            if (/service/.test(text)) return 'info';
            if (/report|analytics/.test(text)) return 'report';
            if (/activity|history|audit|recent/.test(text)) return 'clock';
            if (/help|about|information/.test(text)) return 'info';

            if (/\/edit(?:\/|$|\?)/.test(hints)) return 'edit';
            if (/\/(?:patients|users|staff|doctors)(?:\/|$|\?)/.test(hints)) return 'patient';
            if (/\/(?:appointments|schedules)(?:\/|$|\?)/.test(hints)) return 'calendar';
            if (/\/(?:lab|laboratory)(?:\/|$|\?)/.test(hints)) return 'laboratory';
            if (/\/(?:invoices|billing)(?:\/|$|\?)/.test(hints)) return 'billing';
            if (/\/(?:inventory|inventory-items)(?:\/|$|\?)/.test(hints)) return 'inventory';
            if (/\/reports?(?:\/|$|\?)/.test(hints)) return 'report';
            if (/\/(?:settings|roles|permissions)(?:\/|$|\?)/.test(hints)) return 'settings';

            return 'link';
        }

        function renderActionIcon(element, requestedLabel) {
            if (!element || !element.matches(actionSelector)) {
                return;
            }

            if (element.matches('.skip-link, .brand-wordmark, [data-icon-preserve]')
                || element.closest('[data-action-confirm-ui]')) {
                return;
            }

            const label = labelFor(element, requestedLabel);
            const recordAction = recordActionFor(element, label);
            if (recordAction) {
                const tooltipLabel = recordAction.charAt(0).toUpperCase() + recordAction.slice(1);
                const accessibleLabel = normalizedText(element.getAttribute('aria-label'))
                    || normalizedText(element.getAttribute('title'))
                    || tooltipLabel;
                element.dataset.actionType = recordAction;
                element.dataset.actionTooltip = tooltipLabel;
                element.dataset.actionIconLabel = accessibleLabel;
                element.classList.add('app-icon-only', 'app-record-action', 'app-record-action--' + recordAction);
                element.setAttribute('aria-label', accessibleLabel);
                element.setAttribute('title', accessibleLabel);
                const actionForm = element.closest('form');
                if (recordAction === 'delete' && actionForm) {
                    actionForm.classList.add('app-record-action-form');
                }
                renderIcon(element, recordAction);
                return;
            }

            if (!requestedLabel && !element.matches('[data-icon-action]')) {
                return;
            }

            const buttonText = normalizedText(element.innerText || element.textContent);
            if (element.tagName === 'BUTTON' && element.disabled && /^\d+$/.test(buttonText)) {
                return;
            }

            element.dataset.actionIconLabel = label;
            element.setAttribute('aria-label', label);
            element.setAttribute('title', label);
            renderIcon(element, iconFor(element, label));
        }

        function renderIcon(element, iconName) {
            const icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            icon.setAttribute('class', 'app-action-icon');
            icon.setAttribute('viewBox', '0 0 24 24');
            icon.setAttribute('fill', 'none');
            icon.setAttribute('stroke', 'currentColor');
            icon.setAttribute('stroke-width', '1.8');
            icon.setAttribute('stroke-linecap', 'round');
            icon.setAttribute('stroke-linejoin', 'round');
            icon.setAttribute('aria-hidden', 'true');
            icon.innerHTML = actionIcons[iconName] || actionIcons.link;

            const badges = Array.from(element.querySelectorAll('[data-action-icon-badge]'))
                .map(function (badge) { return badge.cloneNode(true); });

            element.dataset.iconOnlyReady = 'true';
            element.classList.add('app-icon-only');
            element.replaceChildren(icon, ...badges);
        }

        function processActions(root) {
            if (root.nodeType !== Node.ELEMENT_NODE) {
                return;
            }

            if (root.matches(actionSelector)) {
                renderActionIcon(root);
            }

            root.querySelectorAll(actionSelector).forEach(function (element) {
                renderActionIcon(element);
            });
        }

        window.refreshActionIcon = renderActionIcon;
        processActions(document.body);

        const actionTooltip = document.createElement('div');
        actionTooltip.className = 'app-action-tooltip';
        actionTooltip.setAttribute('role', 'tooltip');
        actionTooltip.setAttribute('aria-hidden', 'true');
        document.body.appendChild(actionTooltip);

        function showActionTooltip(element) {
            if (!element || !element.matches('.app-record-action')) return;

            actionTooltip.textContent = element.dataset.actionTooltip || element.getAttribute('aria-label');
            const bounds = element.getBoundingClientRect();
            actionTooltip.dataset.placement = bounds.top >= 42 ? 'above' : 'below';
            const tooltipHalfWidth = actionTooltip.offsetWidth / 2;
            const tooltipCenter = bounds.left + bounds.width / 2;
            actionTooltip.style.left = Math.max(tooltipHalfWidth + 8, Math.min(
                window.innerWidth - tooltipHalfWidth - 8,
                tooltipCenter
            )) + 'px';
            actionTooltip.style.top = (actionTooltip.dataset.placement === 'above'
                ? bounds.top - 8
                : bounds.bottom + 8) + 'px';
            actionTooltip.classList.add('is-visible');
            actionTooltip.setAttribute('aria-hidden', 'false');
        }

        function hideActionTooltip() {
            actionTooltip.classList.remove('is-visible');
            actionTooltip.setAttribute('aria-hidden', 'true');
        }

        document.addEventListener('pointerover', function (event) {
            const element = event.target.closest('.app-record-action');
            if (element && !element.contains(event.relatedTarget)) showActionTooltip(element);
        });
        document.addEventListener('pointerout', function (event) {
            if (event.target.closest('.app-record-action')
                && !event.target.closest('.app-record-action').contains(event.relatedTarget)) {
                hideActionTooltip();
            }
        });
        document.addEventListener('focusin', function (event) {
            showActionTooltip(event.target.closest('.app-record-action'));
        });
        document.addEventListener('focusout', function (event) {
            if (event.target.closest('.app-record-action')) hideActionTooltip();
        });

        const deleteDialog = document.querySelector('.app-delete-dialog');
        let pendingDeleteForm = null;
        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (!(form instanceof HTMLFormElement) || form.dataset.confirmedDelete === 'true') return;

            const submitter = event.submitter || form.querySelector('button[type="submit"], input[type="submit"]');
            const label = submitter ? labelFor(submitter) : '';
            if (!submitter || recordActionFor(submitter, label) !== 'delete') return;

            event.preventDefault();
            event.stopImmediatePropagation();
            pendingDeleteForm = form;

            const description = deleteDialog.querySelector('#app-delete-description');
            description.textContent = submitter.dataset.confirmMessage
                || form.dataset.confirmMessage
                || 'Are you sure you want to delete this record? This action cannot be undone.';

            if (typeof deleteDialog.showModal === 'function') {
                deleteDialog.showModal();
            } else if (window.confirm(description.textContent)) {
                form.submit();
            }
        }, true);

        deleteDialog.querySelector('[data-delete-cancel]').addEventListener('click', function () {
            pendingDeleteForm = null;
            deleteDialog.close();
        });
        deleteDialog.querySelector('[data-delete-confirm]').addEventListener('click', function () {
            if (pendingDeleteForm) {
                const form = pendingDeleteForm;
                pendingDeleteForm = null;
                form.dataset.confirmedDelete = 'true';
                form.submit();
            }
        });
        deleteDialog.addEventListener('click', function (event) {
            if (event.target === deleteDialog) {
                pendingDeleteForm = null;
                deleteDialog.close();
            }
        });
        deleteDialog.addEventListener('close', function () {
            pendingDeleteForm = null;
        });

        new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                if (mutation.target.nodeType === Node.ELEMENT_NODE
                    && mutation.target.matches(actionSelector)
                    && mutation.target.dataset.iconOnlyReady !== 'true') {
                    renderActionIcon(mutation.target);
                }

                mutation.addedNodes.forEach(processActions);
            });
        }).observe(document.body, { childList: true, subtree: true });
    })();
</script>
