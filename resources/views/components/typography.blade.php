<style>
    .hospitex-type {
        --type-page-title: 1.625rem;
        --type-section-title: 1.25rem;
        --type-card-title: 1rem;
        --type-body: 0.875rem;
        --type-table: 0.8125rem;
        --type-label: 0.8125rem;
        --type-meta: 0.75rem;
        font-family: Inter, "Segoe UI", ui-sans-serif, system-ui, sans-serif;
        font-size: var(--type-body);
        font-weight: 400;
        line-height: 1.5;
    }

    .hospitex-type h1 {
        font-size: var(--type-page-title);
        font-weight: 700;
        line-height: 1.25;
        letter-spacing: -0.02em;
    }

    .hospitex-type h2 {
        font-size: var(--type-section-title);
        font-weight: 600;
        line-height: 1.35;
        letter-spacing: -0.01em;
    }

    .hospitex-type h3 {
        font-size: var(--type-card-title);
        font-weight: 600;
        line-height: 1.4;
    }

    .hospitex-type h4,
    .hospitex-type h5,
    .hospitex-type h6 {
        font-size: var(--type-body);
        font-weight: 600;
        line-height: 1.4;
    }

    .hospitex-type [class*="text-xs"] {
        font-size: 0.75rem;
        line-height: 1.4;
    }

    .hospitex-type [class*="text-sm"] {
        font-size: 0.875rem;
        line-height: 1.45;
    }

    .hospitex-type [class*="text-base"] {
        font-size: 0.875rem;
        line-height: 1.5;
    }

    .hospitex-type [class*="text-lg"] {
        font-size: 1rem;
        line-height: 1.4;
    }

    .hospitex-type [class*="text-xl"] {
        font-size: 1.125rem;
        line-height: 1.35;
    }

    .hospitex-type [class*="text-2xl"] {
        font-size: 1.25rem;
        line-height: 1.3;
    }

    .hospitex-type [class*="text-3xl"] {
        font-size: 1.625rem;
        line-height: 1.25;
    }

    .hospitex-type [class*="text-4xl"] {
        font-size: 1.75rem;
        line-height: 1.2;
    }

    .hospitex-type [class*="text-[13px]"] {
        font-size: var(--type-body);
        line-height: 1.5;
    }

    .hospitex-type [class*="font-thin"],
    .hospitex-type [class*="font-extralight"],
    .hospitex-type [class*="font-light"],
    .hospitex-type [class*="font-normal"] {
        font-weight: 400;
    }

    .hospitex-type [class*="font-medium"] {
        font-weight: 500;
    }

    .hospitex-type [class*="font-semibold"] {
        font-weight: 600;
    }

    .hospitex-type [class*="font-bold"],
    .hospitex-type [class*="font-extrabold"],
    .hospitex-type [class*="font-black"] {
        font-weight: 700;
    }

    .hospitex-type [class*="leading-tight"] {
        line-height: 1.25;
    }

    .hospitex-type [class*="leading-snug"] {
        line-height: 1.375;
    }

    .hospitex-type [class*="leading-normal"] {
        line-height: 1.5;
    }

    .hospitex-type [class*="leading-relaxed"] {
        line-height: 1.6;
    }

    .hospitex-type [class*="leading-loose"] {
        line-height: 1.75;
    }

    .hospitex-type [class*="tracking-tighter"] {
        letter-spacing: -0.03em;
    }

    .hospitex-type [class*="tracking-tight"] {
        letter-spacing: -0.02em;
    }

    .hospitex-type [class*="tracking-normal"] {
        letter-spacing: 0;
    }

    .hospitex-type [class*="tracking-wide"] {
        letter-spacing: 0.025em;
    }

    .hospitex-type [class*="tracking-wider"] {
        letter-spacing: 0.05em;
    }

    .hospitex-type [class*="tracking-widest"],
    .hospitex-type [class*="tracking-["] {
        letter-spacing: 0.08em;
    }

    .hospitex-type :is(input:not([type="hidden"]), select, textarea) {
        font-family: inherit;
        font-size: var(--type-body);
        font-weight: 400;
        line-height: 1.4;
    }

    .hospitex-type :is(input:not([type="hidden"]), select, textarea)[class] {
        font-size: var(--type-body);
        font-weight: 400;
        line-height: 1.4;
    }

    .hospitex-type .app-main form[method="POST"] :is(
        input:not([type="hidden"]):not([type="checkbox"]):not([type="radio"]):not([type="range"]):not([type="color"]),
        select,
        textarea
    ) {
        font-size: var(--type-body);
    }

    .hospitex-type label,
    .hospitex-type .app-main form[method="POST"] label:not(:has(input[type="checkbox"], input[type="radio"])) {
        font-size: var(--type-label);
        font-weight: 600;
        line-height: 1.4;
    }

    .hospitex-type label[class] {
        font-size: var(--type-label);
        font-weight: 600;
        line-height: 1.4;
    }

    .hospitex-type .auth-form .auth-field input {
        font-size: var(--type-body);
    }

    .hospitex-type :is(button, input[type="button"], input[type="submit"]) {
        font-family: inherit;
        font-size: var(--type-body);
        font-weight: 600;
        line-height: 1.4;
    }

    .hospitex-type :is(button, input[type="button"], input[type="submit"])[class] {
        font-size: var(--type-label);
        line-height: 1.4;
    }

    .hospitex-type .app-main form[method="POST"] :is(button[type="submit"], input[type="submit"]) {
        font-weight: 600;
    }

    .hospitex-type table {
        font-size: var(--type-table);
        line-height: 1.45;
    }

    .hospitex-type table th,
    .hospitex-type table th[class] {
        font-size: var(--type-meta);
        font-weight: 600;
        line-height: 1.4;
        letter-spacing: 0.04em;
    }

    .hospitex-type table td,
    .hospitex-type table td[class] {
        font-size: var(--type-table);
        line-height: 1.45;
    }

    .hospitex-type small {
        font-size: var(--type-meta);
        line-height: 1.4;
    }

    .hospitex-type .listing-pagination-info,
    .hospitex-type .listing-per-page-form,
    .hospitex-type .listing-page-link {
        font-size: var(--type-table);
        line-height: 1.4;
    }
</style>
