# Etapa 1 — Layout administrativo (TailAdmin + Inertia)

## Qué se construyó

Un panel con **sidebar**, **header** y **área de contenido**, con el estilo de
TailAdmin, que funciona en escritorio y en móvil. La navegación entre páginas
React usa el `Link` de Inertia. El login (Blade) no se tocó.

## Archivos

| Archivo | Función |
|---|---|
| `routes/web.php` | Nueva ruta `GET /panel` con nombre `panel`. |
| `app/Http/Controllers/PanelController.php` | Exige sesión (`auth`) y email verificado (`verified`). Llama a `Inertia::render('Panel/Inicio')`. |
| `resources/views/layouts/inertia.blade.php` | HTML base de todas las páginas Inertia. Carga `admin.css` y `inertia.tsx`. Se le quitó el header de CashTrackr. |
| `resources/js/inertia.tsx` | Arranca React/Inertia y busca las páginas en `resources/js/pages`. |
| `resources/js/pages/Panel/Inicio.tsx` | Página de inicio del panel. |
| `resources/js/layouts/AdminLayout.tsx` | Estructura sidebar + header + contenido. Guarda el estado del menú (colapsado o abierto en móvil). |
| `resources/js/layouts/admin/Sidebar.tsx` | Dibuja el menú lateral y marca la opción activa. |
| `resources/js/layouts/admin/navigation.tsx` | **Lista de opciones del menú.** Para agregar una opción, se edita solo este archivo. |
| `resources/js/layouts/admin/Header.tsx` | Barra superior: botón de menú, título y menú del usuario. |
| `resources/js/layouts/admin/UserMenu.tsx` | Nombre y email del usuario, enlaces y "Cerrar sesión". |
| `resources/js/layouts/AppLayout.tsx` | Layout viejo. Ahora envuelve en `AdminLayout`, así las páginas existentes se ven en el panel nuevo. |
| `resources/js/icons/*` | 8 iconos copiados de TailAdmin. |
| `resources/css/admin.css` | Estilos de TailAdmin: fuente, colores `brand` y clases `menu-item-*`. Solo se usa en páginas Inertia. |
| `vite.config.ts` | Agrega `admin.css` a las entradas que compila Vite. |
| `tests/Feature/PanelTest.php` | Prueba que un visitante va al login, un usuario sin verificar a la verificación y un usuario verificado ve `Panel/Inicio`. |

## El recorrido completo de una visita a `/panel`

```
Navegador  GET /panel
   │
   ▼
1. routes/web.php
   Route::get('/panel', [PanelController::class, 'index'])->name('panel');
   │
   ▼
2. Middleware (atributos #[Middleware] del controlador)
   auth      → si no hay sesión, redirige a /auth/login (Blade)
   verified  → si el email no está verificado, redirige a /email/verify
   HandleInertiaRequests → agrega datos compartidos: user, flash, auth
   │
   ▼
3. PanelController::index()
   return Inertia::render('Panel/Inicio', ['fecha' => ...]);
   │
   ▼
4. Inertia (Laravel)
   - Primera visita: responde HTML usando layouts/inertia.blade.php,
     con los datos de la página dentro de <x-inertia::app />.
   - Visitas siguientes (clic en un Link): responde solo JSON
     {component: 'Panel/Inicio', props: {...}} sin recargar la página.
   │
   ▼
5. resources/js/inertia.tsx
   Busca el archivo pages/Panel/Inicio.tsx y lo monta con sus props.
   │
   ▼
6. pages/Panel/Inicio.tsx
   Recibe { fecha } como prop y lee "user" con usePage().props.
   Devuelve <AdminLayout title="Inicio"> ...contenido... </AdminLayout>
   │
   ▼
7. layouts/AdminLayout.tsx
   Dibuja <Sidebar/> + <Header/> + <main>{contenido}</main>
   │
   ▼
8. Visualización: admin.css (Tailwind + estilos TailAdmin) da el aspecto final.
```

## Reglas para recordar

- **Página React/Inertia** → en el menú `inertia: true` (usa `<Link>`, no recarga).
- **Página Blade** (login, presupuestos) → `inertia: false` (usa `<a>`, recarga
  completa). Inertia no puede mostrar una vista Blade.
- **Cerrar sesión** usa un `<form method="POST">` normal hacia `logout.store`,
  porque al salir Laravel redirige al login, que es Blade.
- La lógica de negocio queda en Laravel (controladores). React solo muestra
  lo que el controlador le envía como props.

## Cómo agregar una página nueva al panel

1. Ruta en `routes/web.php` con `->name('mi-ruta')`.
2. Método del controlador que devuelva `Inertia::render('Carpeta/MiPagina', [...])`.
3. Archivo `resources/js/pages/Carpeta/MiPagina.tsx` que use `<AdminLayout title="...">`.
4. Opción en `resources/js/layouts/admin/navigation.tsx`.
