<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Потвърждение на акаунт | HostFox</title>
</head>
<body style="margin:0; padding:0; background:#F3F1FF; font-family:Arial, sans-serif;">

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F3F1FF;">
        <tr>
            <td align="center" style="padding:40px 15px;">

                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%; max-width:600px; background:#ffffff; border:1px solid #eeebff; border-radius:20px; box-shadow:0 10px 40px rgba(111,86,218,0.08);">

                    <!-- TOP ACCENT -->
                    <tr>
                        <td style="height:5px; background-color:#6F56DA; background-image:linear-gradient(90deg, #836DE4, #4E37B2); border-radius:20px 20px 0 0;"></td>
                    </tr>

                    <!-- LOGO -->
                    <tr>
                        <td align="center" style="padding:30px 30px 20px;">
                            <img src="https://hostfox.net/assets/img/logo/hostfox-purple.png?v=1796131426"
                                 alt="HostFox"
                                 height="100"
                                 style="height:100px; max-width:100%; display:block; border:0;">
                        </td>
                    </tr>

                    <!-- TITLE -->
                    <tr>
                        <td align="center" style="padding:0 30px 25px;">
                            <h1 style="margin:0; color:#0E104B; font-size:26px; font-weight:700; line-height:1.3;">
                                Потвърдете своя акаунт
                            </h1>
                        </td>
                    </tr>

                    <!-- GREETING -->
                    <tr>
                        <td style="padding:0 30px; color:#404248; font-size:15px; line-height:1.8;">
                            Здравейте, <strong>{{ $user->name ?? '' }}</strong>!
                            <br><br>
                            Благодарим ви, че се регистрирахте в <strong style="color:#6F56DA;">HostFox</strong>.
                            <br>
                            Моля, потвърдете своя имейл адрес, за да активирате акаунта си.
                        </td>
                    </tr>

                    <!-- BUTTON -->
                    <tr>
                        <td align="center" style="padding:35px 30px;">
                            <a href="{{ $url }}"
                               style="display:inline-block; background-color:#6F56DA; background-image:linear-gradient(180deg, #836DE4 0%, #4E37B2 100%); color:#ffffff; padding:16px 32px; text-decoration:none; border-radius:24px; font-weight:600; font-size:15px;">
                                Потвърди акаунта
                            </a>
                        </td>
                    </tr>

                    <!-- FALLBACK -->
                    <tr>
                        <td style="padding:0 30px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F3F1FF; border:1px solid #eeebff; border-radius:12px;">
                                <tr>
                                    <td style="padding:20px; font-size:13px; color:#767982; line-height:1.7;">
                                        Ако бутонът не работи, копирайте и поставете този линк в браузъра си:
                                        <br><br>
                                        <a href="{{ $url }}" style="word-break:break-all; overflow-wrap:anywhere; color:#644DC5; text-decoration:none;">
                                            {{ $url }}
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- WARNING -->
                    <tr>
                        <td style="padding:25px 30px 30px; font-size:13px; color:#767982; line-height:1.6;">
                            Ако не сте създали акаунт, можете да игнорирате този имейл.
                        </td>
                    </tr>

                    <!-- FOOTER -->
                    <tr>
                        <td align="center" style="padding:25px 30px; background:#F3F1FF; border-top:1px solid #eeebff; border-radius:0 0 20px 20px;">

                            <a href="https://hostfox.net" style="color:#6F56DA; font-size:14px; font-weight:600; text-decoration:none;">
                                hostfox.net
                            </a>

                            <p style="margin:10px 0 0; font-size:12px; color:#767982; line-height:1.6;">
                                © {{ date('Y') }} HostFox. Всички права запазени.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
