<style>
  table {
    border-collapse: collapse;
    width: 100%;
    table-layout: fixed; /* ★横幅固定 */
    background-color: #fffbe6;
  }

  th,
  td {
    border: 1px solid #000;
    padding: 4px;
    font-size: 14px;
    background-color: #ffffff;
  }

  /* 折り返さない列 */
  .nowrap {
    white-space: nowrap;
  }

  /* 回答列：折り返し */
  .wrap {
    white-space: normal;
    word-break: break-word;
    overflow-wrap: anywhere;
  }

  /* 列幅指定 */
  th:nth-child(1),
  td:nth-child(1) {
    width: 60px; /* 順位 */
  }

  th:nth-child(2),
  td:nth-child(2) {
    width: 90px; /* ユーザー名 */
  }

  th:nth-child(3),
  td:nth-child(3) {
    width: auto; /* 回答 */
  }

  th:nth-child(4),
  td:nth-child(4) {
    width: 70px; /* ポイント */
  }

  @media (min-width: 768px) {
    th,
    td {
      font-size: 16px;
    }
  }

  .img-70 {
    width: 100%;
    max-width: 420px;
    height: auto;
  }
</style>

@if ($odai_List->isNotEmpty())
  @php
    $hasSlides = $odai_List->contains(fn ($o) => $o->result->isNotEmpty());
  @endphp

  @if ($hasSlides)
    <div id="results-slider" class="splide w-full pb-2">
      <div class="splide__track">
        <div class="splide__list">

          @foreach ($odai_List as $a_odai)
            @if ($a_odai->result->isNotEmpty())
              <div class="splide__slide flex flex-col items-center justify-start
                          bg-orange-400 px-4 py-6 text-base
                          sm:px-8 sm:py-8 sm:text-lg
                          lg:px-10 lg:py-10 lg:text-2xl">

                <p class="mb-4 font-bold">結果発表</p>

                @empty($a_odai->content)
                  <img
                    src="{{ asset('storage/' . $a_odai->media_path) }}"
                    alt="sample"
                    class="img-70 mb-3"
                  >
                  <p class="text-sm sm:text-base">画像で一言。</p>
                @else
                  <p class="bg-white border-2 border-black p-3 mb-4
                            text-sm sm:text-base
                            break-words whitespace-normal">
                    「{{ $a_odai->content }}」
                  </p>
                @endempty

                <div class="w-full overflow-x-auto mb-4">
                  <table>
                    <thead>
                      <tr>
                        <th class="nowrap">順位</th>
                        <th class="nowrap">ユーザー名</th>
                        <th>回答</th>
                        <th class="nowrap">ポイント</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($a_odai->result as $a_result)
                        <tr>
                          <td class="nowrap">{{ $a_result->rank }}</td>
                          <td class="wrap">{{ $a_result->user->name }}</td>
                          <td class="wrap">{{ $a_result->answer->content }}</td>
                          <td class="nowrap">{{ $a_result->point }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>

                <a
                  href="results?odaiId={{ $a_odai->id }}"
                  class="mt-2 px-4 py-2 bg-blue-600 text-white rounded
                         hover:bg-blue-700 transition"
                >
                  もっと見る
                </a>

              </div>
            @endif
          @endforeach

        </div>
      </div>
    </div>
  @endif
@endif
