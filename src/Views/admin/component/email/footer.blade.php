<tr>
    <td align="center">
        <table width="600" border="0" cellpadding="0" cellspacing="0">
            <tbody>
                <tr style="background:#fff">
                    <td align="left" height="auto" style="padding:15px" width="600">
                        <table style="border-top: 1px solid #cccccc6e;padding-top: 15px;">
                            <tbody>
                                <tr>
                                    <td>
                                        <p style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#444;line-height:18px;font-weight:normal;border:1px #f00 dashed;padding:10px;list-style-type:none">{{ __('admin.email_footer_support_intro') }} <a href="mailto:{{$optSetting['email']}}" style="color:#f00;text-decoration:none" target="_blank"> <strong>{{$optSetting['email']}}</strong> </a>{{ __('admin.email_footer_support_or_call') }} <strong style="color:#f00">{{$optSetting['hotline']}}</strong>. {{ __('admin.email_footer_support_ready', ['name' => $setting['namevi']]) }}</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        &nbsp;
                                        <p style="font-family:Arial,Helvetica,sans-serif;font-size:12px;margin:0;padding:0;line-height:18px;color:#444;font-weight:bold">{{ __('admin.email_footer_thanks', ['name' => $setting['namevi']]) }}</p>
                                        <p style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#444;line-height:18px;font-weight:normal;text-align:right"><strong><a href="{{$optSetting['website']}}" style="color:#f00;text-decoration:none;font-size:14px" target="_blank">{{$optSetting['email']}}</a> </strong></p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <p align="left" style="font-family:Arial,Helvetica,sans-serif;font-size:11px;line-height:18px;color:#4b8da5;padding:10px 0;margin:0px;font-weight:normal">{{ __('admin.email_footer_received', ['name' => $setting['namevi']]) }}<br>
                            {{ __('admin.email_footer_receive_notice_pre', ['email' => $optSetting['email']]) }} <strong><a href="mailto:{emailMail}" target="_blank">{{$optSetting['email']}}</a></strong> {{ __('admin.email_footer_receive_notice_post') }}<br>
                            <b>{{ __('admin.email_footer_address_label') }}</b> {{$setting['addressvi']}}
                        </p>
                    </td>
                </tr>
            </tbody>
        </table>
    </td>
</tr>
