<!DOCTYPE html>
<html lang="bg">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Смяна на парола | HostFox</title>
</head>

<body style="margin:0; padding:0; background-color:#F3F1FF; font-family:'Montserrat Alternates', Arial, sans-serif; color:#404248;">

    <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="background-color:#F3F1FF;">
        <tr>
            <td align="center" style="padding:45px 15px;">

                <table width="600" cellpadding="0" cellspacing="0" border="0" role="presentation" style="width:100%; max-width:600px;">

                    <!-- Main content -->
                    <tr>
                        <td style="background-color:#ffffff; border:1px solid #E1E6F0; border-radius:20px; overflow:hidden; box-shadow:0 10px 40px rgba(111,86,218,0.08);">

                            <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation">

                                <!-- Purple accent -->
                                <tr>
                                    <td height="6" style="background-color:#6F56DA; background-image:linear-gradient(90deg,#836DE4,#4E37B2); font-size:0; line-height:0;">
                                        &nbsp;
                                    </td>
                                </tr>

                                <!-- Email heading -->
                                <tr>
                                    <td align="center" style="padding:40px 30px 15px;">


                                        <img
                                            width="210"
                                            src="https://hostfox.net/assets/img/logo/hostfox-purple.png"
                                            alt="HostFox"
                                            style="display:block; width:210px; max-width:100%; height:auto; border:0;"
                                        >

                                        <h1 style="margin:22px 0 12px; color:#131415; font-size:30px; font-weight:700; line-height:1.3;">
                                            Създайте нова парола
                                        </h1>

                                        <p style="margin:0; color:#767982; font-size:14px; line-height:1.7;">
                                            Възстановете достъпа до вашия HostFox профил.
                                        </p>

                                    </td>
                                </tr>

                                <!-- Email body -->
                                <tr>
                                    <td style="padding:20px 30px 35px;">

                                        <p style="margin:0 0 18px; color:#131415; font-size:16px; font-weight:600;">
                                            Здравейте, {{ $user->name ?? '' }}!
                                        </p>

                                        <p style="margin:0 0 16px; font-size:15px; line-height:1.8; color:#404248;">
                                            Получихме заявка за възстановяване на паролата,
                                            свързана с вашия профил в HostFox.
                                        </p>

                                        <p style="margin:0; font-size:15px; line-height:1.8; color:#404248;">
                                            За да създадете нова парола, натиснете върху
                                            бутона по-долу.
                                        </p>

                                        <!-- Reset password button -->
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation">
                                            <tr>
                                                <td align="center" style="padding:32px 0;">

                                                    <table cellpadding="0" cellspacing="0" border="0" role="presentation">
                                                        <tr>
                                                            <td align="center" bgcolor="#644DC5" style="background-color:#644DC5; background-image:linear-gradient(180deg,#836DE4 0%,#4E37B2 100%); border-radius:24px;">

                                                                <a href="{{ $url }}"
                                                                    style="display:inline-block; padding:17px 30px; color:#ffffff; font-size:15px; font-weight:600; line-height:1.4; text-decoration:none; border-radius:24px;">
                                                                    Смени паролата &rarr;
                                                                </a>

                                                            </td>
                                                        </tr>
                                                    </table>

                                                </td>
                                            </tr>
                                        </table>

                                        <!-- Expiration notice -->
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation">
                                            <tr>
                                                <td style="background-color:#F3F1FF; border:1px solid #E1DAFF; border-left:4px solid #6F56DA; border-radius:10px; padding:18px 20px;">

                                                    <p style="margin:0 0 6px; color:#644DC5; font-size:14px; font-weight:700;">
                                                        Важно: Валидност на линка
                                                    </p>

                                                    <p style="margin:0; color:#404248; font-size:13px; line-height:1.7;">
                                                        От съображения за сигурност този линк е валиден
                                                        в рамките на <strong>60 минути</strong>.
                                                    </p>

                                                </td>
                                            </tr>
                                        </table>

                                        <!-- Security information -->
                                        <p style="margin:25px 0 0; font-size:14px; line-height:1.8; color:#767982;">
                                            Ако не сте заявили смяна на паролата, можете
                                            спокойно да игнорирате този имейл.
                                            Вашата настояща парола ще остане непроменена.
                                        </p>

                                        <!-- Signature -->
                                        <p style="margin:25px 0 0; font-size:14px; line-height:1.8; color:#404248;">
                                            С уважение,<br>
                                            <strong style="color:#6F56DA;">
                                                Екипът на HostFox
                                            </strong>
                                        </p>

                                    </td>
                                </tr>

                                <!-- Fallback link -->
                                <tr>
                                    <td style="padding:24px 30px; background-color:#F5F7F9; border-top:1px solid #E1E6F0;">

                                        <p style="margin:0 0 10px; font-size:12px; line-height:1.7; color:#767982;">
                                            Ако бутонът не работи, копирайте следния линк
                                            и го поставете в адресната лента на вашия браузър:
                                        </p>

                                        <a href="{{ $url }}"
                                            style="color:#644DC5; font-size:12px; line-height:1.7; word-break:break-all; overflow-wrap:anywhere; text-decoration:underline;">
                                            {{ $url }}
                                        </a>

                                    </td>
                                </tr>

                            </table>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="padding:30px 20px 0;">

                            <p style="margin:0 0 8px; color:#131415; font-size:16px; font-weight:700;">
                                Host<span style="color:#6F56DA;">Fox</span>
                            </p>

                            <p style="margin:0 0 18px; font-size:13px; color:#767982; line-height:1.6;">
                                Вашият надежден партньор в уеб хостинга.
                            </p>

                            <a href="{{ $appURL }}"
                                style="color:#644DC5; font-size:13px; font-weight:600; text-decoration:none;">
                                Посетете нашия уебсайт &rarr;
                            </a>

                            <p style="margin:22px 0 0; font-size:12px; color:#767982; line-height:1.7;">
                                Това е автоматично генериран имейл.
                                Моля, не отговаряйте директно на него.
                            </p>

                            <p style="margin:12px 0 0; font-size:11px; color:#767982;">
                                &copy; {{ date('Y') }} HostFox. Всички права запазени.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
