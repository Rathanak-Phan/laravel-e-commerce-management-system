<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') - {{ config('app.name') }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com?plugins=forms"></script>
<script>
    tailwind.config = {
        theme: { extend: {
            fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
            colors: { brand: { 50:'#eef2ff', 100:'#e0e7ff', 500:'#6366f1', 600:'#4f46e5', 700:'#4338ca', 900:'#312e81' } },
        } },
    };
</script>
<style>
    [x-cloak]{display:none !important}
    input[type=text], input[type=email], input[type=password], input[type=number], input[type=date], select, textarea {
        border-radius: .5rem; border-color: #e5e7eb; font-size: .875rem;
    }
    input:focus, select:focus, textarea:focus { border-color: #6366f1 !important; box-shadow: 0 0 0 3px rgb(99 102 241 / .15) !important; }
    table tbody tr:hover { background: #f9fafb; }
    button, a { transition: all .15s ease; }
    button.bg-indigo-600:hover, a.bg-indigo-600:hover { background-color: #4338ca; box-shadow: 0 4px 12px rgb(79 70 229 / .3); }
</style>
