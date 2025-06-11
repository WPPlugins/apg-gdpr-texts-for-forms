//Añade el checkbox
jQuery(document).ready(function ($) {
    const styleRGPD = document.createElement('style');
    styleRGPD.appendChild(document.createTextNode(`
        .RGPD {
            margin-top: 16px;
        }
    `));
    document.head.appendChild(styleRGPD);

    // Inserta el checkbox RGPD cuando cargue el bloque de términos
    let checkInterval_rgpd = setInterval(function () {
        const termsBlock = $(".wp-block-woocommerce-checkout-terms-block");
        if (termsBlock.length && typeof apg_rgpd !== 'undefined') {
            if (!$('#privacy_policy_checkbox').length) {
                $('.wp-block-woocommerce-checkout-terms-block .wc-block-components-checkbox').after(apg_rgpd.html);
            }

            $(document).on('change', '#privacy_policy_checkbox', function () {
                const isChecked = $(this).is(':checked');
                const wrapper = document.getElementById('privacy-policy-checkbox'); // el DIV que envuelve al checkbox
                if (wrapper) {
                    wrapper.classList.toggle('has-error', !isChecked);
                }
                $(this).attr('aria-invalid', !isChecked);
            });
            
            $(document).on('change', '#terms-and-conditions', function () {
                const isChecked = $(this).is(':checked');
                const wrapper = this.closest('.wc-block-components-checkbox');
                if (wrapper) {
                    wrapper.classList.toggle('has-error', !isChecked);
                }
                $(this).attr('aria-invalid', !isChecked);
            });
            $('p.checkout').off('click').on('click', function () {
                $('ul.checkout').toggle();
                $('p.checkout').html($('ul.checkout').is(':visible') ? apg_rgpd.cabecera + ' <span>(-)</span>' : apg_rgpd.cabecera + ' <span>(+)</span>');
            });

            clearInterval(checkInterval_rgpd);
        }
    }, 500);

    // Observa el DOM y engancha el botón correctamente
    const observer = new MutationObserver(() => {
        const btn = document.querySelector('.wc-block-components-checkout-place-order-button');
        if (btn && !btn.classList.contains('apg-validando')) {
            btn.classList.add('apg-validando');

            btn.addEventListener('click', function (e) {
                let errores = 0;

                // Términos (Woo Blocks nativo)
                const wcTermsCheckbox = document.querySelector('input#terms-and-conditions');
                const wcTermsWrapper = wcTermsCheckbox?.closest('.wc-block-components-checkbox');

                if (!wcTermsCheckbox || !wcTermsCheckbox.checked) {
                    errores++;
                    wcTermsCheckbox?.setAttribute('aria-invalid', 'true');
                    wcTermsWrapper?.classList.add('has-error');
                    wcTermsCheckbox?.focus();
                } else {
                    wcTermsCheckbox?.removeAttribute('aria-invalid');
                    wcTermsWrapper?.classList.remove('has-error');
                }

                // RGPD (personalizado)
                const rgpdCheckbox = document.getElementById('privacy_policy_checkbox');
                const rgpdWrapper = document.getElementById('privacy-policy-checkbox');
                if (!rgpdCheckbox || !rgpdCheckbox.checked) {
                    errores++;
                    rgpdCheckbox?.setAttribute('aria-invalid', 'true');
                    rgpdWrapper?.classList.add('has-error');
                    rgpdCheckbox?.focus();
                } else {
                    rgpdCheckbox?.removeAttribute('aria-invalid');
                    rgpdWrapper?.classList.remove('has-error');
                }

                if (errores > 0) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                }
            });
        }
    });

    observer.observe(document.body, { childList: true, subtree: true });
});
            