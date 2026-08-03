#!/usr/bin/perl516

use utf8;
binmode(STDOUT, ":utf8");

use Encode qw(encode);
use MIME::Words qw(encode_mimewords);
use Net::SMTP;
use MIME::QuotedPrint qw(encode_qp);
use POSIX qw(strftime);
# =========================================================
# 申込回数更新
# =========================================================
sub complete_write {

    open(my $LIST, "<", "system2/shikkou_list.dat") or die("ERROR\n");
    flock($LIST, 1);
    my @slist = <$LIST>;
    flock($LIST, 8);
    close($LIST);

    my $cc = 0;
    foreach my $i (@slist) {
        $i =~ tr/+/ /;
        $i =~ s/%([a-fA-F0-9]{2})/pack('H2',$1)/eg;
        utf8::decode($i);

        my @val_list = split(/<>/, $i);
        if ($val_list[0] == $attend_id) {
            $val_list[7]++;
            $slist[$cc] = join("<>", @val_list[0..7]) . "<>\n";
        }
        $cc++;
    }

    open(my $OUT, ">", "system2/shikkou_list.dat") or die("Error\n");
    print $OUT @slist;
    close($OUT);
}

# =========================================================
# メール本文生成
# =========================================================
sub complete_send {

    $subject = "船舶免許受講申込の受付について";

    my $border = "--------------------------------------------------------\n";

    my $header = <<"EOF";
受講申し込みありがとうございます。

ご質問事項などがある場合は、
内容によりお時間がかかる場合がございます。
ご返信・ご連絡は順次行っております。予めご了承ください。

なお、二週間経っても返信・連絡がない場合は
何らかの原因により届いていない可能性がございます。
お手数ですが、再度お申し込みいただくか、下記までお問い合わせください。

愛知県船舶免許グーニース（担当 杉浦）
携帯番号：090-7432-4607
E-mail : info\@gunice.jp

========================================================
送信内容
========================================================

EOF

    my $footer = <<"EOF";

$border
愛知県船舶免許グーニース事務局
TEL・FAX：052-381-9762
携帯番号：090-7432-4607（担当 杉浦）
E-mail : info\@gunice.jp
$border
EOF

    $message  = $header;
    $message .= "■会場：$attend_place\n";
    $message .= "■コース：更新・失効再交付講習\n";
    $message .= "■お名前：$name\n";
    $message .= "■ふりがな：$kana\n";
    $message .= "■年齢：${age}歳\n";
    $message .= "■性別：$sex\n";
    $message .= "■郵便番号：$zip1-$zip2\n";
    $message .= "■住所：${state}${address1}${address2}\n";
    $message .= "■連絡先電話番号：${tel1}-${tel2}-${tel3}\n";
    $message .= "■メールアドレス：$mail\n";
    $message .= "■現在所有する免許の種類：$licence\n";
    $message .= "■申込受講日：$attend_day\n";
    $message .= "■備考その他お問い合わせ：$comment\n";
    $message .= $footer;
}

# =========================================================
# SMTP送信（Xserver）
# =========================================================
sub sendm {
    my ($to) = @_;   # 引数で宛先を受け取る（必須）

    # 宛先チェック（事故防止）
    die "sendm: no recipient" unless defined $to && $to ne '';

    my $SMTP_HOST = 'sv5076.xserver.jp';
    my $SMTP_PORT = 587;

    my $SMTP_USER = 'info@gunice.jp';
    my $SMTP_PASS = $ENV{'XSERVER_SMTP_PASS'} // '6rTf1P4k';

    my $from = 'info@gunice.jp';

    # ===============================
    # 宛先による 件名・本文 分岐
    # ===============================
    my ($send_subject, $send_message);

		$title1 = "船舶免許受講申込（自動返信メール）";
		$title2 = "船舶免許受講申込（通知メール）";

		$border = "--------------------------------------------------------\n";
		$header1 = $border.$title1."\n".$border."\n";
		$header2 = $border.$title2."\n".$border."\n※申込者に下記のメールを送信しました。\n\n▼------------------------▼---------------------------▼\n\n";

    if ($to eq 'info@gunice.jp') {
        # 管理者宛
        $send_subject = $title2;
        $send_message = $header2 . ($message // '');
    } else {
        # ユーザー宛
        $send_subject = $title1;
        $send_message = $header1 . ($message // '');
    }

    my $date  = strftime("%a, %d %b %Y %H:%M:%S %z", localtime);
    my $msgid = time . ".$$\@gunice.jp";

    # ===============================
    # エンコード処理
    # ===============================
    my $encoded_subject = encode_mimewords(
        encode('UTF-8', $send_subject),
        Charset => 'UTF-8'
    );

    my $body_qp = encode_qp(
        encode('UTF-8', $send_message)
    );

    # ===============================
    # SMTP送信
    # ===============================
    my $smtp = Net::SMTP->new(
        $SMTP_HOST,
        Port    => $SMTP_PORT,
        Timeout => 30,
    ) or die "SMTP connect failed";

    $smtp->hello('gunice.jp');
    $smtp->starttls() or die "STARTTLS failed";
    $smtp->auth($SMTP_USER, $SMTP_PASS) or die "SMTP auth failed";

    # エンベロープ
    $smtp->mail($from) or die "MAIL FROM failed";
    $smtp->to($to)     or die "RCPT TO failed";
    $smtp->data()      or die "DATA failed";

    # ヘッダ
    $smtp->datasend("From: $from\n");
    $smtp->datasend("To: $to\n");
    $smtp->datasend("Reply-To: $from\n");
    $smtp->datasend("Subject: $encoded_subject\n");
    $smtp->datasend("Date: $date\n");
    $smtp->datasend("Message-ID: <$msgid>\n");
    $smtp->datasend("MIME-Version: 1.0\n");
    $smtp->datasend("Content-Type: text/plain; charset=UTF-8\n");
    $smtp->datasend("Content-Transfer-Encoding: quoted-printable\n");
    $smtp->datasend("X-Mailer: Perl CGI via Xserver SMTP\n\n");

    # 本文
    $smtp->datasend($body_qp);

    $smtp->dataend() or die "DATAEND failed";
    $smtp->quit;

    return 1;
}

# =========================================================
# 完了画面
# =========================================================
sub complete {

    print <<"EOF";
<div id="complete">
<p><strong>受講申し込みありがとうございます。</strong></p>
<p>
ご質問事項などがある場合は、内容によりお時間がかかる場合がございます。<br />
ご返信・ご連絡は順次行っております。予めご了承ください。
</p>
<p>
なお、二週間経っても返信・連絡がない場合は何らかの原因により届いていない可能性がございます。<br />
お手数ですが、再度お申し込みいただくか、下記までお問い合わせください。
</p>
<p>
愛知県船舶免許グーニース（担当 杉浦）<br />
携帯番号：<strong>090-7432-4607</strong><br />
E-mail : <strong>info\@gunice.jp</strong>
</p>
</div>
EOF
}

1;