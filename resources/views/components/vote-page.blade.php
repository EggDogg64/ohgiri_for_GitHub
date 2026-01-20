@if (session('success'))
  <div class="bg-green-200 text-green-800 p-3 rounded">
    {{ session('success') }}
  </div>
@endif

<form action="{{ route('vote') }}" method="POST" id="vote-form">
@csrf
<input type="hidden" name="odaiId" value="{{ $a_odai->id }}">

<style>
  /* ===== TABLE ===== */
  table {
    border-collapse: collapse;
    width: 100%;
    table-layout: fixed; /* ★横幅固定 */
    margin: 20px 0;
    background: #fff;
  }

  th, td {
    border: 1px solid #000;
    padding: 8px;
    font-size: 14px;
  }

  th {
    background: #f2f2f2;
    font-weight: bold;
  }

  /* 回答列 */
  .wrap {
    white-space: normal;
    word-break: break-word;
    overflow-wrap: anywhere;
  }

  /* 点数列 */
  .score-col {
    width: 160px;
    white-space: nowrap;
    text-align: center;
  }

  .radio-group {
    display: flex;
    gap: 12px;
    justify-content: center;
  }

  /* スマホ */
  @media (max-width: 640px) {
    th, td {
      font-size: 12px;
    }
    .score-col {
      width: 120px;
    }
  }

  /* 画像 */
  .img-70 {
    width: 100%;
    max-width: 420px;
    height: auto;
  }
</style>

<div class="flex flex-col items-center">

  <p class="text-center text-2xl mb-2">お題</p>

  @empty($a_odai->content)
    <img src="{{ asset('storage/'.$a_odai->media_path) }}" class="img-70 mb-4">
    <p class="text-center mb-4">画像で一言。</p>
  @else
    <p class="bg-white border-2 border-black p-3 mb-6 text-center">
      「{{ $a_odai->content }}」
    </p>
  @endempty

  <!-- ★ スマホ横スクロール -->
  <div class="w-full overflow-x-auto">
    <table>
      <thead>
        <tr>
          <th>回答</th>
          <th class="score-col">投票</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($answers as $i => $answer)
        <tr>
          <td class="wrap">{{ $answer->content }}</td>
          <td class="score-col">
            <div class="radio-group">
              @for ($v = 1; $v <= 3; $v++)
                <label>
                  <input
                    type="radio"
                    name="score-{{ $i }}"
                    value="{{ $v }}"
                    data-answer-id="{{ $answer->id }}"
                  >
                  {{ $v }}
                </label>
              @endfor
            </div>
          </td>
        </tr>
        <input type="hidden" name="scores[{{ $answer->id }}]" value="">
        @endforeach
      </tbody>
    </table>
  </div>

  <div id="total" class="text-center font-bold mt-4">
    合計{{ $minTotalPoint }}票以上<br>現在の合計 0票
  </div>

  <button
    type="submit"
    id="submit-btn"
    class="border border-black px-4 py-2 bg-orange-300 mt-6 mb-6"
  >
    投票を送信する
  </button>

  @empty($a_odai->content)
    <img src="{{ asset('storage/'.$a_odai->media_path) }}" class="img-70 mb-4">
    <p class="text-center">画像で一言。</p>
  @else
    <p class="text-center text-2xl mt-4">お題</p>
    <p class="bg-white border-2 border-black p-3 mb-6 text-center">
      「{{ $a_odai->content }}」
    </p>
  @endempty

</div>
</form>

<script>
const lastSelected = {};
@foreach ($answers as $i => $answer)
  lastSelected["{{ $i }}"] = 0;
@endforeach

const totalDisplay = document.getElementById("total");
const minTotalPoint = @json($minTotalPoint);
const form = document.getElementById('vote-form');

form.addEventListener('submit', e => {
  if (!checkTotal()) {
    e.preventDefault();
    alert(`${minTotalPoint}票以上投票してください`);
  }
});

document.querySelectorAll('input[type="radio"]').forEach(radio => {
  radio.addEventListener("click", function () {
    const row = this.name.split('-')[1];
    const value = Number(this.value);
    const answerId = this.dataset.answerId;

    if (lastSelected[row] === value) {
      this.checked = false;
      lastSelected[row] = null;
      document.querySelector(`input[name="scores[${answerId}]"]`).value = "";
    } else {
      lastSelected[row] = value;
      document.querySelector(`input[name="scores[${answerId}]"]`).value = value;
    }
    updateTotal();
  });
});

function updateTotal() {
  let sum = 0;
  document.querySelectorAll('input[type="radio"]:checked')
    .forEach(r => sum += Number(r.value));
  totalDisplay.innerHTML =
    `合計{{ $minTotalPoint }}票以上<br>現在の合計 ${sum}票`;
}

function checkTotal() {
  let sum = 0;
  document.querySelectorAll('input[type="radio"]:checked')
    .forEach(r => sum += Number(r.value));
  return sum >= minTotalPoint;
}
</script>
