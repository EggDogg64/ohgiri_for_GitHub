<style>
    .img-70 {
        width: 70%;
         height: auto;      /* ★縦横比を維持 */
    }
</style>


@if ($odai_List->isNotEmpty())
<div id="vote-slider" class="splide w-full">
    <div class="splide__track">
        <div class="splide__list">
@foreach ( $odai_List  as  $a_odai )
<div class="splide__slide flex flex-col items-center justify-center bg-green-300 p-10 text-2xl">
    
   
    <p>投票中のお題</p>
    @empty($a_odai->content)
       <img src= "{{  asset('storage/' .  $a_odai->media_path) }}" alt="sample" class="p-2 img-70">
        <p>画像で一言。</p>
    @else
         <p class="bg-white border-2 border-black p-3 mb-2">「{{ $a_odai->content }}」</p>
    @endempty
    
    @auth

    
    @if ($a_odai->has_voted)
    {{-- このユーザーは既に投票済み --}}
    <p>投票済み</p>
    @else
    {{-- まだ投票していない --}}
    @endif
    <a href="vote?odaiId={{ $a_odai->id }}" class="bg-white border-2 border-black p-2 text-blue-600 transition">投票する</a>
    @else
    <a href="login" class="bg-white border-2 border-black p-2 text-blue-600 transition">ログイン/登録して回答する</a>
    @endauth

     <p class="mt-2 text-center">投票締め切り</p>
     <p class="mt-2 text-center">【{{ $a_odai->voting_deadline->format('Y年m月d日 H時i分') }}】</p>
  
               
</div>
@endforeach
         

        </div>
    </div>
</div>
@endif