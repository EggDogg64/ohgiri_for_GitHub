<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>大喜利パーク</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide/dist/css/splide.min.css">
  <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide/dist/js/splide.min.js"></script>
  @vite(['resources/css/app.css','resources/js/app.js','resources/css/slider.css'])

 <style>
  /* ===== TABLE BASE ===== */
  table {
    border-collapse: collapse;
    width: 100%;              /* スマホ・基本 */
    table-layout: fixed;
    background: #fff;
    margin: 0 auto;           /* ★中央寄せ */
  }

  /* PC：画面幅の60% */
  @media (min-width: 1024px) {
    table {
      width: 60vw;            /* ★ここが要件 */
    }
  }

  th,
  td {
    border: 1px solid #888;
    padding: 4px 6px;
    font-size: 14px;
  }

  th {
    background-color: #f0f0f0;
    font-weight: bold;
  }

  .nowrap {
    white-space: nowrap;
  }

  .wrap {
    white-space: normal;
    word-break: break-word;
    overflow-wrap: anywhere;
  }

  th:nth-child(1),
  td:nth-child(1) { width: 60px; }

  th:nth-child(2),
  td:nth-child(2) { width: 120px; }

  th:nth-child(3),
  td:nth-child(3) { width: auto; }

  th:nth-child(4),
  td:nth-child(4) { width: 60px; }

  th:nth-child(5),
  td:nth-child(5) { width: 40px; }

  @media (max-width: 640px) {
    th, td {
      font-size: 12px;
    }
  }

  .img-40 {
    width: 100%;
    max-width: 420px;
    height: auto;
  }
</style>

</head>

<body class="flex flex-col min-h-screen bg-gray-100 text-gray-900 font-sans ">
@include('layouts.navigation')

@if($results->isEmpty())
  <p class="text-4xl flex items-center justify-center p-12 h-[500px]">回答者なし</p>
@else
<main class="flex-grow ">
  <div class="flex flex-col items-center  justify-center">

    <p class="bg-blue-950 w-full text-center text-white text-lg p-4">
      {{ $results->first()->odai->answer_start->format('Y-m-d') }}
    </p>

    @empty($results->first()->odai->content)
      <img src="{{ asset('storage/'.$results->first()->odai->media_path) }}" class="img-40 my-2">
      <p class="text-2xl">画像で一言。</p>
    @else
      <p class="text-2xl mt-4">お題</p>
      <p class="bg-white border-2 border-black p-3 mb-2">
        「{{ $results->first()->odai->content }}」
      </p>
    @endempty

    <p>{{ $results->count() }}人参加</p>
    <p>※ポイントの(+3)は投票参加ボーナス</p>

    <!-- ★ スマホ横スクロール -->
    <div class="w-full overflow-x-auto justify-items-center px-2 pb-3">
      <table class=" border border-2 border-black">
        <tr>
          <th class="nowrap text-center">順位</th>
          <th class="wrap text-center">ユーザー名</th>
          <th>回答</th>
          <th class="nowrap text-center">ポイント</th>
          @auth
          <th></th>
          @endauth
        </tr>

        @foreach ($results as $result)
        <tr @if($result->user->id === $userId) class="bg-orange-200" @endif>
          <td class="nowrap">{{ $result->rank }}</td>
          <td class="nowrap">
            <a href="userPage?userId={{ $result->user->id }}" class="wrap hover:text-blue-600 text-center">
              {{ $result->user->name }}
            </a>
          </td>
          <td class="wrap text-center">{{ $result->answer->content }}</td>
          <td class="nowrap">
            {{ $result->point }}@if($result->has_voted) (+3)@endif
          </td>
          @auth
          <td class="text-center">
            <button type="button" class="like-btn" data-answer-id="{{ $result->answer->id }}">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                class="w-7 h-7"
                @if($result->answer->is_liked)
                  fill="tomato" stroke="tomato"
                @else
                  fill="none" stroke="black"
                @endif
                stroke-width="2">
                <path d="M12 21s-7-4.35-7-10a4 4 0 0 1 7-2.65A4 4 0 0 1 19 11c0 5.65-7 10-7 10z"/>
              </svg>
            </button>
          </td>
          @endauth
        </tr>
        @endforeach
      </table>
    </div>

  </div>
</main>
@endif

<footer class="bg-gray-900 text-white text-center p-4">
  © {{ date('Y') }} 大喜利パーク
</footer>

<script>
document.querySelectorAll('.like-btn').forEach(btn => {
  btn.addEventListener('click', async () => {
    const svg = btn.querySelector('svg');
    const res = await fetch(`/answers/${btn.dataset.answerId}/like`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json',
      },
    });
    const data = await res.json();
    svg.setAttribute('fill', data.liked ? 'tomato' : 'none');
    svg.setAttribute('stroke', data.liked ? 'tomato' : 'black');
  });
});
</script>
</body>
</html>
