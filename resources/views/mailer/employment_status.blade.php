<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employment Status Notification</title>
</head>
<body>
    <p>Dear HR Department,</p>

    <p>This is a notification regarding the employment status of the following employees:</p>

    <ol>
        @foreach ($users as $user)
            @php if($user->users_detail->employee_status == 'Freelance'){ $status = '(Approaching End of Contract)'; } elseif($user->users_detail->employee_status == 'MT' || $user->users_detail->employee_status == 'Probation'){ $status = '(Approaching End of Probation)'; } else { $status = '(Approaching End Date)'; } @endphp
            <li style="margin-bottom: 7px;"><strong>Name:</strong> {{ $user->name }} <small>{{ $status }}</small> <br> <strong>Employement Type:</strong> {{ $user->users_detail->employee_status }} <br> <strong>Hired Date:</strong> {{ \Carbon\Carbon::parse($user->users_detail->hired_date)->format('j F Y') }}
                <br> <strong>End of Contract:</strong> @if($user->users_detail->resignation_date) {{ \Carbon\Carbon::parse($user->users_detail->resignation_date)->format('j F Y') }} @else - @endif
                @if(\Carbon\Carbon::now()->greaterThan(\Carbon\Carbon::parse($user->users_detail->resignation_date)))
                    <small style="color:red;"><i> Due Date</i></small>
                @endif
            </li>
        @endforeach
    </ol>

    <p>The employment status of these employees is approaching the specified timeframe. Please take necessary actions accordingly and update their status in ESS.</p>

    <p>Best regards,<br> Administrator</p><br>
    <a style="color: grey;"><u><i>Isi email ini bersifat rahasia dan hanya ditujukan untuk penerima yang ditentukan dalam pesan. Dilarang keras membagikan bagian mana pun dari pesan ini dengan pihak ketiga mana pun, tanpa persetujuan tertulis dari pengirim. Jika Anda menerima pesan ini karena kesalahan, harap balas pesan ini dan ikuti penghapusannya, sehingga kami dapat memastikan kesalahan seperti itu tidak terjadi lagi di masa mendatang.</i></u></a><br><br>
    <a style="color: red;"><u style="color: red;"><i style="color: red;">The content of this email is confidential and intended for the recipient specified in message only. It is strictly forbidden to share any part of this message with any third party, without a written consent of the sender. If you received this message by mistake, please reply to this message and follow with its deletion, so that we can ensure such a mistake does not occur in the future.</i></u></a>
</body>
</html>
