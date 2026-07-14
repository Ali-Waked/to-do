<tr>
    <td class="footer" align="center">
        <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
            <tr>
                <td class="footer-content">
                    @if(config('email.footer.show_social', false))
                        <div class="social-links">
                            @if(config('email.footer.social.twitter'))
                                <a href="{{ config('email.footer.social.twitter') }}">Twitter</a>
                            @endif
                            @if(config('email.footer.social.github'))
                                <a href="{{ config('email.footer.social.github') }}">GitHub</a>
                            @endif
                            @if(config('email.footer.social.linkedin'))
                                <a href="{{ config('email.footer.social.linkedin') }}">LinkedIn</a>
                            @endif
                        </div>
                    @endif

                    <p style="margin-top: 12px;">
                        {!! config('email.footer.copyright', '&copy; ' . date('Y') . ' ' . config('app.name', 'TaskFlow') . '. All rights reserved.') !!}
                    </p>

                    <div class="footer-links">
                        <a href="{{ config('email.brand.website_url', url('/')) }}">Home</a>
                        <a href="{{ config('email.brand.website_url', url('/')) }}/dashboard">Dashboard</a>
                        <a href="mailto:{{ config('email.brand.support_email') }}">Support</a>
                    </div>

                    @if(config('email.footer.unsubscribe_text'))
                        <p style="margin-top: 12px; font-size: 11px; color: #999;">
                            {{ config('email.footer.unsubscribe_text') }}
                        </p>
                    @endif
                </td>
            </tr>
        </table>
    </td>
</tr>
