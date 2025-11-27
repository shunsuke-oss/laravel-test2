<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <title>街ナカなんでもアンケート | ダッシュボード</title>
  <link href="../static/images/favicon.png" rel="shortcut icon" >
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
  <link href="https://use.fontawesome.com/releases/v6.2.0/css/all.css" rel="stylesheet">
  <link href="css/dashboard.css" rel="stylesheet" />
  <link href="css/dashboard_lottery.css" rel="stylesheet" />
</head>
<body>
  <nav class="topnav navbar navbar-expand text-bg-light">
    <!-- Navbar Brand-->
    <a class="navbar-brand ps-3 fs-6 font-weight-bolder" href="dashboard.html">街ナカなんでもアンケート<br>管理画面</a>
    <!-- Sidebar Toggle-->
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidemenu-toggle" href="#!"><i
        class="fas fa-bars"></i></button>
  </nav>
  <div class="main">
    <div class="main_nav text-bg-light">
      <nav class="sidemenu accordion sidemenu-color">
        <div class="sidemenu-main">
          <div class="nav">
            <div class="sidemenu-category">アンケート管理</div>
            <a class="nav-link" href="./dashboard.html">
              <div class="nav-icon"><i class="fa-solid fa-qrcode"></i></div> アンケート一覧
            </a>
        </div>
      </nav>
    </div>
    <div class="main_content">
      <div>
        <div class="container-fluid">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="dashboard.html">Home</a></li>
              <li class="breadcrumb-item"><a href="survey.html">アンケート情報</a></li>
              <li class="breadcrumb-item active" aria-current="page">{{$server->server_name}} 当選者一覧</li>
            </ol>
          </nav>
          <h1 class="h2 fs-4 mt-4 mb-3">{{$server->server_name}} 当選者一覧</h1>
          <div class="fs-6 mt-2 mb-3">
            景品名：{{ $lottery->lottery_gift_name}}
            <div>回答数：{{ $answer->answer_unique}}件 ／
                 当選確率：{{ $lottery->lottery_win_probability}}％ ／
                  景品数：{{ $lottery->lottery_win_num}}件 ／
                   当選者数 {{ $lottery->locale_result}}件</div>
          </div>
          <div class="table-responsive mb-2">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th scope="col">#</th>
                  <th scope="col">抽選日</th>
                  <th scope="col">ユニークキー</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($lottery_results as $lottery_result_datatime)
                <tr title="">
                  <th scope="row" class="table-no">{{ $llotery->id + 1}}</th>
                  <td class="table-date">
                    {{ ($lottery_results->$lottery_result_datatime)->format('Y年m月d日 h時i分')}}
                  </td>
                  <td class="table-name">{{answer->answer_unique}}td>
                </tr>
                <tr title="1cb4098203f623f017f2910fd51473ca">
                  <th scope="row" class="table-no">2</th>
                  <td class="table-date">2025年10月14日 09時34分</td>
                  <td class="table-name">1cb4098203f623f017f2910fd51473ca</td>
                </tr>
                <tr title="1cb4098203f623f017f2910fd51473ca">
                  <th scope="row" class="table-no">3</th>
                  <td class="table-date">2025年10月27日 17時22分</td>
                  <td class="table-name">1cb4098203f623f017f2910fd51473ca</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="d-flex justify-content-center">
            <nav aria-label="">
              <ul class="pagination">
                <li class="page-item">
                  <a class="page-link">前へ</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#" aria-current="page">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                  <a class="page-link" href="#">次へ</a>
                </li>
              </ul>
            </nav>
          </div>

          <div class="opacity-75 my-2">
            <a href="survey.html" class="btn btn-secondary btn-sm btn-return">戻る</a>
          </div>

        </div>
      </main>
      <footer class="py-1 mt-auto">
        <div class="container-fluid px-4">
          <div class="text-muted text-right">
            <small class="d-block text-body-tertiary">&copy; 2026 Techno Tohoku Corporation.</small>
          </div>
        </div>
      </footer>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz"
    crossorigin="anonymous"></script>
  <script>
    window.addEventListener('DOMContentLoaded', event => {
      // Toggle the side navigation
      const sidemenuToggle = document.body.querySelector('#sidemenu-toggle');
      if (sidemenuToggle) {
        sidemenuToggle.addEventListener('click', event => {
          event.preventDefault();
          document.body.classList.toggle('sidemenu-toggled');
        });
      }
    });
  </script>
</body>
</html>