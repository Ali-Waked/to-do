<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{$title}}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&amp;display=swap" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        body {
            font-family: 'Geist', sans-serif;
            background-color: #f7f9fb;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        }

        input:focus+label,
        input:not(:placeholder-shown)+label {
            transform: translateY(-20px) scale(0.85);
            color: #00685f;
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-error-container": "#93000a",
                        "secondary-fixed": "#e1e0ff",
                        "surface-dim": "#d8dadc",
                        "on-secondary-container": "#fffbff",
                        "primary-container": "#008378",
                        "surface-variant": "#e0e3e5",
                        "tertiary-fixed-dim": "#ffb59a",
                        "surface-bright": "#f7f9fb",
                        "tertiary": "#924628",
                        "inverse-primary": "#6bd8cb",
                        "surface-container": "#eceef0",
                        "surface": "#f7f9fb",
                        "secondary": "#4648d4",
                        "on-secondary-fixed": "#07006c",
                        "primary-fixed-dim": "#6bd8cb",
                        "outline-variant": "#bcc9c6",
                        "tertiary-fixed": "#ffdbce",
                        "on-tertiary-fixed": "#370e00",
                        "on-primary-fixed-variant": "#005049",
                        "on-error": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "inverse-on-surface": "#eff1f3",
                        "outline": "#6d7a77",
                        "surface-container-low": "#f2f4f6",
                        "inverse-surface": "#2d3133",
                        "tertiary-container": "#b05e3d",
                        "error": "#ba1a1a",
                        "error-container": "#ffdad6",
                        "background": "#f7f9fb",
                        "on-surface-variant": "#3d4947",
                        "on-tertiary": "#ffffff",
                        "primary-fixed": "#89f5e7",
                        "surface-container-high": "#e6e8ea",
                        "on-secondary": "#ffffff",
                        "on-surface": "#191c1e",
                        "on-tertiary-fixed-variant": "#773215",
                        "secondary-fixed-dim": "#c0c1ff",
                        "secondary-container": "#6063ee",
                        "on-tertiary-container": "#fffbff",
                        "on-secondary-fixed-variant": "#2f2ebe",
                        "primary": "#00685f",
                        "on-primary-fixed": "#00201d",
                        "on-primary-container": "#f4fffc",
                        "on-primary": "#ffffff",
                        "surface-tint": "#006a61",
                        "surface-container-highest": "#e0e3e5",
                        "on-background": "#191c1e"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "lg": "40px",
                        "base": "8px",
                        "md": "24px",
                        "gutter": "24px",
                        "sm": "12px",
                        "xl": "64px",
                        "margin-mobile": "16px",
                        "container-max": "1200px",
                        "xs": "4px"
                    },
                    "fontFamily": {
                        "headline-md": ["Geist"],
                        "body-md": ["Geist"],
                        "body-lg": ["Geist"],
                        "label-sm": ["Geist"],
                        "headline-lg-mobile": ["Geist"],
                        "headline-lg": ["Geist"]
                    },
                    "fontSize": {
                        "headline-md": ["20px", { "lineHeight": "1.4", "fontWeight": "500" }],
                        "body-md": ["14px", { "lineHeight": "1.5", "fontWeight": "400" }],
                        "body-lg": ["16px", { "lineHeight": "1.6", "fontWeight": "400" }],
                        "label-sm": ["12px", { "lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "500" }],
                        "headline-lg-mobile": ["24px", { "lineHeight": "1.2", "fontWeight": "600" }],
                        "headline-lg": ["32px", { "lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "600" }]
                    }
                },
            },
        }
    </script>
</head>

<body class="bg-background min-h-screen flex flex-col items-center justify-center p-gutter relative max-w-screen overflow-x-hidden">
    <!-- Background Accents -->
    <div class="absolute top-[-10%] left-[-5%] w-[40%] h-[40%] bg-primary-fixed opacity-10 rounded-full blur-[100px]">
    </div>
    <!-- <div class="absolute bottom-[-10%] right-[-5%] w-[40%] h-[40%] bg-secondary opacity-5 rounded-full blur-[120px]">
    </div> -->
    {{ $slot }}
    <!-- Footer Decoration / Branding -->
    <!-- <footer class="relative bottom-0 bg-gray-600 left-0 w-full flex justify-center opacity-30 py-8">
        <p class="font-label-sm text-label-sm text-on-surface-variant text-white">© 2024 TaskFlow Productivity Inc.</p>
    </footer> -->
      <script>
        let isLogin = true;

        function togglePasswordVisibility() {
            const passInput = document.getElementById('password');
            const icon = document.getElementById('pass-icon');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                icon.innerText = 'visibility_off';
            } else {
                passInput.type = 'password';
                icon.innerText = 'visibility';
            }
        }

        function toggleAuthMode() {
            const header = document.getElementById('login-header');
            const submitBtn = document.querySelector('button[type="submit"]');
            const toggleBtn = document.querySelector('#toggle-text button');
            const toggleInfo = document.querySelector('#toggle-text');

            isLogin = !isLogin;

            if (!isLogin) {
                header.innerHTML = `
                    <h2 class="font-headline-lg text-headline-lg text-on-surface mb-xs">Create account</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">Start your productivity journey today</p>
                `;
                submitBtn.innerText = 'Register';
                toggleInfo.innerHTML = `Already have an account? <button onclick="toggleAuthMode()" class="text-primary font-bold hover:underline cursor-pointer">Log In</button>`;
            } else {
                header.innerHTML = `
                    <h2 class="font-headline-lg text-headline-lg text-on-surface mb-xs">Welcome back</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">Enter your credentials to continue</p>
                `;
                submitBtn.innerText = 'Log In';
                toggleInfo.innerHTML = `Don't have an account? <button onclick="toggleAuthMode()" class="text-primary font-bold hover:underline cursor-pointer">Register here</button>`;
            }
        }
    </script>
</body>

</html>