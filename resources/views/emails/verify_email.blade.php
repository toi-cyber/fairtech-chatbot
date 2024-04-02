<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>本人確認と仮登録完了メール</title>
    <style>
        body {
            font-family: "ヒラギノ角ゴ W4", Arial, sans-serif;
            background-color: #f2f2f2;
            padding: 20px;
        }

        .container {
            background-color: #ffffff;
            border-radius: 5px;
            padding: 20px;
            max-width: 860px;
            margin: 0 auto;
            word-wrap: break-word;
        }

        p {
            color: #666666;
            font-size: 16px;
            line-height: 1.5;
        }

        a[href] {
            color: #15c;
        }
    </style>
</head>

<body>
    <div class="container">
        <p>この度は、Legal AI - 法律相談サービスに会員登録いただき誠にありがとうございます。</p>
        <p>ご本人様確認のため、下記URLにアクセスしアカウントの本登録を完了させて下さい。</p>
        <p>
            <a href="{{ $verify_url }}">{{ $verify_url }}</a>
        </p>
        <p>※当メール送信後 72時間を超過しますと、セキュリティ保持のため有効期限切れとなります。</p>
        <p>※お使いのメールソフトによってはURLが途中で改行されることがあります。</p>
        <p>&nbsp;&nbsp;&nbsp;&nbsp;その場合は、最初の「http://」から末尾の英数字までをブラウザに直接コピー＆ペーストしてアクセスしてください。</p>
        <p>※本メールは自動送信メールです</p>
        <p>お問い合わせは下記よりお願いいたします。</p>
        <p>Legal AI - 法律相談サービス</p>
        <p>
            <a href="{{ $contact_url }}" target="_blank">{{ $contact_url }}</a>
        </p>
        <p>
            <a href="mailto:{{ $contact_mail }}" target="_blank">{{ $contact_mail }}</a>
        </p>
    </div>
</body>


</html>