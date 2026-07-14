<table class="subcopy" width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #eceee9;">
    <tr>
        <td>
            <p style="font-size: 13px; color: #6f7976; margin: 0; line-height: 1.5;">
                {!! Illuminate\Mail\Markdown::parse($slot) !!}
            </p>
        </td>
    </tr>
</table>
