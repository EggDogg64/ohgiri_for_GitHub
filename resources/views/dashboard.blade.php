<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Dashboard') }}
    </h2>
  </x-slot>

  <style>
    /* 画像 */
    .img-40 {
      width: 100%;
      max-width: 420px;
      height: auto;
    }

    /* コンテンツ最大幅 */
    .content-max {
      width: 100%;
      max-width: 1100px;
      margin: 0 auto;
    }
  </style>

  <div class="flex flex-col min-h-screen bg-red-100">

    <x-performance-stats-comp :userId="auth()->id()" />

    <div class="flex-1 bg-red-100">

      <!-- ナビゲーション -->
      <div class="bg-blue-200 p-6">
        <div
          class="content-max flex flex-col sm:flex-row
                 justify-center gap-4"
        >
          <a
            href="likePage"
            class="px-4 py-2 bg-blue-600 text-white rounded
                   hover:bg-blue-700 transition text-center"
          >
            いいね一覧
          </a>

          <a
            href="voteHistory"
            class="px-4 py-2 bg-orange-300 rounded
                   hover:bg-orange-400 transition text-center"
          >
            過去の投票履歴
          </a>
        </div>
      </div>

      <!-- メインコンテンツ -->
      <div class="content-max px-3">
        <x-past-answers />
      </div>

    </div>
  </div>
</x-app-layout>
