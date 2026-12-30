@props(['paginator', 'label' => 'records'])

<style>
    .listing-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--border, #e2e8f0);
        border-radius: 0 0 1rem 1rem;
        background: var(--surface, #fff);
    }

    .listing-pagination-controls {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        flex: 1 1 20rem;
        flex-wrap: wrap;
    }

    .listing-pagination-info {
        margin: 0;
        color: var(--text-secondary, #475569);
        font-size: 0.875rem;
    }

    .listing-pagination-info span {
        color: var(--text-primary, #0f172a);
        font-weight: 600;
    }

    .listing-per-page-form {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--text-secondary, #475569);
        font-size: 0.875rem;
    }

    .listing-per-page-select {
        min-height: 2.25rem;
        padding: 0.35rem 1.8rem 0.35rem 0.65rem;
        border: 1px solid var(--border, #cbd5e1);
        border-radius: 0.5rem;
        background: var(--surface, #fff);
        color: var(--text-primary, #1e293b);
        font: inherit;
    }

    .listing-per-page-select:focus-visible,
    .listing-page-link:focus-visible {
        outline: 2px solid var(--brand-emerald, #197c6b);
        outline-offset: 2px;
    }

    .listing-pagination-nav {
        flex: 0 1 auto;
        max-width: 100%;
    }

    .listing-pagination-links {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.3rem;
        flex-wrap: wrap;
    }

    .listing-page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2.35rem;
        min-height: 2.35rem;
        padding: 0.4rem 0.7rem;
        border: 1px solid var(--border, #cbd5e1);
        border-radius: 0.5rem;
        background: var(--surface, #fff);
        color: var(--text-primary, #334155);
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        transition: background-color 150ms ease, border-color 150ms ease, color 150ms ease;
    }

    a.listing-page-link:hover {
        border-color: var(--brand-emerald, #197c6b);
        background: var(--brand-mint, #eaf5f1);
        color: var(--brand-forest, #123b35);
    }

    .listing-page-link.is-current {
        border-color: var(--brand-emerald, #197c6b);
        background: var(--brand-emerald, #197c6b);
        color: #fff;
    }

    .listing-page-link.is-disabled,
    .listing-page-ellipsis {
        color: var(--text-secondary, #94a3b8);
    }

    .listing-page-link.is-disabled {
        background: var(--canvas, #f1f5f9);
        cursor: not-allowed;
    }

    .listing-page-ellipsis {
        padding: 0 0.2rem;
    }

    @media (max-width: 640px) {
        .listing-pagination {
            align-items: stretch;
            padding: 1rem;
        }

        .listing-pagination-controls {
            align-items: flex-start;
            flex-direction: column;
            gap: 0.75rem;
        }

        .listing-pagination-nav,
        .listing-pagination-links {
            width: 100%;
        }

        .listing-pagination-links {
            justify-content: center;
            gap: 0.25rem;
        }

        .listing-page-link {
            min-width: 2.65rem;
            min-height: 2.65rem;
        }
    }
</style>

<div class="listing-pagination">
    <div class="listing-pagination-controls">
        <x-pagination-info :paginator="$paginator" :label="$label" />
        <x-per-page-selector :paginator="$paginator" />
    </div>

    @if ($paginator->hasPages())
        {{ $paginator->onEachSide(1)->links('components.pagination-links') }}
    @endif
</div>
