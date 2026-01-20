<style>
                .img-70 {
                width: 70%;
                height: auto;      /* ★縦横比を維持 */
            }

              /* 回答列：折り返し */
  .wrap {
    white-space: normal;
    word-break: break-word;
    overflow-wrap: anywhere;
  }
</style>

@if ($odai_List->isNotEmpty())
<div id="odai-slider" class="splide w-full">
    <div class="splide__track">
        <div class="splide__list">
@foreach ( $odai_List  as  $a_odai )
<div class="splide__slide flex flex-col items-center justify-center bg-red-400 p-4 text-2xl">
  
    
    
    <p>お題</p>

    @empty($a_odai->content)
       <img src= "{{  asset('storage/' .  $a_odai->media_path) }}" alt="sample" class="p-2 img-70">
        <p>画像で一言。</p>
    @else
         <p class="bg-white border-2 border-black p-3 mb-2 text-center">{{ $a_odai->content }}</p>
    @endempty

    @if ($errors->any())
    <script>
        alert("{{ $errors->first() }}");
    </script>
    @endif
        
    @auth
        

        @if ($a_odai->has_answered)
             <p class="wrap">投稿済み：{{ $a_odai->myAnswer->content }}</p>
        @endif
   
        <!-- ここを 90% の幅にして textarea とボタンの幅を揃える -->
            <div class="w-[90%] flex flex-col gap-2">
            <form method='POST' action='/'>
                @csrf
               <input name='odai_id' type='hidden' value="{{ $a_odai->id }}">
               <textarea
                   name='content'
                   rows="3"
                   placeholder="ここに回答を入力してください"
                   class="border p-2 w-full"
                ></textarea>

            <!-- ボタンを右寄せ -->
                <div class="flex justify-end  gap-3">
                    @if ($a_odai->has_answered)
                    <button
                        type="submit"
                        id="remove"
                        formaction="/remove-answer"
                        class="bg-gray-400 text-black px-5 py-2 rounded text-base">
                        取り消し
                    </button>
                    @endif
                    <button  type="submit" class="bg-blue-600 text-white px-5 py-2 rounded text-base">
                       投稿
                    </button>
                </div>
            </div>
            </form>
               @else
                  <a href="login" class="bg-white border-2 border-black p-2 text-blue-600 transition">ログイン/登録して回答する</a>
               @endauth

               <p class="mt-2 text-center">回答締め切り</p>
               <p class="mt-2 text-center">【{{ $a_odai->answer_deadline->format('Y年m月d日 H時i分') }}】</p>
            </div>
            
            @endforeach

              
         

        </div>
    </div>
</div>
@endif
