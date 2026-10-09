<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>{{ $subject ?? config('app.name') }}</title>
</head>

<body style="
    margin: 0;
    padding: 0;
    background-color: #f4f6f8;
    font-family: Arial, Tahoma, sans-serif;
    color: #202124;
    direction: rtl;
">

<table
    role="presentation"
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
    style="
        width: 100%;
        margin: 0;
        padding: 0;
        background-color: #f4f6f8;
    "
>
    <tr>
        <td
            align="center"
            style="padding: 40px 16px;"
        >

            <table
                role="presentation"
                width="100%"
                cellpadding="0"
                cellspacing="0"
                border="0"
                style="
                    width: 100%;
                    max-width: 560px;
                    background-color: #ffffff;
                    border-radius: 16px;
                    overflow: hidden;
                    border: 1px solid #e6e8eb;
                "
            >

                {{-- Header --}}
                <tr>
                    <td
                        align="center"
                        style="
                            padding: 34px 30px 24px;
                            background-color: #ffffff;
                        "
                    >

                        <div style="
                            width: 64px;
                            height: 64px;
                            margin: 0 auto 18px;
                            border-radius: 50%;
                            background-color: #f1f3f5;
                            text-align: center;
                            line-height: 64px;
                            font-size: 30px;
                        ">
                            {{ $icon ?? '🔐' }}
                        </div>

                        <div style="
                            font-size: 20px;
                            font-weight: 700;
                            color: #202124;
                        ">
                            {{ config('app.name') }}
                        </div>

                    </td>
                </tr>

                {{-- Content --}}
                <tr>
                    <td
                        style="
                            padding: 8px 36px 36px;
                            text-align: right;
                            line-height: 1.9;
                        "
                    >

                        @yield('content')

                    </td>
                </tr>

                {{-- Footer --}}
                <tr>
                    <td
                        style="
                            padding: 22px 30px;
                            background-color: #f8f9fa;
                            border-top: 1px solid #eceff1;
                            text-align: center;
                        "
                    >

                        <div style="
                            font-size: 13px;
                            line-height: 1.8;
                            color: #7a8087;
                        ">
                            هذه رسالة آلية، يرجى عدم الرد عليها.
                        </div>

                        <div style="
                            margin-top: 6px;
                            font-size: 12px;
                            color: #9aa0a6;
                        ">
                            إذا لم تطلب هذا الإجراء، يمكنك تجاهل هذه الرسالة.
                        </div>

                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>

</html>