<x-app-layout>
  <style>
    .content-max {
      width: 100%;
      max-width: 1000px;
      margin: 0 auto;
    }

    .img-70 {
      width: 100%;
      max-width: 420px;
      height: auto;
    }

    .wrap {
      white-space: normal;
      word-break: break-word;
      overflow-wrap: anywhere;
    }
  </style>

  <div class="flex flex-col items-center space-y-8 bg-blue-100 min-h-screen px-2">

    <!-- ページネーション（上） -->
    <div class="mt-4">
      {{ $closedOdais->links() }}
    </div>

    <!-- 一覧 -->
    <div class="flex flex-col items-center space-y-6 w-full">
      @foreach ($closedOdais as $a_closed_Odai)
        <div class="content-max flex flex-col items-center border-2 border-blue-300 bg-white">

          <!-- 日付 -->
          <p class="bg-blue-950 p-3 w-full text-center text-white text-base sm:text-lg">
            {{ $a_closed_Odai->answer_start->format('Y-m-d') }}
          </p>

          <!-- お題 -->
          @empty($a_closed_Odai->content)
            <p class="text-center text-lg sm:text-2xl p-2">
              画像で一言
            </p>
            <img
              src="{{ asset('storage/' . $a_closed_Odai->media_path) }}"
              alt="sample"
              class="img-70 bg-black p-2 mb-4"
            >
          @else
            <p class="text-center text-lg sm:text-2xl p-2">
              お題
            </p>
            <p class="bg-white border-2 border-black px-4 py-2 mb-4 text-center rounded-xl wrap text-base sm:text-lg">
              {{ $a_closed_Odai->content }}
            </p>
          @endempty

          <!-- ボタン -->
          <a
            href="/results?odaiId={{ $a_closed_Odai->id }}"
            class="my-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition"
          >
            結果を見る
          </a>

        </div>
      @endforeach
    </div>

    <!-- ページネーション（下） -->
    <div class="mb-6">
      {{ $closedOdais->links() }}
    </div>

  </div>
</x-app-layout>
