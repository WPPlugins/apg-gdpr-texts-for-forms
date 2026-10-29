// Añade los textos RGPD y la casilla de aceptación en Finalizar compra basado en bloques.
//
// La casilla se inserta justo después del bloque de términos y condiciones, encima del botón de
// pago, que es el mismo orden que tiene el checkout clásico. Se inserta DESPUÉS del bloque y no
// dentro de él: si se mete dentro, WooCommerce acaba pintando el error de sus propios términos
// debajo de esta casilla, como si fuera suyo.
//
// El envío se bloquea a través del almacén «wc/store/validation» de WooCommerce, que es el
// mecanismo que usan sus propios campos, en lugar de interceptar el clic del botón de pago: así
// no se estorba a sus manejadores. Y como una validación en el navegador siempre se puede
// esquivar, el consentimiento se comprueba además en el servidor, en
// apg_rgpd_valida_checkout_bloques().
jQuery(document).ready(function ($) {
    if (typeof apg_rgpd === 'undefined' || !apg_rgpd.html) {
        return;
    }

    const CLAVE = 'apg-rgpd/acepta';

    function apg_rgpd_datos() {
        return window.wp && wp.data && typeof wp.data.dispatch === 'function' ? wp.data : null;
    }

    // Publica la aceptación en el almacén del checkout, de donde WooCommerce la recoge para
    // enviarla en el POST del pedido. setExtensionData() existe desde WooCommerce 9.9; antes se
    // llamaba __internalSetExtensionData().
    function apg_rgpd_publica(acepta) {
        const datos = apg_rgpd_datos();
        if (!datos) {
            return;
        }

        const almacen = datos.dispatch('wc/store/checkout');
        if (!almacen) {
            return;
        }

        const publica = almacen.setExtensionData || almacen.__internalSetExtensionData;
        if (typeof publica === 'function') {
            publica.call(almacen, 'apg-rgpd', { acepta: !!acepta });
        }
    }

    // Registra o retira el error de validación. Mientras el error exista, el checkout no deja
    // hacer el pedido; se marca como oculto para que no salga en rojo hasta que el cliente
    // intente pagar, igual que hacen los campos propios de WooCommerce.
    function apg_rgpd_valida(oculto) {
        const datos = apg_rgpd_datos();
        if (!datos) {
            return;
        }

        const almacen = datos.dispatch('wc/store/validation');
        if (!almacen) {
            return;
        }

        // Si la casilla no está en el DOM no se registra el error: dejaría el pedido bloqueado
        // sin nada que el cliente pueda marcar. En ese caso la comprobación del servidor es la
        // que responde, con su propio mensaje.
        const casilla = $('#privacy_policy_checkbox');

        if (!casilla.length || casilla.is(':checked')) {
            almacen.clearValidationError(CLAVE);
            return;
        }

        almacen.setValidationErrors({
            [CLAVE]: {
                message: apg_rgpd.validacion,
                hidden: false !== oculto
            }
        });
    }

    // Pinta el mensaje junto a la casilla. WooCommerce no puede hacerlo por nosotros porque esta
    // casilla no es uno de sus componentes, así que se replica su marcado de error.
    function apg_rgpd_pinta_error(visible) {
        const contenedor = $('#privacy-policy-checkbox');
        if (!contenedor.length) {
            return;
        }

        contenedor.toggleClass('has-error', visible);
        $('#privacy_policy_checkbox').attr('aria-invalid', visible ? 'true' : 'false');

        const existente = $('#apg-rgpd-error');

        if (!visible) {
            existente.remove();
            return;
        }

        if (!existente.length) {
            contenedor.after('<div id="apg-rgpd-error" class="wc-block-components-validation-error" role="alert"><p>' + apg_rgpd.validacion + '</p></div>');
        }
    }

    // Inserta los textos y la casilla. Es idempotente: si la casilla ya está en el DOM no hace
    // nada, así que se puede llamar tantas veces como haga falta sin duplicarla.
    function apg_rgpd_inserta() {
        if ($('#privacy_policy_checkbox').length) {
            return true;
        }

        const terminos = $('.wp-block-woocommerce-checkout-terms-block');
        if (terminos.length) {
            terminos.after(apg_rgpd.html);
        } else {
            // Ancla de reserva, por si el comerciante ha quitado el bloque de términos de su
            // plantilla: sin ella no habría forma de aceptar y no se podría comprar.
            const acciones = $('.wp-block-woocommerce-checkout-actions-block, .wc-block-checkout__actions').first();
            if (!acciones.length) {
                return false;
            }
            acciones.before(apg_rgpd.html);
        }

        // Si una recarga del checkout ha repuesto la casilla, el almacén puede seguir guardando
        // la aceptación anterior: se vuelve a publicar el estado real de la casilla.
        apg_rgpd_publica($('#privacy_policy_checkbox').is(':checked'));
        apg_rgpd_valida();

        return true;
    }

    // Manejadores delegados en document, para que sigan funcionando cuando el checkout de
    // bloques vuelve a pintar sus secciones.
    $(document).on('change', '#privacy_policy_checkbox', function () {
        apg_rgpd_publica($(this).is(':checked'));
        apg_rgpd_valida();
    });

    // No se llama a preventDefault(): el almacén de validación ya impide el envío. Esto sólo
    // destapa el mensaje, para no depender de que showAllValidationErrors() de WooCommerce
    // alcance también a los errores registrados por terceros.
    $(document).on('click', '.wc-block-components-checkout-place-order-button', function () {
        apg_rgpd_valida(false);
    });

    // El desplegable del bloque no se engancha aquí: lo lleva el script general, que ya va
    // delegado en document y por tanto sobrevive igual a los repintados del checkout. Este
    // fichero se carga también en el checkout clásico, así que un manejador propio acababa
    // siendo el segundo sobre la misma cabecera y el bloque se abría y se cerraba de un clic.

    apg_rgpd_inserta();

    // El almacén de validación es la única fuente de verdad del mensaje: aquí sólo se refleja en
    // el DOM cuando el error deja de estar oculto. Se comprueba el cambio de estado antes de
    // tocar el DOM porque wp.data.subscribe() se dispara con mucha frecuencia.
    const datos = apg_rgpd_datos();
    if (datos && typeof datos.subscribe === 'function') {
        let mostrado = null;

        datos.subscribe(function () {
            const selector = datos.select('wc/store/validation');
            if (!selector || typeof selector.getValidationError !== 'function') {
                return;
            }

            const error = selector.getValidationError(CLAVE);
            const visible = !!error && !error.hidden;

            if (visible !== mostrado) {
                mostrado = visible;
                apg_rgpd_pinta_error(visible);
            }
        });
    }

    // El checkout de bloques monta y repinta sus secciones de forma asíncrona, así que se observa
    // el DOM para insertar cuando aparezca el ancla y para reponer si una recarga lo elimina. No
    // puede entrar en bucle porque apg_rgpd_inserta() no hace nada si la casilla ya está.
    const observer = new MutationObserver(function () {
        apg_rgpd_inserta();
    });

    observer.observe(document.body, { childList: true, subtree: true });
});
