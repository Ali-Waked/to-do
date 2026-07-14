<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ config('email.brand.name', config('app.name')) }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <style>
        :root {
            --primary: {{ config('email.colors.primary', '#00685f') }};
            --primary-light: {{ config('email.colors.primary_light', '#9cf2e0') }};
            --primary-dark: {{ config('email.colors.primary_dark', '#004d44') }};
            --surface: {{ config('email.colors.surface', '#f8faf6') }};
            --surface-container: {{ config('email.colors.surface_container', '#eceee9') }};
            --surface-container-low: {{ config('email.colors.surface_container_low', '#f2f4f0') }};
            --surface-container-lowest: {{ config('email.colors.surface_container_lowest', '#ffffff') }};
            --on-surface: {{ config('email.colors.on_surface', '#191c1b') }};
            --on-surface-variant: {{ config('email.colors.on_surface_variant', '#3f4946') }};
            --outline: {{ config('email.colors.outline', '#6f7976') }};
            --outline-variant: {{ config('email.colors.outline_variant', '#bfc9c5') }};
            --success: {{ config('email.colors.success', '#2e7d32') }};
            --success-bg: {{ config('email.colors.success_bg', '#e8f5e9') }};
            --warning: {{ config('email.colors.warning', '#e65100') }};
            --warning-bg: {{ config('email.colors.warning_bg', '#fff3e0') }};
            --error: {{ config('email.colors.error', '#ba1a1a') }};
            --error-bg: {{ config('email.colors.error_bg', '#ffdad6') }};
            --info: {{ config('email.colors.info', '#1565c0') }};
            --info-bg: {{ config('email.colors.info_bg', '#e3f2fd') }};
        }

        body {
            margin: 0;
            padding: 0;
            width: 100% !important;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            background-color: var(--surface);
            font-family: {{ config('email.font.family') }};
        }

        table {
            border-spacing: 0;
            border-collapse: collapse;
        }

        td {
            padding: 0;
        }

        img {
            border: 0;
            -ms-interpolation-mode: bicubic;
        }

        a {
            color: var(--primary);
            text-decoration: none;
        }

        .wrapper {
            width: 100%;
            table-layout: fixed;
            -webkit-background-size: 100% 100%;
            background-size: 100% 100%;
            background-color: var(--surface);
        }

        .content {
            max-width: {{ config('email.defaults.max_width', '600px') }};
            margin: 0 auto;
        }

        .header {
            padding: 32px 24px 24px;
            text-align: center;
        }

        .logo {
            font-size: {{ config('email.font.size_title', '24px') }};
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .logo-img {
            height: 40px;
            width: auto;
        }

        .body {
            padding: 0 24px;
        }

        .inner-body {
            width: 100%;
            background-color: var(--surface-container-lowest);
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--outline-variant);
        }

        .content-cell {
            padding: 32px;
            color: var(--on-surface);
            font-family: {{ config('email.font.family') }};
            font-size: {{ config('email.font.size_body', '15px') }};
            line-height: {{ config('email.font.line_height', '1.6') }};
        }

        .heading {
            font-size: {{ config('email.font.size_heading', '20px') }};
            font-weight: 600;
            color: var(--on-surface);
            margin: 0 0 16px;
            letter-spacing: -0.3px;
        }

        .paragraph {
            margin: 0 0 16px;
            color: var(--on-surface-variant);
        }

        .small-text {
            font-size: {{ config('email.font.size_small', '13px') }};
            color: var(--outline);
            line-height: 1.5;
        }

        /* Alert boxes */
        .alert {
            border-radius: 12px;
            padding: 16px 20px;
            margin: 20px 0;
        }

        .alert-success {
            background-color: var(--success-bg);
            border: 1px solid var(--success);
            color: var(--success);
        }

        .alert-warning {
            background-color: var(--warning-bg);
            border: 1px solid var(--warning);
            color: var(--warning);
        }

        .alert-error {
            background-color: var(--error-bg);
            border: 1px solid var(--error);
            color: var(--error);
        }

        .alert-info {
            background-color: var(--info-bg);
            border: 1px solid var(--info);
            color: var(--info);
        }

        /* Code block */
        .code-block {
            background-color: var(--surface-container-low);
            border: 1px solid var(--outline-variant);
            border-radius: 8px;
            padding: 16px 20px;
            margin: 16px 0;
            font-family: 'SF Mono', 'Fira Code', 'Fira Mono', Menlo, Consolas, monospace;
            font-size: 14px;
            color: var(--on-surface);
            word-break: break-all;
            text-align: center;
            letter-spacing: 2px;
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-primary {
            background-color: var(--primary-light);
            color: var(--primary-dark);
        }

        .badge-success {
            background-color: var(--success-bg);
            color: var(--success);
        }

        .badge-warning {
            background-color: var(--warning-bg);
            color: var(--warning);
        }

        .badge-error {
            background-color: var(--error-bg);
            color: var(--error);
        }

        /* Divider */
        .divider {
            border-top: 1px solid var(--outline-variant);
            margin: 24px 0;
        }

        /* Spacer */
        .spacer {
            height: 16px;
        }

        /* Footer */
        .footer {
            padding: 24px;
            text-align: center;
        }

        .footer-content {
            font-size: {{ config('email.font.size_small', '13px') }};
            color: var(--outline);
            line-height: 1.5;
        }

        .footer-links {
            margin-top: 12px;
        }

        .footer-links a {
            color: var(--primary);
            text-decoration: none;
            font-size: {{ config('email.font.size_small', '13px') }};
            margin: 0 8px;
        }

        .social-links {
            margin-top: 16px;
        }

        .social-links a {
            display: inline-block;
            margin: 0 6px;
            color: var(--outline);
            text-decoration: none;
            font-size: {{ config('email.font.size_small', '13px') }};
        }

        .subcopy {
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid var(--surface-container);
        }

        .subcopy p {
            font-size: {{ config('email.font.size_small', '13px') }};
            color: var(--outline);
            margin: 0;
            word-break: break-all;
        }

        .panel {
            background-color: var(--surface-container-low);
            border-radius: 12px;
            padding: 20px 24px;
            margin: 16px 0;
        }

        .panel p {
            margin: 0;
            color: var(--on-surface-variant);
            font-size: 14px;
        }

        /* Table styles */
        .data-table {
            width: 100%;
            margin: 16px 0;
            border: 1px solid var(--outline-variant);
            border-radius: 8px;
            overflow: hidden;
        }

        .data-table th {
            background-color: var(--surface-container-low);
            padding: 12px 16px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: var(--on-surface);
            border-bottom: 1px solid var(--outline-variant);
        }

        .data-table td {
            padding: 12px 16px;
            font-size: 14px;
            color: var(--on-surface-variant);
            border-bottom: 1px solid var(--surface-container);
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        /* Responsive */
        @media only screen and (max-width: 600px) {
            .inner-body {
                width: 100% !important;
                border-radius: 0 !important;
            }

            .content-cell {
                padding: 24px !important;
            }

            .header {
                padding: 24px 16px 16px !important;
            }

            .body {
                padding: 0 16px !important;
            }

            .footer {
                padding: 16px !important;
            }

            .heading {
                font-size: 18px !important;
            }

            .data-table th,
            .data-table td {
                padding: 8px 12px !important;
                font-size: 12px !important;
            }
        }

        @media only screen and (max-width: 500px) {
            .button {
                width: 100% !important;
            }
        }
    </style>
    {!! $head ?? '' !!}
</head>
<body>
    <table class="wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td align="center">
                <table class="content" width="100%" cellpadding="0" cellspacing="0" role="presentation">
                    {!! $header ?? '' !!}

                    <!-- Email Body -->
                    <tr>
                        <td class="body" width="100%" cellpadding="0" cellspacing="0">
                            <table class="inner-body" align="center" width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                <!-- Body content -->
                                <tr>
                                    <td class="content-cell">
                                        {!! Illuminate\Mail\Markdown::parse($slot) !!}
                                        {!! $subcopy ?? '' !!}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {!! $footer ?? '' !!}
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
