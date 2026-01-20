<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
      {{ __('回答のアナリティクス') }}
    </h2>
  </x-slot>

  <style>
    .content-max {
      width: 100%;
      max-width: 1000px;
      margin: 0 auto;
    }

    .chart-box {
      width: 100%;
      max-width: 800px;
      height: 400px;
      background: white;
      border: 2px solid #000;
      padding: 8px;
    }

    .img-40 {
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

  <div class="flex flex-col items-center space-y-16 bg-blue-100 pb-16 px-2">

    <!-- 回答カード -->
    <div class="content-max flex flex-col items-center border-2 border-blue-300 bg-white">
      <p class="bg-blue-950 p-3 w-full text-center text-white text-lg">
        {{ $answer->odai->answer_start->format('Y-m-d') }}
      </p>

      @empty($answer->odai->content)
        <p class="text-center bg-green-200 text-xl p-2 w-full">画像で一言</p>
        <div class="bg-green-200 px-6 pb-8 w-full flex justify-center">
          <img src="{{ asset('storage/'.$answer->odai->media_path) }}" class="img-40">
        </div>
      @else
        <p class="text-center bg-green-200 text-xl p-2 w-full">お題</p>
        <p class="bg-green-200 px-6 py-2 text-center text-2xl w-full wrap">
          {{ $answer->odai->content }}
        </p>
      @endempty

      <div class="bg-orange-200 w-full p-4 flex flex-col items-center">
        <p class="text-center text-2xl wrap">{{ $answer->content }}</p>
        <p class="text-center text-lg">{{ $answer->user->name }}</p>
      </div>

      <a
        href="results?odaiId={{ $answer->odai_id }}"
        class="px-4 py-2 my-3 bg-green-600 text-white rounded hover:bg-green-700 transition"
      >
        ランキングを見る
      </a>
    </div>

    <!-- 円グラフ（スマホ縦／PC横） -->
    <div class="flex flex-col md:flex-row gap-8 content-max ">
      <div class="flex-1 text-center">
        <p>投票した人の統計</p>
        <p>
          合計:{{ $mensCountTotal + $womensCountTotal }}人
          男性:{{ $mensCountTotal }}人
          女性:{{ $womensCountTotal }}人
        </p>
        <canvas id="mfPieTotal"></canvas>
      </div>

      <div class="flex-1 text-center">
        <p>あなたの回答に投票した人の統計</p>
        <p>
          合計:{{ $mensCount + $womensCount }}人
          男性:{{ $mensCount }}人
          女性:{{ $womensCount }}人
        </p>
        <canvas id="mfPie"></canvas>
      </div>
    </div>

    <!-- 棒グラフ -->
    <div class="chart-box ">
      <p class="text-center">全体</p>
      <canvas id="totalChart"></canvas>
    </div>

    <div class="chart-box">
      <p class="text-center">男性</p>
      <canvas id="menChart"></canvas>
    </div>

    <div class="chart-box">
      <p class="text-center">女性</p>
      <canvas id="womenChart"></canvas>
    </div>

  </div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
/* ===== 円グラフ ===== */
new Chart(document.getElementById('mfPieTotal'), {
  type: 'pie',
  data: {
    labels: ['男性','女性'],
    datasets: [{
      data: [@json($mensCountTotal), @json($womensCountTotal)],
      backgroundColor: ['#3B82F6','#EC4899']
    }]
  }
});

new Chart(document.getElementById('mfPie'), {
  type: 'pie',
  data: {
    labels: ['男性','女性'],
    datasets: [{
      data: [@json($mensCount), @json($womensCount)],
      backgroundColor: ['#3B82F6','#EC4899']
    }]
  }
});

/* ===== 棒グラフ共通 ===== */
function makeChart(el, a3, a2, a1) {
  const totals = a3.map((v,i)=> (v||0)+(a2[i]||0)+(a1[i]||0));
  const max = Math.max(...totals,1);

  new Chart(el,{
    type:'bar',
    data:{
      labels:["10歳未満","10代","20代","30代","40代","50代","60代","70代","80歳以上"],
      datasets:[
        {label:"3P",data:a3,backgroundColor:"rgba(255,99,132,.7)"},
        {label:"2P",data:a2,backgroundColor:"rgba(54,162,235,.7)"},
        {label:"1P",data:a1,backgroundColor:"rgba(255,206,86,.7)"}
      ]
    },
   options: {
  responsive: true,
  maintainAspectRatio: false, // ← 高さをchart-boxに合わせる

  layout: {
    padding: {
      bottom: 24   // ★ X軸ラベル用の余白を追加（重要）
    }
  },

  scales: {
    x: {
      stacked: true,
      ticks: {
        autoSkip: false,     // ★ 勝手に省略させない
        maxRotation: 0,      // ★ 回転させない
        minRotation: 0,
        padding: 6           // ★ ラベルと軸の間隔
      }
    },
    y: {
      stacked: true,
      beginAtZero: true,
      max: max
    }
  }
}
  });
}

makeChart(totalChart,@json($threePointArr),@json($twoPointArr),@json($onePointArr));
makeChart(menChart,@json($menThreePointArr),@json($menTwoPointArr),@json($menOnePointArr));
makeChart(womenChart,@json($womenThreePointArr),@json($womenTwoPointArr),@json($womenOnePointArr));
</script>
</x-app-layout>
