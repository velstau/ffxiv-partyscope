{{-- 使い方のページ。1 列の縦の流れ（はじめに → 手順 → 結果の見方 → 共有 → ほかの機能 → うまくいかないとき）。
     画像は運営者自身のログを幅 1000px の画面で比べたもの（プレイヤー名はジョブ名で伏せた表示）。レポート番号は画像にも本文にも入れない。部品は _guide_figure --}}
@php
    $fig = [
        'apikey' => ['key' => 'apikey', 'w' => 1000, 'h' => 406,
            'alt' => 'FFLogs API キーの設定画面。現在は未設定。Client ID と Client Secret の入力欄、「このブラウザに 30 日間保存する」のチェック、「FFLogs で確認して保存」のボタン。',
            'caption' => 'キーはこのブラウザの Cookie に暗号化して保存し、サーバーには保存しません。「このブラウザに 30 日間保存する」を選ばなければ、ブラウザを閉じると消えます。'],
        'form' => ['key' => 'form', 'w' => 1000, 'h' => 350,
            'alt' => 'DPS比較の入力画面。パーティ A の URL とパーティ B の URL の入力欄、プレイヤー名を表示しないのチェック、比較するボタン。',
            'caption' => '入力欄の URL は書き方の例です。「プレイヤー名を表示しない」を選ぶと、「SCH(A)」のようにジョブ名で表示します。'],
        'summary' => ['key' => 'summary', 'w' => 1000, 'h' => 300,
            'alt' => '比較結果の上部。A/B 比較：Dancing Mad。パーティ rDPS はほぼ互角（差 -693・0.3%）、差が最も大きいのは Phase 2 という要約と、A パーティ・B パーティの概要。',
            'caption' => '画像は運営者自身の 2 つのログを比べた結果です。',
            'marks' => [
                [10, 103, 976, 54, '全体の差と、差がいちばん大きいフェーズ。まずここを読みます。'],
                [12, 52, 124, 48, '「URLで共有」で、この結果を見られる URL を作ります。'],
                [524, 8, 236, 42, '結果は 2 時間とっておくので、再読み込みしても FFLogs から取り直しません。'],
            ]],
        'timeline' => ['key' => 'timeline', 'w' => 1000, 'h' => 544,
            'alt' => 'Phase 2 の比較。A と B の rDPS の横棒、敵ごとのダメージ、10 秒ごとの rDPS の折れ線グラフ（A は青、B は赤）。',
            'caption' => '青が A、赤が B です。グラフの上の縦線は、敵が攻撃の詠唱を始めた時刻です（上の段が A、下の段が B）。',
            'marks' => [
                [12, 12, 976, 44, 'このフェーズの A と B の rDPS と、その差。'],
                [26, 210, 948, 322, '10 秒ごとの rDPS の推移。左右にドラッグすると、選んだ範囲だけで集計し直します。ダブルクリックで元に戻ります。'],
            ]],
        'gap' => ['key' => 'gap', 'w' => 1000, 'h' => 232,
            'alt' => 'このフェーズの不足側は B パーティ（-4,311 rDPS）。PLD(B)・DNC(B)・RDM(B) が相手より低い。その下にタンク・ヒーラー・近接・遠隔ごとの合計 rDPS。',
            'caption' => '上が火力の足りない側で差の大きいプレイヤー、下がロールの組ごとの合計です。「想定」は、死亡・衰弱・ダメージ低下がなかった場合の推定値です。'],
        'players' => ['key' => 'players', 'w' => 1000, 'h' => 458,
            'alt' => 'プレイヤーごとの比較。A と B の同じジョブを左右に並べ、総ダメージの横棒と rDPS、右端に差（実際）。',
            'caption' => 'バーの長さが rDPS（長いほうが上）、バーの上の数字が総ダメージです。右端の「実際」が B−A の差です。'],
    ];
@endphp
<!DOCTYPE html><html lang="ja" data-bs-theme="dark"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>使い方 - Partyscope</title>@include('_ui_head')<link rel="stylesheet" href="{{ asset('css/guide.css') }}?v={{ filemtime(public_path('css/guide.css')) }}"></head>
<body class="logs-app">@include('_tool_nav')<div class="container-xl"><main class="gd">
    <header class="gd-head">
        <h1>Partyscope の使い方</h1>
        <p class="gd-lead">FFLogs に公開されているログを読み、パーティの火力や軽減を確かめるツールです。このページでは、同じボスの 2 つのログを比べる「DPS比較」を例に、準備から結果の読み方までを説明します。</p>
        <a class="btn btn-primary btn-lg" href="{{ route('compare.form') }}">DPS比較を開く</a>
        <nav class="gd-toc" aria-labelledby="gd-toc-title">
            <p id="gd-toc-title">このページの内容</p>
            <ol>
                <li><a href="#start">はじめに（API キーの設定）</a></li>
                <li><a href="#steps">2 つのログを比べる</a></li>
                <li><a href="#results">結果の見方</a></li>
                <li><a href="#share">結果を共有する</a></li>
                <li><a href="#tools">ほかの機能</a></li>
                <li><a href="#trouble">うまくいかないとき</a></li>
            </ol>
        </nav>
    </header>

    <section id="start" class="gd-sec" aria-labelledby="start-title">
        <h2 id="start-title">はじめに（API キーの設定）</h2>
        <p class="gd-text">ログを読むには、あなたの FFLogs アカウントで作った API キーが必要です。最初に 1 回だけ設定します。</p>
        <ol class="gd-steps">
            <li>
                <h3>FFLogs で API キーを作る</h3>
                <p class="gd-text">FFLogs にログインし、<a href="https://ja.fflogs.com/api/clients/" target="_blank" rel="noopener noreferrer">API クライアントの管理画面</a>で新しいクライアントを作ります。名前は自由です。リダイレクト URL はこのツールでは使わないので、どんな URL でも構いません。</p>
            </li>
            <li>
                <h3>Client ID と Client Secret を貼って保存する</h3>
                <p class="gd-text">画面右上の「APIキーを設定する」を開き、作ったクライアントの Client ID と Client Secret を貼って「FFLogs で確認して保存」を押します。</p>
                @include('_guide_figure', ['f' => $fig['apikey']])
                <p class="gd-text mt-3"><a class="btn" href="{{ route('api_key.edit') }}">API キーを設定する</a></p>
            </li>
        </ol>
    </section>

    <section id="steps" class="gd-sec" aria-labelledby="steps-title">
        <h2 id="steps-title">2 つのログを比べる</h2>
        <p class="gd-text">固定の練習で、うまくいった回といかなかった回を比べる、といった使い方を想定しています。同じボスどうしを比べます。</p>
        <ol class="gd-steps">
            <li>
                <h3>比べたい 2 つの戦闘の URL を用意する</h3>
                <p class="gd-text">FFLogs でレポートを開き、比べたい戦闘（プル）を選んだ状態の URL をコピーします。末尾に「?fight=番号」が付いた URL です。これを 2 つ用意します。</p>
            </li>
            <li>
                <h3>URL を貼って「比較する」を押す</h3>
                <p class="gd-text">「DPS比較」を開き、「パーティ A の URL」と「パーティ B の URL」に貼って「比較する」を押します。初めて読むログは、結果が出るまで少し時間がかかります。</p>
                @include('_guide_figure', ['f' => $fig['form']])
            </li>
        </ol>
    </section>

    <section id="results" class="gd-sec" aria-labelledby="results-title">
        <h2 id="results-title">結果の見方</h2>
        <p class="gd-text">結果は、全体の要約 → 戦闘全体の比較 → フェーズごとの比較の順に並びます。差がどこで出たかを、大きいところから順に絞り込んでいく流れです。</p>

        <div class="gd-sub">
            <h3>まず差の要約を読む</h3>
            <p class="gd-text">いちばん上に、2 つのパーティの rDPS の差と、差がいちばん大きいフェーズが出ます。次はそのフェーズを見に行きます。</p>
            @include('_guide_figure', ['f' => $fig['summary']])
        </div>

        <div class="gd-sub">
            <h3>フェーズの中の推移を見る</h3>
            <p class="gd-text">フェーズごとに、10 秒ごとの rDPS を折れ線で比べます。差が開いた時間帯が見つかったら、その範囲をドラッグして選ぶと、下の表がその範囲だけの集計に変わります。</p>
            @include('_guide_figure', ['f' => $fig['timeline']])
        </div>

        <div class="gd-sub">
            <h3>どこで差が出たかを見る</h3>
            <p class="gd-text">火力の足りない側のパーティで、相手との差が大きいプレイヤーを順に挙げます。その下で、タンク・ヒーラー・近接・遠隔の組ごとの合計を比べます。</p>
            @include('_guide_figure', ['f' => $fig['gap']])
        </div>

        <div class="gd-sub">
            <h3>プレイヤーごとに比べる</h3>
            <p class="gd-text">同じジョブどうしを左右に並べます。どのプレイヤーで差が開いているかまで確かめられます。</p>
            @include('_guide_figure', ['f' => $fig['players']])
        </div>
    </section>

    <section id="share" class="gd-sec" aria-labelledby="share-title">
        <h2 id="share-title">結果を共有する</h2>
        <ul class="gd-text">
            <li>結果の上の「URLで共有」で、結果を見られる URL を作れます。受け取った人は API キーなしで見られます。</li>
            <li>共有した URL は 30 日間有効です。途中で止めたいときは、同じボタン（「共有URL・管理」）から停止できます。</li>
            <li>「プレイヤー名を表示しない」を選んだ結果は、共有した URL にも実名を残しません。</li>
        </ul>
    </section>

    <section id="tools" class="gd-sec" aria-labelledby="tools-title">
        <h2 id="tools-title">ほかの機能</h2>
        <div class="gd-cards">
            <div class="gd-card"><h3>軽減</h3><p>1 つのログをタイムラインにして、ボスの攻撃ごとに、誰が何を使って何 % 軽減できていたかを並べます。</p><a class="btn" href="{{ route('mitigation.form') }}">軽減を開く</a></div>
            <div class="gd-card"><h3>PT検索</h3><p>ジョブ構成を指定して、それと一致する討伐ログをランキングから探します。初めて探すボスは、1〜3 分かかります。</p><a class="btn" href="{{ route('party_search.form') }}">PT検索を開く</a></div>
        </div>
    </section>

    <section id="trouble" class="gd-sec" aria-labelledby="trouble-title">
        <h2 id="trouble-title">うまくいかないとき</h2>
        <dl class="gd-qa">
            <dt>「API キーの設定が必要です」と出る</dt>
            <dd>キーが未設定か、保存の期限が切れています。「このブラウザに 30 日間保存する」を選ばなかった場合は、ブラウザを閉じると消えます。もう一度設定してください。</dd>
            <dt>比較できない</dt>
            <dd>2 つの URL の両方に「?fight=番号」が付いているか、同じボスの戦闘どうしかを確かめてください。</dd>
            <dt>「期限切れ」と出る</dt>
            <dd>比較の結果は 2 時間だけとっておきます。それより後は、もう一度比較してください。共有した URL は 30 日間見られます。</dd>
        </dl>
    </section>

    <div class="gd-cta">
        <p>2 つのログを用意したら、さっそく比べてみましょう。</p>
        <a class="btn btn-primary btn-lg" href="{{ route('compare.form') }}">DPS比較を開く</a>
    </div>
</main></div>@include('_copyright')</body></html>
