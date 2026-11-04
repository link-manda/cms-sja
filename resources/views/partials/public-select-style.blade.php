<style>
    /* Editorial Custom Select */
    .custom-select {
        position: relative;
    }

    .custom-select__label {
        display: block;
        margin-bottom: 0.5rem;
        font-size: 10px;
        line-height: 1.4;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #5C6B7A;
    }

    .custom-select__control {
        position: relative;
    }

    .custom-select__native,
    .custom-select__trigger {
        width: 100%;
        min-height: 2.625rem;
        border: 1px solid rgba(17, 22, 27, 0.1);
        border-radius: 0.75rem;
        background: rgba(255, 255, 255, 0.82);
        padding: 0.75rem 2.5rem 0.75rem 1rem;
        color: var(--color-primary);
        font-family: inherit;
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 1rem;
        text-align: left;
        box-shadow: 0 1px 2px rgba(17, 22, 27, 0.04);
        -webkit-backdrop-filter: blur(12px);
        backdrop-filter: blur(12px);
        transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }

    .custom-select__native {
        appearance: none;
        -webkit-appearance: none;
        background-image: none;
        cursor: pointer;
    }

    .custom-select__trigger {
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding-right: 0.875rem;
        cursor: pointer;
    }

    .custom-select__native:hover,
    .custom-select__trigger:hover {
        border-color: rgba(17, 22, 27, 0.2);
        background: rgba(255, 255, 255, 0.95);
    }

    .custom-select__native:focus-visible,
    .custom-select__trigger:focus-visible {
        outline: none;
        border-color: var(--color-secondary);
        box-shadow: 0 0 0 3px rgba(217, 83, 30, 0.16);
    }

    .custom-select.is-open .custom-select__trigger {
        border-color: rgba(217, 83, 30, 0.45);
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(217, 83, 30, 0.1);
    }

    .custom-select.has-value .custom-select__trigger {
        border-color: rgba(217, 83, 30, 0.3);
    }

    .custom-select__value {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .custom-select__value.is-placeholder {
        color: #5C6B7A;
        font-weight: 500;
    }

    .custom-select__chevron {
        flex: 0 0 auto;
        font-size: 1.125rem;
        line-height: 1;
        color: #5C6B7A;
        transition: transform 0.2s cubic-bezier(0.32, 0.72, 0, 1), color 0.2s ease;
    }

    .custom-select.is-open .custom-select__chevron {
        transform: rotate(180deg);
        color: var(--color-secondary);
    }

    .custom-select__fallback-chevron {
        position: absolute;
        top: 50%;
        right: 1rem;
        transform: translateY(-50%);
        pointer-events: none;
        font-size: 1.125rem;
        line-height: 1;
        color: #5C6B7A;
    }

    .custom-select__panel {
        position: absolute;
        top: calc(100% + 0.5rem);
        right: 0;
        left: 0;
        z-index: 40;
        max-height: 18rem;
        overflow-y: auto;
        overscroll-behavior: contain;
        padding: 0.375rem;
        border: 1px solid rgba(17, 22, 27, 0.06);
        border-radius: 1rem;
        background: rgba(255, 255, 255, 0.97);
        box-shadow: 0 24px 60px -20px rgba(17, 22, 27, 0.25), 0 0 0 1px rgba(17, 22, 27, 0.02);
        -webkit-backdrop-filter: blur(20px);
        backdrop-filter: blur(20px);
        transform-origin: top center;
        animation: customSelectIn 0.16s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .custom-select__panel[hidden] {
        display: none;
    }

    .custom-select__list {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .custom-select__option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        min-height: 2.5rem;
        padding: 0.5rem 0.75rem;
        border-radius: 0.625rem;
        color: rgba(17, 22, 27, 0.72);
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 1.25rem;
        cursor: pointer;
        user-select: none;
        transition: background-color 0.12s ease, color 0.12s ease;
    }

    .custom-select__option-label {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .custom-select__option:hover {
        background: rgba(17, 22, 27, 0.04);
        color: var(--color-primary);
    }

    .custom-select__option.is-active {
        background: rgba(17, 22, 27, 0.055);
        color: var(--color-primary);
    }

    .custom-select__option.is-selected {
        color: var(--color-primary);
        font-weight: 700;
    }

    .custom-select__option.is-selected:not(.is-active) {
        background: rgba(217, 83, 30, 0.045);
    }

    .custom-select__option--all:not(:last-child) {
        margin-bottom: 0.25rem;
        padding-bottom: 0.625rem;
        border-bottom: 1px solid rgba(17, 22, 27, 0.06);
        border-radius: 0.625rem 0.625rem 0 0;
    }

    .custom-select__check {
        flex: 0 0 auto;
        font-size: 1rem;
        line-height: 1;
        color: var(--color-secondary);
        opacity: 0;
        transition: opacity 0.12s ease;
    }

    .custom-select__option.is-selected .custom-select__check {
        opacity: 1;
    }

    .custom-select--lg .custom-select__label {
        margin-bottom: 0.625rem;
        letter-spacing: 0.18em;
    }

    .custom-select--lg .custom-select__native,
    .custom-select--lg .custom-select__trigger {
        min-height: 3.5rem;
        border-radius: 1rem;
        padding: 1rem 3rem 1rem 1.25rem;
        font-size: 0.9375rem;
        font-weight: 700;
        line-height: 1.35rem;
    }

    .custom-select--lg .custom-select__trigger {
        padding-right: 1.25rem;
    }

    .custom-select--lg .custom-select__value.is-placeholder {
        font-weight: 600;
    }

    .custom-select--lg .custom-select__chevron,
    .custom-select--lg .custom-select__fallback-chevron {
        font-size: 1.5rem;
    }

    .custom-select--lg .custom-select__fallback-chevron {
        right: 1.25rem;
    }

    .custom-select--lg .custom-select__panel {
        padding: 0.4375rem;
        border-radius: 1.25rem;
    }

    .custom-select--lg .custom-select__option {
        min-height: 2.875rem;
        padding: 0.625rem 0.875rem;
        font-size: 0.875rem;
        border-radius: 0.75rem;
    }

    .custom-select.is-enhanced .custom-select__native,
    .custom-select.is-enhanced .custom-select__fallback-chevron {
        display: none;
    }

    .custom-select.is-enhanced .custom-select__trigger {
        display: flex;
    }

    @media (min-width: 640px) {
        .custom-select--lg .custom-select__native,
        .custom-select--lg .custom-select__trigger {
            font-size: 1rem;
        }
    }

    @media (max-width: 640px) {
        .custom-select__option {
            min-height: 2.75rem;
        }

        .custom-select__panel {
            max-height: min(60vh, 20rem);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .custom-select__panel {
            animation: none;
        }

        .custom-select__chevron {
            transition: none;
        }
    }

    @keyframes customSelectIn {
        from {
            opacity: 0;
            transform: translateY(-0.35rem) scale(0.99);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
</style>
