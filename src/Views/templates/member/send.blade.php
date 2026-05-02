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
                                        <tr>
                                            <td>
                                                <div style="font-size:20px;color: #FF8B00;margin-bottom:30px;">{{ __('web.email_reset_title', ['name' => $setting['name'.$lang]]) }}</div>
                                                <p style="font-size:15px;margin-bottom:15px;">{{ __('web.email_reset_password', ['username' => $params['username']]) }} <span style="font-size:18px;color: #FF8B00;font-weight:bold;">{{$params['password']}}</span></p> 
                                                <p style="font-size:13px;color: #333;font-style:italic;">{{ __('web.email_reset_notice') }}</p> 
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
