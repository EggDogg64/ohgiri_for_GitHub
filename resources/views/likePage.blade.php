<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
      {{ __('いいね一覧') }}
    </h2>
  </x-slot>

  <style>
    .content-max {
      width: 100%;
      max-width: 1000px;
      margin: 0 auto;
    }

    .img-50 {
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

  <div class="flex flex-col items-center bg-blue-100 min-h-screen px-2">

    <!-- ページネーション（上） -->
    <div class="my-6">
      {{ $like_List->links() }}
    </div>

    <!-- 一覧 -->
    <div class="flex flex-col items-center space-y-6 w-full">

      @foreach ($like_List as $a_like)
        <div class="content-max flex flex-col items-center border-2 border-blue-300 bg-white">

          <!-- 日付 -->
          <p class="bg-blue-950 p-3 w-full text-center text-white text-base sm:text-lg">
            {{ $a_like->odai->answer_start->format('Y-m-d') }}
          </p>

          <!-- お題 -->
          @empty($a_like->odai->content)
            <p class="text-center bg-green-200 text-lg sm:text-xl p-2 w-full">
              画像で一言
            </p>
            <div class="bg-green-200 px-4 pb-6 w-full flex justify-center">
              <img
                src="{{ asset('storage/' . $a_like->odai->media_path) }}"
                alt="sample"
                class="img-50"
              >
            </div>
          @else
            <p class="text-center bg-green-200 text-lg sm:text-xl p-2 w-full">
              お題
            </p>
            <p class="bg-green-200 px-4 py-2 text-center text-lg sm:text-2xl w-full wrap">
              {{ $a_like->odai->content }}
            </p>
          @endempty

          <!-- 回答 -->
          <div class="bg-orange-200 w-full p-4 flex flex-col items-center">
            <p class="text-center text-base sm:text-lg mb-1">
              あなたがいいねした回答
            </p>
            <p class="text-center text-lg sm:text-2xl wrap mb-1">
              {{ $a_like->answer->content }}
            </p>
            <a
              href="userPage?userId={{ $a_like->answer->user->id }}"
              class="text-blue-700 hover:text-blue-900 transition text-base sm:text-lg"
            >
              {{ $a_like->answer->user->name }}
            </a>
          </div>

          <!-- ボタン -->
          <a
            href="results?odaiId={{ $a_like->odai->id }}"
            class="px-4 py-2 my-4 bg-green-600 text-white rounded hover:bg-green-700 transition"
          >
            ランキングを見る
          </a>

        </div>
      @endforeach

    </div>

    <!-- ページネーション（下） -->
    <div class="my-6">
      {{ $like_List->links() }}
    </div>

  </div>
</x-app-layout>
