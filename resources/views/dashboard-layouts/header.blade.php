<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>

    <!-- Tailwind CDN -->
    <script>
      // Optional: extend Tailwind config via CDN before tailwind loads
      window.tailwind = {
        config: {
          theme: {
            extend: {
              colors: {
                brand: '#2563eb'
              }
            }
          }
        }
      }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- small custom styles because CDN-only -->
    <style>
      /* keep transitions smooth for width changes */
      #sidebar { transition: width .18s ease, transform .18s ease; }
      /* when sidebar collapsed we want mainWrapper padding-left updated */
      @media (min-width: 768px) {
        .pl-sidebar-expanded { padding-left: 16rem /* 64 */; }
        .pl-sidebar-collapsed { padding-left: 5rem /* 20 */; }
      }
      /* tooltip style for collapsed icons (floating) */
      .sidebar-tooltip {
        position: fixed;
        left: 5.25rem; /* slightly right of collapsed sidebar */
        background: white;
        color: #0f172a;
        padding: 0.35rem 0.6rem;
        border-radius: 0.375rem;
        box-shadow: 0 6px 18px rgba(2,6,23,0.12);
        font-size: 0.8125rem;
        z-index: 60;
        pointer-events: none;
        transform: translateY(-50%);
      }
    </style>

    @stack('styles')
</head>