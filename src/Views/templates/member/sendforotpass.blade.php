<table align="center" bgcolor="#dcf0f8" border="0" cellpadding="0" cellspacing="0"
    style="margin:0;padding:0;background-color:#f2f2f2;width:100%!important;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#444;line-height:18px"
    width="100%">
    <tbody>
        @component('component.email.header')
        @endcomponent
        <tr>
            <td align="center"
                style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#444;line-height:18px;font-weight:normal"
                valign="top">
                <table border="0" cellpadding="0" cellspacing="0" width="600">
                    <tbody>
                        <tr style="background:#fff">
                            <td align="left" height="auto" style="padding:15px" width="600">
                                <table width="100%">
                                    <tbody>
                                        <tr>`
                                            <td>
                                                <div style="font-size:20px;color: #FF8B00;margin-bottom:30px;">{{ __('web.email_forgot_title') }}</div>
                                                <p style="font-size:15px;margin:0 0 20px 0;padding:0;line-height:1.5">
                                                    {{ __('web.email_forgot_greeting', ['name' => $params['fullname']]) }}
                                                </p>

                                                <p style="font-size:15px;margin:0 0 20px 0;padding:0;line-height:1.5">
                                                    {{ __('web.email_forgot_intro', ['site' => $setting['name'.$lang]]) }}
                                                </p>

                                                <p style="margin:0 0 25px 0;padding:0;text-align:center">
                                                    <a href="{{ $params['linkforgotpass'] }}"
                                                        style="display:inline-block;background:#008700;color:#ffffff;text-decoration:none;padding:15px 30px;border-radius:4px;font-size:16px;font-weight:bold">
                                                        {{ __('web.email_forgot_button') }}
                                                    </a>
                                                </p>

                                                <p style="font-size:14px;margin:0 0 20px 0;padding:0;line-height:1.5">
                                                    {{ __('web.email_forgot_note_title') }}
                                                    <br>- {{ __('web.email_forgot_note1') }}
                                                    <br>- {{ __('web.email_forgot_note2') }}
                                                </p>

                                                <p style="font-size:14px;margin:0 0 15px 0;padding:0;line-height:1.5">
                                                    {{ __('web.email_forgot_support') }}
                                                    <span
                                                        style="color:#333;font-weight:bold">{{ $optSetting['hotline'] }}</span>
                                                </p>

                                                <p style="font-size:14px;margin:0;padding:0;line-height:1.5">
                                                    {{ __('web.email_forgot_signature') }}<br>
                                                    {{ __('web.email_forgot_team', ['name' => $setting['name'.$lang]]) }}
                                                </p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
        @component('component.email.footer')
        @endcomponent
    </tbody>
</table>
