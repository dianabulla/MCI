# Sesión en iPhone

Safari en iPhone devolvía al login a los pocos segundos, sin cerrar el navegador y sin que el sistema tuviera una regla para expulsar celulares.

## Qué pasaba

No hay un control de “un solo dispositivo” ni un corte por inactividad. El tiempo de inactividad está en cero. La sesión solo se borra al pulsar Salir, al entrar a Mi cuenta si esa cuenta ya no existe, o al usar Cambiar cuenta.

En el iPhone el corte era la cookie:

1. Al entrar, el servidor responde y enseguida redirige a la siguiente pantalla.
2. Esa respuesta llevaba `Expires` en 1981 (el limitador de caché de la sesión de PHP) y, en páginas ya autenticadas, `Expires: 0`. Safari no guarda la cookie de sesión cuando la respuesta trae una fecha vencida. El siguiente salto llega sin sesión y vuelve al login.
3. La cookie solo valía para la ruta `/public/`. Si el teléfono abría la dirección principal del sitio, el salto siguiente no la enviaba.

En computador Chrome conserva esa cookie, por eso el mismo ingreso sí quedaba.

## Qué quedó

En `app/Helpers/SessionManager.php` y `public/index.php`:

- La cookie dura 30 días (`Max-Age=2592000`) y se renueva en cada visita.
- Vale para todo el sitio (`path=/`). Las cookies viejas de `/public/` se borran.
- PHP ya no envía `Expires` en 1981 junto con la cookie (`session_cache_limiter('')`).
- Las páginas autenticadas siguen con `Cache-Control: no-store`, sin `Expires: 0`.

Publicado en producción el 7 de diciembre de 2026. Quien ya tenía la cookie vieja en el iPhone debe iniciar sesión una vez más para que Safari guarde esta.
