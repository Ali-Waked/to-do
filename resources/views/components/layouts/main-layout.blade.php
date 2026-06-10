<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Add Task - TaskFlow</title>
    <!-- Geist Typography (Primary Font) -->
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&amp;display=swap" rel="stylesheet" />
    <!-- Material Symbols Outlined -->
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-error-container": "#93000a",
                        "on-tertiary": "#ffffff",
                        "secondary-container": "#6063ee",
                        "on-tertiary-container": "#fffbff",
                        "inverse-surface": "#2d3133",
                        "error-container": "#ffdad6",
                        "surface": "#f7f9fb",
                        "surface-bright": "#f7f9fb",
                        "surface-tint": "#006a61",
                        "on-secondary-container": "#fffbff",
                        "primary-fixed": "#89f5e7",
                        "on-primary-fixed-variant": "#005049",
                        "on-primary": "#ffffff",
                        "surface-container-highest": "#e0e3e5",
                        "secondary-fixed-dim": "#c0c1ff",
                        "on-surface": "#191c1e",
                        "on-secondary-fixed": "#07006c",
                        "on-surface-variant": "#3d4947",
                        "on-background": "#191c1e",
                        "surface-dim": "#d8dadc",
                        "surface-container-low": "#f2f4f6",
                        "on-primary-container": "#f4fffc",
                        "outline-variant": "#bcc9c6",
                        "on-tertiary-fixed": "#370e00",
                        "primary-container": "#008378",
                        "tertiary-fixed-dim": "#ffb59a",
                        "surface-container-high": "#e6e8ea",
                        "on-primary-fixed": "#00201d",
                        "on-error": "#ffffff",
                        "outline": "#6d7a77",
                        "inverse-primary": "#6bd8cb",
                        "surface-variant": "#e0e3e5",
                        "error": "#ba1a1a",
                        "surface-container": "#eceef0",
                        "secondary-fixed": "#e1e0ff",
                        "on-secondary": "#ffffff",
                        "on-secondary-fixed-variant": "#2f2ebe",
                        "background": "#f7f9fb",
                        "secondary": "#4648d4",
                        "tertiary": "#924628",
                        "primary": "#00685f",
                        "on-tertiary-fixed-variant": "#773215",
                        "tertiary-container": "#b05e3d",
                        "inverse-on-surface": "#eff1f3",
                        "tertiary-fixed": "#ffdbce",
                        "surface-container-lowest": "#ffffff",
                        "primary-fixed-dim": "#6bd8cb"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "margin-mobile": "16px",
                        "container-max": "1200px",
                        "xs": "4px",
                        "gutter": "24px",
                        "sm": "12px",
                        "base": "8px",
                        "lg": "40px",
                        "xl": "64px",
                        "md": "24px"
                    },
                    "fontFamily": {
                        "headline-lg": ["Geist"],
                        "body-md": ["Geist"],
                        "headline-lg-mobile": ["Geist"],
                        "body-lg": ["Geist"],
                        "label-sm": ["Geist"],
                        "headline-md": ["Geist"]
                    },
                    "fontSize": {
                        "headline-lg": ["32px", {
                            "lineHeight": "1.2",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "600"
                        }],
                        "body-md": ["14px", {
                            "lineHeight": "1.5",
                            "fontWeight": "400"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "1.2",
                            "fontWeight": "600"
                        }],
                        "body-lg": ["16px", {
                            "lineHeight": "1.6",
                            "fontWeight": "400"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "1",
                            "letterSpacing": "0.05em",
                            "fontWeight": "500"
                        }],
                        "headline-md": ["20px", {
                            "lineHeight": "1.4",
                            "fontWeight": "500"
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Geist', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .task-input-focus:focus-within {
            border-bottom-color: #00685f;
            transition: border-color 0.3s ease;
        }

        /* Custom Checkbox as circle */
        .custom-checkbox {
            appearance: none;
            width: 20px;
            height: 20px;
            border: 2px solid #6d7a77;
            border-radius: 50%;
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
        }

        .custom-checkbox:checked {
            background-color: #00685f;
            border-color: #00685f;
        }

        .custom-checkbox:checked::after {
            content: "check";
            font-family: 'Material Symbols Outlined';
            font-size: 14px;
            color: white;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
    </style>
</head>

<body class="bg-surface text-on-surface">
    <!-- Top Navigation for Mobile (Controlled by JSON) -->


    <div class="flex min-h-screen">
        <!-- SideNavBar (Authority: JSON & Contextual Active State) -->
        <!-- Since we are in "Add Task", the "Tasks" tab is active -->
        <aside
            class="hidden md:flex flex-col h-screen fixed left-0 top-0 border-r border-outline-variant bg-surface-container-low w-64 shadow-sm">
            <div class="p-md">
                <span class="font-headline-md text-headline-md font-black text-primary">TaskFlow</span>
                <p class="font-body-md text-body-md text-on-surface-variant opacity-70 mt-xs">Stay productive</p>
            </div>
            @php
                $navItems = [
                    [
                        'label' => 'Dashboard',
                        'route' => 'dashboard',
                        'icon' => 'dashboard',
                    ],
                    [
                        'label' => 'Tasks',
                        'route' => 'tasks.index',
                        'icon' => 'checklist',
                    ],
                    [
                        'label' => 'Categories',
                        'route' => 'categories.index',
                        'icon' => 'category',
                    ],
                    // [
                    //     'label' => 'Archive',
                    //     'route' => '#',
                    //     'icon' => 'archive',
                    // ],
                ];
            @endphp
            <nav class="flex-1 px-sm space-y-xs mt-md">

                @foreach ($navItems as $item)
                    @php
                        $isActive = request()->routeIs($item['route']);
                    @endphp

                    <x-nav-item :route="route($item['route'])" :icon="$item['icon']" :active="request()->routeIs($item['route'])">
                        {{ $item['label'] }}
                    </x-nav-item>
                @endforeach

            </nav>
            <div class="p-md border-t border-outline-variant">
                <a class="flex items-center gap-base px-md py-sm text-on-surface-variant hover:bg-surface-container-high"
                    href="#">
                    <span class="material-symbols-outlined">settings</span>
                    <span class="font-body-md text-body-md">Settings</span>
                </a>
                <a class="flex items-center gap-base px-md py-sm text-on-surface-variant hover:bg-surface-container-high"
                    href="#">
                    <span class="material-symbols-outlined">help</span>
                    <span class="font-body-md text-body-md">Help</span>
                </a>
            </div>
        </aside>
        <main class="w-full md:ml-64 p-gutter pb-24 md:pb-gutter">
            <header
                class="sticky -mt-6 top-0 z-30 bg-surface flex items-center justify-between w-full px-gutter h-20 border-b border-outline-variant mb-4">
                <div class="flex items-center gap-md">
                    <h1 class="font-headline-md text-headline-md font-bold text-primary">{{ $pageName ?? 'Dashboard' }}
                    </h1>{{ $search ?? '' }}

                </div>
                <div class="flex items-center gap-base">
                    <a href="{{ route('tasks.create') }}"
                        class="bg-primary text-on-primary px-4 py-2 rounded-full font-bold flex items-center gap-2 hover:opacity-90 transition-opacity">
                        <span class="material-symbols-outlined">add</span>
                        <span class="text-body-md">Add Task</span>
                    </a>
                    <button class="p-2 hover:bg-surface-container-low rounded-full transition-colors">
                        <span class="material-symbols-outlined text-on-surface-variant">notifications</span>
                    </button>
                    <img alt="User Profile" class="w-8 h-8 rounded-full border border-outline-variant"
                        data-alt="A professional headshot of a friendly user for a task management application, lit with soft natural studio lighting against a clean, neutral background. The style is minimalist and high-quality, reflecting the productivity-focused brand identity of the app. The image conveys trust and efficiency within a modern digital workspace context."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBb3RI9pZ3xRasHCfhtNVwHOPFApCS_PmT80Q-_JnPx8cxdmCKQl7zyqN26nd7o3-Vy-mI4tuEFGA_Ipqm-vS59H2a8Taz5feMW32MwBpx9aBkd7sWK9RHGrjPBe4tR0L2r7NU9jgn3EdkYeDy9-vvi3CuOxiN5hBJ53a2rL3f6ElfrHivfNuY6F7ewvUV30lBt454OicCD55gRDqZhx5L-Q-LEx6HUcwHZO9yruqt6w4lvGjxRAtrcyB54wuA6L7ybSiMK2_R3OqA" />
                </div>
            </header>
            {{ $slot }}
        </main>
        <nav
            class="fixed bottom-0 left-0 w-full z-50 flex md:hidden justify-around items-center px-4 py-3 bg-surface border-t border-outline-variant rounded-t-xl shadow-lg">
            <a class="flex flex-col items-center justify-center text-on-surface-variant" href="#">
                <span class="material-symbols-outlined">home</span>
                <span class="font-label-sm text-label-sm mt-1">Home</span>
            </a>
            <a class="flex flex-col items-center justify-center text-primary font-bold" href="#">
                <span class="material-symbols-outlined">list_alt</span>
                <span class="font-label-sm text-label-sm mt-1">List</span>
            </a>
            <a class="flex flex-col items-center justify-center text-on-surface-variant" href="#">
                <span class="material-symbols-outlined">search</span>
                <span class="font-label-sm text-label-sm mt-1">Search</span>
            </a>
            <a class="flex flex-col items-center justify-center text-on-surface-variant" href="#">
                <span class="material-symbols-outlined">settings</span>
                <span class="font-label-sm text-label-sm mt-1">Settings</span>
            </a>
        </nav>
    </div>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Micro-interaction script -->
    <script>
        document.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key === 'Enter') {
                document.querySelector('form').submit();
            }
        });

        // Add subtask functionality simulation
        const addBtn = document.querySelector('h3 button');
        const list = document.getElementById('subtask-list');

        addBtn.addEventListener('click', () => {
            const div = document.createElement('div');
            div.className = 'flex items-center gap-md group animate-in slide-in-from-left duration-300';
            div.innerHTML = `
                <input type="checkbox" class="custom-checkbox">
                <input type="text" placeholder="New sub-task..." class="flex-1 bg-transparent border-0 focus:ring-0 font-body-md text-body-md px-0 py-xs" autoFocus>
                <button type="button" class="opacity-0 group-hover:opacity-100 transition-opacity text-outline hover:text-error" onclick="this.parentElement.remove()">
                    <span class="material-symbols-outlined">delete</span>
                </button>
            `;
            list.appendChild(div);
            div.querySelector('input[type="text"]').focus();
        });
    </script>
    {{ $script ?? '' }}

</body>

</html>
