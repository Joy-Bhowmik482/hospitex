<style>
    .app-main form[method="POST"] :is(
        input:not([type="hidden"]):not([type="checkbox"]):not([type="radio"]):not([type="range"]):not([type="color"]),
        select,
        textarea
    ) {
        box-sizing: border-box;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        min-height: 2.85rem;
        padding: 0.65rem 0.85rem;
        border: 1px solid var(--border);
        border-radius: 0.72rem;
        background-color: var(--surface);
        color: var(--text-primary);
        font: inherit;
        font-size: 0.9rem;
        line-height: 1.4;
        transition: border-color 150ms ease, box-shadow 150ms ease, background-color 150ms ease;
    }

    .app-main form[method="POST"] :is(input, select, textarea)::placeholder {
        color: #8a9b95;
        opacity: 1;
    }

    .app-main form[method="POST"] :is(input, select, textarea):hover:not(:disabled):not([readonly]) {
        border-color: #b7cbc4;
    }

    .app-main form[method="POST"] :is(input, select, textarea):focus-visible {
        border-color: var(--brand-emerald);
        outline: 3px solid rgba(25, 124, 107, 0.14);
        outline-offset: 0;
    }

    .app-main form[method="POST"] textarea {
        min-height: 7rem;
        resize: vertical;
    }

    .app-main form[method="POST"] input[type="file"] {
        min-height: 2.85rem;
        padding: 0.4rem;
        cursor: pointer;
    }

    .app-main form[method="POST"] input[type="file"]::file-selector-button {
        min-height: 2rem;
        margin-right: 0.75rem;
        padding: 0.35rem 0.75rem;
        border: 1px solid var(--border);
        border-radius: 0.5rem;
        background: var(--brand-mint);
        color: var(--brand-forest);
        font: inherit;
        font-weight: 600;
        cursor: pointer;
    }

    .app-main form[method="POST"] :is(input[type="checkbox"], input[type="radio"]) {
        width: 1rem;
        height: 1rem;
        accent-color: var(--brand-emerald);
    }

    .app-main form[method="POST"] :is(input, select, textarea):disabled {
        border-color: var(--border);
        background-color: #f1f5f3;
        color: #80908a;
        cursor: not-allowed;
        opacity: 0.8;
    }

    .app-main form[method="POST"] :is(input, textarea)[readonly] {
        background-color: #f5f8f7;
        color: var(--text-secondary);
        cursor: default;
    }

    .app-main form[method="POST"] :is(
        input[aria-invalid="true"],
        select[aria-invalid="true"],
        textarea[aria-invalid="true"],
        input[class~="border-red-500"],
        select[class~="border-red-500"],
        textarea[class~="border-red-500"],
        input[class~="border-rose-500"],
        select[class~="border-rose-500"],
        textarea[class~="border-rose-500"]
    ) {
        border-color: var(--danger) !important;
        box-shadow: 0 0 0 3px rgba(216, 77, 85, 0.1);
    }

    .app-main form[method="POST"] label:not(:has(input[type="checkbox"], input[type="radio"])) {
        display: block;
        margin-bottom: 0.42rem;
        color: var(--text-primary);
        font-size: 0.83rem;
        font-weight: 650;
        line-height: 1.45;
    }

    .app-main form[method="POST"] label span[class~="text-red-500"],
    .app-main form[method="POST"] label span[class~="text-rose-500"] {
        color: var(--danger);
    }

    .app-main form[method="POST"] :is(p, span)[class~="text-red-500"],
    .app-main form[method="POST"] :is(p, span)[class~="text-rose-500"] {
        display: block;
        margin-top: 0.35rem;
        color: var(--danger);
        font-size: 0.78rem;
        line-height: 1.45;
    }

    .app-main form[method="POST"] fieldset {
        min-width: 0;
    }

    .app-main form[method="POST"] legend,
    .app-main form[method="POST"] h3 {
        color: var(--brand-forest);
        font-weight: 700;
    }

    .app-main form[method="POST"] :is(button[type="submit"], input[type="submit"]) {
        min-height: 2.8rem;
        border-radius: 0.72rem;
        font-weight: 650;
        transition: background-color 150ms ease, border-color 150ms ease, box-shadow 150ms ease, transform 150ms ease;
    }

    .app-main form[method="POST"] :is(button[type="submit"], input[type="submit"]):hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 7px 16px rgba(18, 59, 53, 0.13);
    }

    .app-main form[method="POST"] :is(button[type="submit"], input[type="submit"]):disabled {
        cursor: wait;
        opacity: 0.72;
    }

    .app-main form[method="POST"] button[type="submit"][aria-busy="true"] {
        position: relative;
        padding-right: 2.75rem;
        cursor: wait;
        opacity: 0.82;
    }

    .app-main form[method="POST"] button[type="submit"][aria-busy="true"]::after {
        position: absolute;
        right: 0.9rem;
        width: 0.95rem;
        height: 0.95rem;
        border: 2px solid currentColor;
        border-right-color: transparent;
        border-radius: 50%;
        content: "";
        animation: form-submit-spin 650ms linear infinite;
    }

    @keyframes form-submit-spin {
        to {
            transform: rotate(360deg);
        }
    }

    .auth-form .auth-field input::placeholder {
        color: #8a9b95;
        opacity: 1;
    }

    .auth-form .auth-field input:disabled,
    .auth-form .auth-field input[readonly] {
        background-color: #f1f5f3;
        color: #80908a;
        cursor: not-allowed;
    }

    .auth-form .auth-field input[aria-invalid="true"] {
        border-color: var(--danger);
        box-shadow: 0 0 0 3px rgba(216, 77, 85, 0.1);
    }

    html[data-theme="dark"] .app-main form[method="POST"] :is(input, select, textarea):disabled,
    html[data-theme="dark"] .app-main form[method="POST"] :is(input, textarea)[readonly] {
        background-color: #202e2a;
        color: var(--text-secondary);
    }

    html[data-theme="dark"] .app-main form[method="POST"] :is(input, select, textarea)::placeholder {
        color: #8da099;
    }

    html[data-theme="dark"] .auth-form .auth-field input:disabled,
    html[data-theme="dark"] .auth-form .auth-field input[readonly] {
        background-color: #202e2a;
        color: var(--text-secondary);
    }

    html[data-theme="dark"] .auth-form .auth-field input::placeholder {
        color: #8da099;
    }

    @media (max-width: 640px) {
        .app-main form[method="POST"] :is(button[type="submit"], input[type="submit"]) {
            max-width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .app-main form[method="POST"] :is(input, select, textarea, button[type="submit"], input[type="submit"]) {
            transition: none;
        }

        .app-main form[method="POST"] button[type="submit"][aria-busy="true"]::after {
            animation: none;
        }
    }
</style>
<script>
    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)
            || !form.closest('.app-main')
            || form.method.toUpperCase() !== 'POST'
            || !form.querySelector('input:not([type="hidden"]):not([type="submit"]), select, textarea')) {
            return;
        }

        if (form.dataset.formSubmitting === 'true') {
            event.preventDefault();
            return;
        }

        form.dataset.formSubmitting = 'true';
        const submitter = event.submitter || form.querySelector('button[type="submit"], input[type="submit"]');
        if (submitter) {
            submitter.setAttribute('aria-busy', 'true');
        }
    });
</script>
