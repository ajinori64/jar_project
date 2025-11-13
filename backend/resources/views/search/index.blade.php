<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/main.css?{{ date('YmdHis') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=shopping_cart" />
    <title>サンプル</title>
</head>
<body>
    <div class="header">
        <div class="logo-area">
            <img src="images/logo.png" name="logo" class="logo-img">
        </div>
        <div class="button-area">
            <button class="login-button">ログイン</button>
            <button class="regist-button">新規登録</button>
        </div>
    </div>
    <hr>
    <div class="navigation">
        <div class="mylist-section">
            <a href="" class="navi-link">マイリスト</a>
        </div>
        <div class="search-section">
            <a href="" class="navi-curr">ツボを探す</a>
        </div>
        <div class="region-section">
            <a href="" class="navi-link">地方で探す</a>
        </div>
    </div>
    <hr>
    <div class="body">
        <div class="contents">
            @php
            $index = 0;
            @endphp
            
            <div class="content-row">
                @foreach ($items as $item)
                    <div class="content-item">
                        <div class="item-image-section">
                            <img src="{{ 'images/'.$item->image }}" class="item-image">
                        </div>
                        <div class="item-summary-section">
                            <div class="item-name">
                                {{ $item->name }}
                            </div>
                            <div class="item-maker">
                                {{ $item->maker }}
                            </div>
                            <div class="item-price">
                                &yen;{{ number_format($item->price) }}
                                <button class="mylist-button">
                                    heart
                                </button>
                            </div>
                        </div>
                    </div>
                    @php
                    $index++;
                    @endphp
                    @if ($index % 5 == 0)
                        @if ($index != 0)
                            </div>
                            <div class="content-row">
                        @endif
                    @endif
                @endforeach
        </div>
    </div>
</body>
</html>