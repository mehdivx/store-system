@extends('emails.layout')

@section('content')

<h1 style="
    margin: 0 0 12px;
    font-size: 25px;
    line-height: 1.5;
    color: #202124;
">
    تأكيد بريدك الإلكتروني
</h1>

<p style="
    margin: 0 0 18px;
    font-size: 15px;
    color: #4f555b;
">
    مرحبًا {{ $userName }}،
</p>

<p style="
    margin: 0 0 20px;
    font-size: 15px;
    color: #4f555b;
">
    شكرًا لإنشاء حسابك.
    نحتاج إلى تأكيد بريدك الإلكتروني حتى نتمكن من التحقق من ملكيتك لهذا الحساب.
</p>

<table
    role="presentation"
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
    style="margin: 24px 0;"
>
    <tr>
        <td align="center">

            <a
                href="{{ $verificationUrl }}"
                style="
                    display: inline-block;
                    padding: 13px 28px;
                    background-color: #202124;
                    color: #ffffff;
                    text-decoration: none;
                    border-radius: 9px;
                    font-size: 15px;
                    font-weight: 700;
                "
            >
                تأكيد البريد الإلكتروني
            </a>

        </td>
    </tr>
</table>

<p style="
    margin: 0 0 14px;
    font-size: 14px;
    color: #6b7177;
">
    إذا لم يعمل الزر، يمكنك نسخ الرابط التالي وفتحه في متصفحك:
</p>

<div style="
    padding: 13px;
    background-color: #f5f6f7;
    border: 1px solid #e5e7e9;
    border-radius: 8px;
    direction: ltr;
    text-align: left;
    word-break: break-all;
    font-size: 12px;
    color: #666b70;
">
    {{ $verificationUrl }}
</div>

<p style="
    margin: 22px 0 0;
    padding: 14px 16px;
    background-color: #f8f9fa;
    border-radius: 8px;
    font-size: 13px;
    color: #70757a;
">
    إذا لم تقم بإنشاء هذا الحساب، يمكنك تجاهل هذه الرسالة بأمان.
</p>

@endsection