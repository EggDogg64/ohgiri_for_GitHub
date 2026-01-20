<style>
  /* コンテナ幅制御 */
  .answer-card {
    width: 100%;
    max-width: 1000px; /* PC上限 */
  }

  /* 画像 */
  .img-40 {
    width: 100%;
    max-width: 420px;
    height: auto;
  }

  /* 折り返し */
  .wrap {
    white-space: normal;
    word-break: break-word;
    overflow-wrap: anywhere;
  }

  /* スマホ */
  @media (max-width: 640px) {
    .text-2xl {
      font-size: 1.25rem;
    }
    .text-xl {
      font-size: 1.1rem;
    }
  }
</style>

<div class="flex flex-col items-center bg-blue-100 min-h-screen">

  <div class="my-8">
    {{ $answers->links() }}
  </div>

  <div class="flex flex-col space-y-6 w-full items-center">
    <p class="text-center text-xl">過去の回答履歴</p>

    @foreach ($answers as $a_answer)
    <div class="answer-card m-2 flex flex-col items-center
                border-2 border-blue-300 bg-white">

      <p class="bg-blue-950 p-3 w-full text-center text-white text-lg">
        {{ $a_answer->odai->answer_start->format('Y-m-d') }}
      </p>

      @empty($a_answer->odai->content)
        <p class="text-center bg-green-200 text-xl p-2 w-full">
          画像で一言
        </p>
        <div class="bg-green-200 px-6 pb-8 w-full flex justify-center">
          <img
            src="{{ asset('storage/'.$a_answer->odai->media_path) }}"
            alt="sample"
            class="img-40"
          >
        </div>
      @else
        <p class="text-center bg-green-200 text-xl p-2 w-full">
          お題
        </p>
        <p class="bg-green-200 px-6 py-2 text-center text-2xl w-full wrap">
          {{ $a_answer->odai->content }}
        </p>
      @endempty

      <div class="bg-orange-200 w-full p-4 flex justify-center">
        <p class="text-center text-2xl wrap">
          {{ $a_answer->content }}
        </p>
      </div>

      <a
        href="results?odaiId={{ $a_answer->odai_id }}"
        class="px-4 py-2 mt-3 bg-green-600 text-white rounded
               hover:bg-green-700 transition"
      >
        ランキングを見る
      </a>

      <a
        href="analytics?answerId={{ $a_answer->id }}"
        class="my-3 px-4 py-2 bg-blue-600 text-white rounded
               hover:bg-blue-700 transition"
      >
        アナリティクスを見る
      </a>

    </div>
    @endforeach
  </div>

  <div class="my-8">
    {{ $answers->links() }}
  </div>

</div>
