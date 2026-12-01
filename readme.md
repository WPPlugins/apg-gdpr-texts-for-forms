# APG Textos RGPD para formularios

Contributors: artprojectgroup

Tags: woocommerce, gdpr, contact form 7

Requires at least: 5.0

Tested up to: 7.2
Requires PHP: 7.4

Stable tag: 1.2.1

WC requires at least: 5.6

WC tested up to: 11.2.1
License: GNU General Public License v3 or later

License URI: https://www.gnu.org/licenses/gpl-3.0.html

Añade los textos RGPD en los formularios de WordPress y WooCommerce.

## Description

**APG Textos RGPD para formularios** añade los textos legales para adaptar WordPress y WooCommerce al RGPD.

### Características

- Textos totalmente personalizables.
- Incluye el shortcode [privacy_policy] para añadir el enlace a la página de privacidad configurada en las opciones de Privacidad de WordPress.
- Puedes personalizar la página de privacidad si no la tienes configurada en las opciones de Privacidad de WordPress.
- Incluye el shortcode [apg_rgpd] para poder añadir los textos en cualquier formulario.
- Añade los textos legales en el formulario de comentarios de WordPress.
- Totalmente compatible con Contact Form 7.
- Totalmente compatible con WooCommerce.
- Totalmente compatible con el bloque Finalizar compra del editor de bloques de WordPress.
- Totalmente compatible con WPML.
- Añade los textos legales en el formulario de registro de WooCommerce.
- Añade los textos legales en el formulario de valoración de producto de WooCommerce.
- Añade los textos legales en el formulario de Finalizar compra de WooCommerce.
- Añade un botón para borrar la cuenta en el formulario de Detalles de la cuenta de WooCommerce.
- Valida la aceptación de la privacidad en el servidor y deja constancia de ella en el pedido de WooCommerce.
- Apariencia personalizable del bloque de información: tamaños, color y separación.
- Ayuda contextual dentro del plugin, en la pestaña _Ayuda_ de la pantalla de ajustes, con un panel por cada bloque y enlace a la documentación completa.

### Traducciones

- Español ([**Art Project Group**](https://artprojectgroup.es/)).
- English ([**Art Project Group**](https://artprojectgroup.es/)).

### Soporte técnico

**Art Project Group** te ofrece [**Soporte técnico**](https://artprojectgroup.es/tienda/soporte-tecnico) para configurar o instalar ***APG Textos RGPD para formularios***.

### Origen

**APG Textos RGPD para formularios** ha sido programado para satisfacer nuestras propias necesidades y las de nuestros clientes a la hora de implementar el RGPD en sus sitios web.

### Más información

En nuestro sitio web oficial puedes obtener más información sobre [**APG Textos RGPD para formularios**](https://artprojectgroup.es/plugins-para-wordpress/apg-textos-rgpd-para-formularios).

Tienes la [documentación completa](https://artprojectgroup.es/documentacion/apg-textos-rgpd-para-formularios), con cada ajuste explicado uno a uno.

Y puedes probarlo ya en la [demo](https://demos.artprojectgroup.es/apg-gdpr-texts-for-forms/): un WordPress completo que se abre en tu propio navegador, con el plugin ya instalado y configurado.

### Comentarios

No olvides dejarnos tu comentario en:

- [APG Textos RGPD para formularios](https://artprojectgroup.es/plugins-para-wordpress/apg-textos-rgpd-para-formularios) en Art Project Group.
- [Art Project Group](https://www.facebook.com/artprojectgroup) en Facebook.
- [@artprojectgroup](https://x.com/artprojectgroup) en X.

### Más plugins

Recuerda que puedes encontrar más [plugins para WordPress](https://artprojectgroup.es/plugins-para-wordpress) y más [plugins para WooCommerce](https://artprojectgroup.es/plugins-para-woocommerce) en [Art Project Group](https://artprojectgroup.es) y en nuestro perfil en [WordPress](https://profiles.wordpress.org/artprojectgroup/).

## Instalación

1. Puedes:
 - Subir la carpeta `apg-gdpr-texts-for-forms` al directorio `/wp-content/plugins/` vía FTP. 
 - Subir el archivo ZIP completo vía *Plugins -> Añadir nuevo -> Subir* en el Panel de Administración de tu instalación de WordPress.
 - Buscar **APG Textos RGPD para formularios** en el buscador disponible en *Plugins -> Añadir nuevo* y pulsar el botón *Instalar ahora*.
2. Activar el plugin a través del menú *Plugins* en el Panel de Administración de WordPress.
3. Listo, ahora ya puedes disfrutar de él, y si te gusta y te resulta útil, hacer una [*donación*](https://artprojectgroup.es/tienda/donacion).

## Preguntas frecuentes

### ¿Necesita configuración?

La configuración es muy sencilla ya que sólo tendrás que personalizar los textos que el plugin trae preestablecidos.

## Changelog

### 1.2.1
- Los enlaces a la web, a la documentación, a la donación y al soporte se abren en el idioma de quien mira la pantalla.

### 1.2.0

- Nueva ayuda contextual en la pantalla de ajustes, con un panel por cada bloque y enlace a la documentación completa.
- Corregido: el bloque de información no llegaba a desplegarse en Finalizar compra, porque se abría y se cerraba en el mismo clic.

### 1.1.0

- Añadidas opciones de estilo para el bloque de información RGPD: tamaño de la cabecera, tamaño del texto, color y separación superior, cada medida en la unidad que prefieras (%, px, em, rem...), con una vista previa del CSS que se inyecta.
- El CSS que se inyecta se construye ahora a partir de esas opciones, y los ajustes guardados por versiones anteriores se siguen leyendo igual, así que el bloque se ve exactamente igual hasta que cambies algo.
- Eliminado el editor de código que quedaba en la página de ajustes, que se inicializaba sobre un campo que ya no existía.
- Probado con WordPress 7.2 y WooCommerce 11.1.2.

### 1.0.0

- La aceptación de la privacidad ahora es obligatoria y queda registrada en el pedido en el bloque Finalizar compra, que hasta ahora dejaba hacer pedidos sin ella. El nuevo filtro `apg_rgpd_valida_checkout_bloques` desactiva esa comprobación en servidor en tiendas que cobren con métodos exprés.
- Corregido que el formulario de ajustes vaciaba los campos que no muestra, como la página de Política de Privacidad una vez configurada en WordPress.
- Corregido que el registro de WooCommerce descartaba sus propios errores cuando no se aceptaba el checkbox de privacidad.
- Corregido que los textos RGPD podían imprimir HTML en el bloque Finalizar compra si se guardaban con entidades HTML.
- Corregido que la validación de privacidad en comentarios se podía omitir con un parámetro de la petición.
- Corregido que el atributo `class` del shortcode `[apg_rgpd]` permitía inyectar HTML en la página, al alcance de cualquier usuario que pueda escribir contenido.
- Borrar la cuenta ahora exige sesión activa, y el nuevo filtro `apg_rgpd_reasignar_contenido` permite reasignar el contenido del usuario en lugar de borrarlo.
- El aviso de configuración solo se muestra a quien puede configurar el plugin.
- Declarada la versión mínima de PHP que necesita el plugin.
- Correcciones menores: etiqueta de cierre duplicada, transitorio huérfano al desinstalar, recursos de administración cargados solo en las pantallas del plugin, aviso de obsolescencia en PHP 8.1 o superior en una instalación nueva y el shortcode `[apg_rgpd]` quedándose sin la línea de finalidades con un `type` desconocido.

### 0.9.0

- Añadida opción para mostrar u ocultar el bloque de información RGPD. Si está desactivada, solo se muestra el checkbox de aceptación sin textos, CSS ni JavaScript.
- Corregida la inicialización de Select2 en la página de ajustes: usa SelectWoo si WooCommerce está activo, el Select2 incluido en WordPress si está disponible, o el Select2 4.0.13 incluido localmente como último recurso.

### 0.8.1

- Corregido un conflicto con wpDiscuz omitiendo la inyección y validación de campos RGPD de APG en comentarios cuando se usan los campos de consentimiento de wpDiscuz.

### 0.8.0

- Corrección de pequeños errores.

### 0.7.0

- Corrección de pequeños errores.

### 0.6.0

- Corrección de pequeños errores.
- Añadida opción para seleccionar la página de Política de Privacidad o enlace personalizado en caso de no existir configuración en WordPress.

### 0.5.0

- Añadida compatibilidad completa con WPML.

### 0.4.0

- Corrección de pequeños errores.

### 0.3.0

- Corrección de pequeños errores.

### 0.2.0.1

- Sustitución del shortcode [rgpd] por [apg_rgpd].

### 0.2.0

- Corrección de pequeños errores.
- Actualización de la traducción al español.

### 0.1.0

- Versión inicial.

## Traducciones

- *English*: by [**Art Project Group**](https://artprojectgroup.es/) (default language).
- *Español*: por [**Art Project Group**](https://artprojectgroup.es/).

## Soporte técnico

Dado que **APG Textos RGPD para formularios** es totalmente gratuito, **Art Project Group** sólo proporciona el servicio de [**Soporte técnico**](https://artprojectgroup.es/tienda/soporte-tecnico) previo pago. En ningún caso **Art Project Group** proporciona ningún tipo de soporte técnico gratuito.

## Donación

¿Te ha gustado y te ha resultado útil **APG Textos RGPD para formularios** en tu sitio web? Te agradeceríamos una [pequeña donación](https://artprojectgroup.es/tienda/donacion) que nos ayudará a seguir mejorando este plugin y a crear más plugins totalmente gratuitos para toda la comunidad WordPress.

## Gracias

- A todos los que lo usáis.
- A todos los que ayudáis a mejorarlo.
- A todos los que nos animáis con vuestros comentarios.

¡Muchas gracias a todos!

## Servicios externos

Este plugin se conecta a la API de plugins de WordPress.org para obtener información sobre plugins.

Envía el slug del plugin cuando solicita datos.

Más información: https://wordpress.org/about/privacy/

Este plugin incluye la librería Select2 (versión 4.0.13) de forma local y la utiliza en el panel de administración únicamente cuando WooCommerce no está activo y WordPress no dispone de su propia copia. No se realizan peticiones externas para cargar esta librería.
