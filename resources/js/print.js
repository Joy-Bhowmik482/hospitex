import '../css/print.css';

(() => {
    const nativePrint = window.print.bind(window);
    const paperSizes = {
        A3: [297, 420],
        A4: [210, 297],
        A5: [148, 210],
        A6: [105, 148],
        Letter: [215.9, 279.4],
        Legal: [215.9, 355.6],
        Executive: [184.15, 266.7],
        Tabloid: [279.4, 431.8],
    };
    const margins = {
        default: '10mm',
        narrow: '6.35mm',
        normal: '12.7mm',
        wide: '25.4mm',
        custom: '',
    };
    const dialog = document.createElement('dialog');
    dialog.className = 'hospitex-print-dialog';
    dialog.setAttribute('aria-labelledby', 'hospitex-print-title');
    dialog.innerHTML = `
        <header class="hospitex-print-dialog-header">
            <div>
                <h2 id="hospitex-print-title">Print document</h2>
                <p>Configure the page and review the document before printing.</p>
            </div>
            <button type="button" class="hospitex-print-close" aria-label="Close print settings">&times;</button>
        </header>
        <div class="hospitex-print-dialog-body">
            <form class="hospitex-print-settings">
                <fieldset>
                    <legend>Paper</legend>
                    <label for="hospitex-print-paper">Paper size</label>
                    <select id="hospitex-print-paper" name="paper">
                        <option>A3</option><option selected>A4</option><option>A5</option><option>A6</option>
                        <option>Letter</option><option>Legal</option><option>Executive</option><option>Tabloid</option>
                        <option value="custom">Custom size</option>
                    </select>
                    <div class="hospitex-print-custom-size hospitex-print-setting-row" hidden>
                        <div><label for="hospitex-print-width">Width</label><input id="hospitex-print-width" name="width" type="number" min="1" max="2000" step="0.1" value="210"></div>
                        <div><label for="hospitex-print-height">Height</label><input id="hospitex-print-height" name="height" type="number" min="1" max="2000" step="0.1" value="297"></div>
                        <div><label for="hospitex-print-unit">Unit</label><select id="hospitex-print-unit" name="unit"><option value="mm">mm</option><option value="cm">cm</option><option value="in">inches</option></select></div>
                    </div>
                </fieldset>
                <fieldset>
                    <legend>Layout and scale</legend>
                    <div class="hospitex-print-setting-row">
                        <div><label for="hospitex-print-orientation">Orientation</label><select id="hospitex-print-orientation" name="orientation"><option value="portrait">Portrait</option><option value="landscape">Landscape</option></select></div>
                        <div><label for="hospitex-print-margin">Margins</label><select id="hospitex-print-margin" name="margin"><option value="default">Default</option><option value="narrow">Narrow</option><option value="normal" selected>Normal</option><option value="wide">Wide</option><option value="custom">Custom</option></select></div>
                    </div>
                    <div class="hospitex-print-setting-row hospitex-print-custom-margin" hidden>
                        <div><label for="hospitex-print-margin-size">Margin (mm)</label><input id="hospitex-print-margin-size" name="marginSize" type="number" min="0" max="50" step="0.5" value="12"></div>
                    </div>
                    <div class="hospitex-print-setting-row" style="margin-top:.65rem">
                        <div><label for="hospitex-print-scale">Scale</label><select id="hospitex-print-scale" name="scale"><option value="default">Default</option><option value="fit-page">Fit to page</option><option value="fit-width">Fit to width</option><option value="custom">Custom percentage</option></select></div>
                        <div class="hospitex-print-custom-scale" hidden><label for="hospitex-print-scale-value">Scale (%)</label><input id="hospitex-print-scale-value" name="scaleValue" type="number" min="25" max="200" value="100"></div>
                    </div>
                </fieldset>
                <fieldset>
                    <legend>Output</legend>
                    <div class="hospitex-print-setting-row">
                        <div><label for="hospitex-print-range">Page range</label><select id="hospitex-print-range" name="range"><option value="all">All pages</option><option value="custom">Custom range</option></select></div>
                        <div class="hospitex-print-custom-range" hidden><label for="hospitex-print-range-value">Pages (e.g. 1-3, 5)</label><input id="hospitex-print-range-value" name="rangeValue" type="text" inputmode="numeric" placeholder="1-3, 5"></div>
                    </div>
                    <div style="margin-top:.65rem"><label for="hospitex-print-copies">Copies</label><input id="hospitex-print-copies" name="copies" type="number" min="1" max="99" value="1"></div>
                </fieldset>
                <fieldset>
                    <legend>Document elements</legend>
                    <div class="hospitex-print-toggle-grid">
                        <label class="hospitex-print-toggle"><input type="checkbox" name="background"> Background graphics</label>
                        <label class="hospitex-print-toggle"><input type="checkbox" name="header" checked> Document header</label>
                        <label class="hospitex-print-toggle"><input type="checkbox" name="footer" checked> Footer</label>
                        <label class="hospitex-print-toggle"><input type="checkbox" name="pageNumbers" checked> Page numbers</label>
                        <label class="hospitex-print-toggle"><input type="checkbox" name="dateTime" checked> Date and time</label>
                        <label class="hospitex-print-toggle"><input type="checkbox" name="logo" checked> Hospitex logo</label>
                    </div>
                </fieldset>
                <p class="hospitex-print-help">Page range and copies are shown here for reference. Browsers do not allow websites to set these printer controls; enter them in the system print dialog.</p>
                <div class="hospitex-print-dialog-actions">
                    <button type="button" data-print-cancel>Cancel</button>
                    <button type="submit" class="hospitex-print-submit">Continue to print</button>
                </div>
            </form>
            <section class="hospitex-print-preview-wrap" aria-label="Print preview">
                <div class="hospitex-print-preview-label">Live preview · paper edges shown; the printer dialog provides final pagination</div>
                <iframe class="hospitex-print-preview" title="Document print preview" sandbox="allow-same-origin"></iframe>
            </section>
        </div>`;
    document.body.append(dialog);

    const form = dialog.querySelector('form');
    const preview = dialog.querySelector('iframe');
    const brandTemplate = document.querySelector('[data-print-document-header]');
    const footerTemplate = document.querySelector('[data-print-document-footer]');
    let activePrintStyle = null;
    let clonedBrand = null;
    let clonedFooter = null;
    let activeRoot = null;
    let printing = false;

    function pageDimensions(data) {
        let dimensions;
        if (data.paper === 'custom') {
            const width = Number(data.width);
            const height = Number(data.height);
            if (!Number.isFinite(width) || !Number.isFinite(height) || width < 1 || height < 1 || width > 2000 || height > 2000) {
                throw new Error('Custom paper width and height must be between 1 and 2000.');
            }
            dimensions = [width, height];
            const factor = data.unit === 'in' ? 25.4 : data.unit === 'cm' ? 10 : 1;
            return { css: `${width}${data.unit} ${height}${data.unit}`, mm: dimensions.map((value) => Math.round(value * factor * 100) / 100) };
        }

        dimensions = paperSizes[data.paper];
        if (!dimensions) {
            throw new Error('Choose a supported paper size.');
        }
        return { css: `${dimensions[0]}mm ${dimensions[1]}mm`, mm: dimensions };
    }

    function currentData() {
        return Object.fromEntries(new FormData(form).entries());
    }

    function selectedOptions() {
        const data = currentData();
        return {
            ...data,
            header: form.elements.header.checked,
            footer: form.elements.footer.checked,
            pageNumbers: form.elements.pageNumbers.checked,
            dateTime: form.elements.dateTime.checked,
            logo: form.elements.logo.checked,
            background: form.elements.background.checked,
        };
    }

    function selectedRoot() {
        return document.querySelector('[data-print-content]')
            || document.querySelector('#printArea')
            || document.querySelector('#main-content')
            || document.body;
    }

    function syncConditionalFields() {
        const customSize = dialog.querySelector('.hospitex-print-custom-size');
        const showCustomSize = form.elements.paper.value === 'custom';
        customSize.hidden = !showCustomSize;
        customSize.classList.toggle('is-visible', showCustomSize);
        dialog.querySelector('.hospitex-print-custom-margin').hidden = form.elements.margin.value !== 'custom';
        dialog.querySelector('.hospitex-print-custom-scale').hidden = form.elements.scale.value !== 'custom';
        dialog.querySelector('.hospitex-print-custom-range').hidden = form.elements.range.value !== 'custom';
    }

    function removePrintArtifacts() {
        if (activePrintStyle) {
            activePrintStyle.remove();
            activePrintStyle = null;
        }
        if (clonedBrand) {
            clonedBrand.remove();
            clonedBrand = null;
        }
        if (clonedFooter) {
            clonedFooter.remove();
            clonedFooter = null;
        }
        activeRoot = null;
    }

    function marginsValue(data) {
        if (data.margin === 'custom') {
            const value = Number(data.marginSize);
            if (!Number.isFinite(value) || value < 0 || value > 50) {
                throw new Error('Custom margin must be between 0 and 50 mm.');
            }
            return `${value}mm`;
        }
        return margins[data.margin] ?? margins.normal;
    }

    function buildPrintStyle(data, forPreview = false) {
        const dimensions = pageDimensions(data);
        const margin = marginsValue(data);
        let pageWidth = dimensions.mm[0];
        let pageHeight = dimensions.mm[1];
        if (data.paper === 'custom') {
            const unitFactor = data.unit === 'in' ? 25.4 : data.unit === 'cm' ? 10 : 1;
            pageWidth = Math.round(Number(data.width) * unitFactor * 100) / 100;
            pageHeight = Math.round(Number(data.height) * unitFactor * 100) / 100;
        }
        if (data.orientation === 'landscape') {
            [pageWidth, pageHeight] = [pageHeight, pageWidth];
        }
        let scale = 1;
        if (data.scale === 'custom') {
            const value = Number(data.scaleValue);
            if (!Number.isFinite(value) || value < 25 || value > 200) {
                throw new Error('Custom scale must be between 25 and 200 percent.');
            }
            scale = value / 100;
        } else if (data.scale === 'fit-page' || data.scale === 'fit-width') {
            const root = selectedRoot();
            const availableWidth = (pageWidth - (margin ? Number.parseFloat(margin) * 2 : 0)) * 96 / 25.4;
            const availableHeight = (pageHeight - (margin ? Number.parseFloat(margin) * 2 : 0)) * 96 / 25.4;
            const widthScale = Math.min(1, availableWidth / Math.max(root.scrollWidth, 1));
            const heightScale = Math.min(1, availableHeight / Math.max(root.scrollHeight, 1));
            scale = data.scale === 'fit-width' ? widthScale : Math.min(widthScale, heightScale);
        }

        const style = document.createElement('style');
        const pageMargin = margin ? `margin: ${margin};` : '';
        style.textContent = `
            @page { size: ${pageWidth}mm ${pageHeight}mm; ${pageMargin}
                ${data.pageNumbers ? '@bottom-right { content: "Page " counter(page) " of " counter(pages); font: 8pt sans-serif; color: #64748b; }' : ''}
            }
            @media print {
                body { zoom: ${scale}; }
                .app-header, .app-footer, nav, button, [role="toolbar"], [data-print-exclude], .no-print, form:not(#invoiceForm), .hospitex-print-dialog { display: none !important; }
                ${data.background ? '*, *::before, *::after { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }' : '*, *::before, *::after { -webkit-print-color-adjust: economy !important; print-color-adjust: economy !important; }'}
                ${data.header ? '' : '[data-print-document-header], [data-print-header] { display: none !important; }'}
                ${data.footer ? '' : '[data-print-document-footer], [data-print-footer] { display: none !important; }'}
                ${data.logo ? '' : '.hospitex-print-logo, [data-print-logo] { display: none !important; }'}
                ${data.background ? '' : 'body, body * { background-color: transparent !important; background-image: none !important; } body { background: #fff !important; }'}
            }
            ${forPreview ? `
                html, body { margin: 0 !important; min-width: 0 !important; background: #eef2f6 !important; }
                body { padding: 18px !important; }
                .hospitex-preview-page > * { zoom: ${scale}; }
                ${data.background ? '' : '.hospitex-preview-page > * * { background-color: transparent !important; background-image: none !important; }'}
                .hospitex-preview-page {
                    box-sizing: border-box;
                    width: ${pageWidth}mm;
                    min-height: ${pageHeight}mm;
                    margin: 0 auto 18px;
                    padding: ${margin || '10mm'};
                    overflow: visible;
                    background: white !important;
                    box-shadow: 0 4px 18px rgb(15 23 42 / 18%);
                }
                .hospitex-preview-page [data-print-document-header],
                .hospitex-preview-page [data-print-document-footer] { display: ${data.header ? 'flex' : 'none'} !important; }
                .hospitex-preview-page [data-print-document-footer] { display: ${data.footer ? 'flex' : 'none'} !important; }
                .hospitex-preview-page .hospitex-print-logo { display: ${data.logo ? 'block' : 'none'} !important; }
                .hospitex-preview-page [data-print-exclude],
                .hospitex-preview-page .no-print,
                .hospitex-preview-page button,
                .hospitex-preview-page nav,
                .hospitex-preview-page form:not(#invoiceForm) { display: none !important; }
            ` : ''}`;
        return { style, pageWidth, pageHeight };
    }

    function getStylesForPreview() {
        const links = Array.from(document.querySelectorAll('link[rel="stylesheet"]'))
            .map((link) => `<link rel="stylesheet" href="${link.href}">`)
            .join('');
        const styles = Array.from(document.querySelectorAll('style'))
            .map((style) => style.outerHTML)
            .join('');
        return `${links}${styles}`;
    }

    function updatePreview() {
        syncConditionalFields();
        try {
            const data = selectedOptions();
            const source = selectedRoot().cloneNode(true);
            const previewTitleText = source.querySelector('.print-title, .ph-title, h1, h2')?.textContent.trim() || document.title;
            const previewReferenceText = source.querySelector('[data-print-reference-source]')?.textContent.trim() || '';
            source.querySelectorAll('script, button, nav, form:not(#invoiceForm), [data-print-exclude], .no-print, .hospitex-print-dialog').forEach((node) => node.remove());
            if (data.header && !source.querySelector('[data-print-document-header]') && brandTemplate) {
                const brand = brandTemplate.cloneNode(true);
                brand.hidden = false;
                source.prepend(brand);
            }
            if (data.footer && !source.querySelector('[data-print-document-footer]') && footerTemplate) {
                const footer = footerTemplate.cloneNode(true);
                footer.hidden = false;
                source.append(footer);
            }
            const previewTitle = source.querySelector('[data-print-document-title]');
            if (previewTitle) {
                previewTitle.textContent = previewTitleText;
            }
            const previewReference = source.querySelector('[data-print-reference]');
            if (previewReference) {
                previewReference.textContent = previewReferenceText;
            }
            const previewDate = new Intl.DateTimeFormat(undefined, { dateStyle: 'medium', timeStyle: 'short' }).format(new Date());
            source.querySelectorAll('[data-print-generated-at], [data-print-footer-generated-at]').forEach((node) => {
                node.textContent = data.dateTime ? previewDate : '';
            });
            source.querySelectorAll('[data-print-generated-row]').forEach((node) => {
                node.hidden = !data.dateTime;
            });
            source.querySelectorAll('[data-print-document-header]').forEach((node) => {
                node.style.display = data.header ? 'flex' : 'none';
            });
            source.querySelectorAll('[data-print-document-footer]').forEach((node) => {
                node.style.display = data.footer ? 'flex' : 'none';
            });
            source.querySelectorAll('.hospitex-print-logo, [data-print-logo]').forEach((node) => {
                node.style.display = data.logo ? '' : 'none';
            });
            const page = document.createElement('div');
            page.className = 'hospitex-preview-page';
            page.append(source);
            const { style, pageWidth, pageHeight } = buildPrintStyle(data, true);
            const pageWidthPx = pageWidth * 96 / 25.4;
            const previewScale = Math.min(1, Math.max(0.1, (preview.clientWidth - 48) / pageWidthPx));
            const marginMm = Number.parseFloat(marginsValue(data)) || 0;
            const printableHeight = Math.max(1, pageHeight - marginMm * 2);
            const approximatePages = Math.max(1, Math.ceil(selectedRoot().scrollHeight / (printableHeight * 96 / 25.4)));
            style.textContent += `.hospitex-preview-page { position: relative; --preview-page-height: ${pageHeight}mm; transform: scale(${previewScale}); transform-origin: top center; margin-bottom: ${(pageHeight * 96 / 25.4) * (previewScale - 1)}px !important; border: 1px solid #cbd5e1; } .hospitex-preview-page::after { position: absolute; inset: 0; z-index: 20; pointer-events: none; content: ""; background: repeating-linear-gradient(to bottom, transparent 0, transparent calc(var(--preview-page-height) - 1px), #94a3b8 calc(var(--preview-page-height) - 1px), #94a3b8 var(--preview-page-height)); }`;
            dialog.querySelector('.hospitex-print-preview-label').textContent = `Live preview · page boundaries shown · approximately ${approximatePages} page${approximatePages === 1 ? '' : 's'}; confirm pagination in the printer dialog`;
            const title = document.title.replace(/[&<>"']/g, (character) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
            })[character]);
            preview.srcdoc = `<!doctype html><html><head><meta charset="utf-8"><base href="${location.href}"><title>${title}</title>${getStylesForPreview()}${style.outerHTML}</head><body>${page.outerHTML}</body></html>`;
        } catch (error) {
            preview.srcdoc = `<p style="font:14px sans-serif;color:#b91c1c;padding:1rem">${error.message}</p>`;
        }
    }

    function fillBranding(data) {
        if (!activeRoot) {
            return;
        }
        if (brandTemplate && data.header && !activeRoot.querySelector('[data-print-document-header]')) {
            clonedBrand = brandTemplate.cloneNode(true);
            clonedBrand.hidden = false;
            activeRoot.prepend(clonedBrand);
        }
        if (footerTemplate && data.footer && !activeRoot.querySelector('[data-print-document-footer]')) {
            clonedFooter = footerTemplate.cloneNode(true);
            clonedFooter.hidden = false;
            activeRoot.append(clonedFooter);
        }
        const title = activeRoot.querySelector('[data-print-document-title]');
        if (title) {
            title.textContent = activeRoot.querySelector('.print-title, .ph-title, h1, h2')?.textContent.trim() || document.title;
        }
        const reference = activeRoot.querySelector('[data-print-reference]');
        if (reference) {
            reference.textContent = activeRoot.querySelector('[data-print-reference-source]')?.textContent.trim() || '';
        }
        const generatedAt = new Intl.DateTimeFormat(undefined, { dateStyle: 'medium', timeStyle: 'short' }).format(new Date());
        activeRoot.querySelectorAll('[data-print-generated-at], [data-print-footer-generated-at]').forEach((node) => {
            node.textContent = data.dateTime ? generatedAt : '';
        });
        activeRoot.querySelectorAll('[data-print-generated-row]').forEach((node) => {
            node.hidden = !data.dateTime;
        });
        activeRoot.querySelectorAll('.hospitex-print-logo, [data-print-logo]').forEach((node) => {
            node.style.display = data.logo ? '' : 'none';
        });
    }

    function openSettings() {
        removePrintArtifacts();
        printing = false;
        dialog.showModal();
        updatePreview();
    }

    form.addEventListener('input', updatePreview);
    form.addEventListener('change', updatePreview);
    dialog.querySelector('.hospitex-print-close').addEventListener('click', () => dialog.close());
    dialog.querySelector('[data-print-cancel]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
    dialog.addEventListener('close', () => {
        if (!printing) {
            removePrintArtifacts();
        }
    });
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        try {
            const data = selectedOptions();
            const configured = buildPrintStyle(data);
            activeRoot = selectedRoot();
            fillBranding(data);
            activePrintStyle = configured.style;
            document.body.append(activePrintStyle);
            printing = true;
            dialog.close();
            window.setTimeout(() => nativePrint(), 80);
        } catch (error) {
            window.alert(error.message);
        }
    });
    window.addEventListener('afterprint', () => {
        printing = false;
        removePrintArtifacts();
    });

    document.querySelectorAll('[onclick*="window.print"], [onclick*="printInvoice"], [onclick*="printMaintenanceDetails"]').forEach((button) => {
        button.setAttribute('title', 'Print');
        if (button.tagName === 'BUTTON' && !button.hasAttribute('aria-label')) {
            button.setAttribute('aria-label', 'Print');
        }
    });

    window.print = openSettings;
    window.hospitexPrint = openSettings;
})();
